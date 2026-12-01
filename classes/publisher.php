<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Rúbrica IA.
 *
 * @package    local_rubricaia
 * @copyright  2026 Rúbrica IA contributors
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_rubricaia;

/**
 * Creates a new native definition, keeping existing grading work intact.
 *
 * @package    local_rubricaia
 * @copyright  2026 Rúbrica IA contributors
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class publisher {
    /**
     * Check the assignment's primary grade item before the teacher activates the rubric.
     *
     * @param int $assignid Assignment instance ID.
     * @return bool Whether the gradebook item is locked.
     */
    public static function grade_locked(int $assignid): bool {
        global $CFG;
        require_once($CFG->libdir . '/gradelib.php');
        $item = \grade_item::fetch(['itemtype' => 'mod', 'itemmodule' => 'assign', 'iteminstance' => $assignid, 'itemnumber' => 0]);
        return $item && $item->is_locked();
    }

    /**
     * Get the native grading manager for assignment submissions.
     *
     * @param \context_module $context Module context.
     * @return \grading_manager Native grading manager.
     */
    public static function manager(\context_module $context): \grading_manager {
        global $CFG;
        require_once($CFG->dirroot . '/grade/grading/lib.php');
        return get_grading_manager($context, 'mod_assign', 'submissions');
    }

    /**
     * Find an existing grade or definition that prevents publication.
     *
     * @param \context_module $context Module context.
     * @param int $assignid Assignment instance ID.
     * @return ?string Language string identifier or null.
     */
    public static function blocker(\context_module $context, int $assignid): ?string {
        global $DB;
        $manager = self::manager($context);
        $method = $manager->get_active_method();
        if ($method && $method !== 'rubric') {
            return 'othermethod';
        }
        if (!isset($manager->get_available_methods(false)['rubric'])) {
            return 'norubric';
        }
        $area = ['contextid' => $context->id, 'component' => 'mod_assign', 'areaname' => 'submissions'];
        $areaid = $DB->get_field('grading_areas', 'id', $area);
        if ($areaid && $DB->record_exists('grading_definitions', ['areaid' => $areaid, 'method' => 'rubric'])) {
            return 'alreadydefined';
        }
        if ((float)$DB->get_field('assign', 'grade', ['id' => $assignid], MUST_EXIST) <= 0) {
            return 'needpoints';
        }
        $graded = $DB->record_exists_select('assign_grades', 'assignment = ? AND grade >= 0', [$assignid]);
        $ingradebook = $DB->record_exists_sql("SELECT 1 FROM {grade_grades} g
            JOIN {grade_items} i ON i.id = g.itemid
           WHERE i.itemtype = 'mod' AND i.itemmodule = 'assign' AND i.iteminstance = ? AND i.itemnumber = 0
             AND (g.finalgrade IS NOT NULL OR g.rawgrade IS NOT NULL)", [$assignid]);
        return ($graded || $ingradebook) ? 'alreadygraded' : null;
    }

    /**
     * Serialize changes to saved drafts and the native definition for one assignment.
     *
     * @param \context_module $context Module context.
     * @return \core\lock\lock Assignment lock. The caller must release it.
     */
    public static function lock(\context_module $context): \core\lock\lock {
        $factory = \core\lock\lock_config::get_lock_factory('local_rubricaia');
        $lock = $factory->get_lock('publish_' . $context->id, 10);
        if (!$lock) {
            throw new \moodle_exception('busy', 'local_rubricaia');
        }
        return $lock;
    }

    /**
     * Create the reviewed native rubric inside a transaction.
     *
     * @param \context_module $context Module context.
     * @param int $assignid Assignment instance ID.
     * @param array $rubric Validated teacher draft.
     * @param string|null $revision Revision seen by the current teacher.
     */
    public static function apply(\context_module $context, int $assignid, array $rubric, ?string $revision = null): void {
        global $DB, $USER;
        require_capability('local/rubricaia:create', $context);
        require_capability('moodle/grade:managegradingforms', $context);
        $lock = self::lock($context);
        try {
            $transaction = $DB->start_delegated_transaction();
            try {
                $saved = drafts::current($context->id, $USER->id, $revision);
                if ($reason = self::blocker($context, $assignid)) {
                    throw new \moodle_exception($reason, 'local_rubricaia');
                }
                $manager = self::manager($context);
                $manager->set_active_method('rubric');
                $controller = $manager->get_controller('rubric');
                if ($controller->is_form_defined()) {
                    throw new \moodle_exception('alreadydefined', 'local_rubricaia');
                }
                $definition = $controller->get_definition_for_editing();
                $definition->name = $rubric['title'];
                $definition->description_editor = ['text' => '', 'format' => FORMAT_PLAIN, 'itemid' => 0];
                $definition->status = \gradingform_controller::DEFINITION_STATUS_READY;
                foreach ($rubric['criteria'] as $i => $row) {
                    $criterion = ['description' => $row['name'], 'descriptionformat' => FORMAT_PLAIN,
                        'sortorder' => $i + 1, 'levels' => []];
                    foreach ($row['levels'] as $j => $level) {
                        $criterion['levels']['NEWID' . ($j + 1)] = ['definition' => $level['text'],
                            'definitionformat' => FORMAT_PLAIN, 'score' => $level['score']];
                    }
                    $definition->rubric['criteria']['NEWID' . ($i + 1)] = $criterion;
                }
                $controller->update_definition($definition);
                if ($saved) {
                    $DB->delete_records(drafts::TABLE, ['id' => $saved->id]);
                }
                $transaction->allow_commit();
            } catch (\Throwable $e) {
                $transaction->rollback($e);
            }
        } finally {
            $lock->release();
        }
    }
}
