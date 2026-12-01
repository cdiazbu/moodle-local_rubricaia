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
 * Rubric AI.
 *
 * @package    local_rubricaia
 * @copyright  2026 Rúbrica IA contributors
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_rubricaia;

/**
 * Private, explicitly saved teacher drafts.
 *
 * @package    local_rubricaia
 * @copyright  2026 Rúbrica IA contributors
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class drafts {
    /** @var string Database table for saved drafts. */
    public const TABLE = 'local_rubricaia_draft';

    /**
     * Read one teacher's draft.
     *
     * @param int $contextid Assignment context.
     * @param int $userid Owner.
     * @return \stdClass|null The saved record, if any.
     */
    public static function get(int $contextid, int $userid): ?\stdClass {
        global $DB;
        return $DB->get_record(self::TABLE, ['contextid' => $contextid, 'userid' => $userid]) ?: null;
    }

    /**
     * Check the revision under the assignment lock before changing the stored draft.
     *
     * @param int $contextid Assignment context.
     * @param int $userid Owner.
     * @param string|null $expected Revision seen by the editor, or null for a new draft.
     * @return \stdClass|null Matching saved record.
     */
    public static function current(int $contextid, int $userid, ?string $expected): ?\stdClass {
        $record = self::get($contextid, $userid);
        if (($record->revision ?? null) !== $expected) {
            throw new \moodle_exception('staledraft', 'local_rubricaia');
        }
        return $record;
    }

    /**
     * Save or discard the current user's draft under the same lock used to publish.
     *
     * @param \context_module $context Assignment context.
     * @param int $assignid Assignment instance ID.
     * @param string|null $expected Revision last loaded by the current session.
     * @param array|null $content Rubric and template flag, or null to discard.
     * @return string|null New revision, or null after discarding.
     */
    public static function write(\context_module $context, int $assignid, ?string $expected, ?array $content): ?string {
        global $DB, $USER;
        require_capability('local/rubricaia:create', $context);
        require_capability('moodle/grade:managegradingforms', $context);
        $lock = publisher::lock($context);
        try {
            $record = self::current($context->id, $USER->id, $expected);
            if ($content === null) {
                if ($record) {
                    $DB->delete_records(self::TABLE, ['id' => $record->id]);
                }
                return null;
            }
            if ($reason = publisher::blocker($context, $assignid)) {
                throw new \moodle_exception($reason, 'local_rubricaia');
            }
            rubric::check_draft($content['rubric']);
            $row = (object)[
                'contextid' => $context->id,
                'userid' => $USER->id,
                'revision' => bin2hex(random_bytes(16)),
                'content' => json_encode($content, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
                'timemodified' => time(),
            ];
            if ($record) {
                $row->id = $record->id;
                $DB->update_record(self::TABLE, $row);
            } else {
                $DB->insert_record(self::TABLE, $row);
            }
            return $row->revision;
        } finally {
            $lock->release();
        }
    }

    /**
     * Remove drafts when their assignment is deleted.
     *
     * @param \core\event\course_module_deleted $event Module deletion.
     */
    public static function activity_deleted(\core\event\course_module_deleted $event): void {
        global $DB;
        if ($event->other['modulename'] === 'assign') {
            $DB->delete_records(self::TABLE, ['contextid' => $event->contextid]);
        }
    }

    /**
     * Remove drafts owned by a deleted user.
     *
     * @param \core\event\user_deleted $event User deletion.
     */
    public static function user_deleted(\core\event\user_deleted $event): void {
        global $DB;
        $DB->delete_records(self::TABLE, ['userid' => $event->objectid]);
    }
}
