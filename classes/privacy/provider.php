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

namespace local_rubricaia\privacy;

use core_privacy\local\metadata\collection;
use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\approved_userlist;
use core_privacy\local\request\contextlist;
use core_privacy\local\request\userlist;
use core_privacy\local\request\writer;
use local_rubricaia\drafts;

/**
 * Moodle owns AI action records, policy acceptances and native grading definitions.
 *
 * @package    local_rubricaia
 * @copyright  2026 Rúbrica IA contributors
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class provider implements
    \core_privacy\local\metadata\provider,
    \core_privacy\local\request\core_userlist_provider,
    \core_privacy\local\request\plugin\provider {
    /**
     * Describe the core subsystems that process workshop data.
     *
     * @param collection $collection Metadata collection.
     * @return collection Updated metadata collection.
     */
    public static function get_metadata(collection $collection): collection {
        $collection->link_subsystem('core_ai', 'privacy:metadata:core_ai');
        $collection->link_subsystem('core_grading', 'privacy:metadata:core_grading');
        $collection->add_database_table(drafts::TABLE, [
            'userid' => 'privacy:metadata:draft:userid',
            'contextid' => 'privacy:metadata:draft:contextid',
            'content' => 'privacy:metadata:draft:content',
            'timemodified' => 'privacy:metadata:draft:timemodified',
        ], 'privacy:metadata:draft');
        return $collection;
    }

    /**
     * List assignment contexts containing the user's drafts.
     *
     * @param int $userid User ID.
     * @return contextlist Matching contexts.
     */
    public static function get_contexts_for_userid(int $userid): contextlist {
        $list = new contextlist();
        $list->add_from_sql('SELECT contextid FROM {local_rubricaia_draft} WHERE userid = ?', [$userid]);
        return $list;
    }

    /**
     * Identify draft owners in a context.
     *
     * @param userlist $userlist Context and users.
     */
    public static function get_users_in_context(userlist $userlist): void {
        $userlist->add_from_sql('userid', 'SELECT userid FROM {local_rubricaia_draft} WHERE contextid = ?', [
            $userlist->get_context()->id,
        ]);
    }

    /**
     * Export the saved rubric in each approved assignment.
     *
     * @param approved_contextlist $contextlist Approved contexts and user.
     */
    public static function export_user_data(approved_contextlist $contextlist): void {
        foreach ($contextlist->get_contexts() as $context) {
            $record = drafts::get($context->id, $contextlist->get_user()->id);
            if ($record) {
                $data = json_decode($record->content, false, 512, JSON_THROW_ON_ERROR);
                $data->timemodified = \core_privacy\local\request\transform::datetime($record->timemodified);
                writer::with_context($context)->export_data([get_string('pluginname', 'local_rubricaia')], $data);
            }
        }
    }

    /**
     * Erase all drafts in an approved context.
     *
     * @param \context $context Approved context.
     */
    public static function delete_data_for_all_users_in_context(\context $context): void {
        global $DB;
        $DB->delete_records(drafts::TABLE, ['contextid' => $context->id]);
    }

    /**
     * Erase the user's drafts from the approved contexts.
     *
     * @param approved_contextlist $contextlist Approved contexts and user.
     */
    public static function delete_data_for_user(approved_contextlist $contextlist): void {
        global $DB;
        foreach ($contextlist->get_contextids() as $id) {
            $DB->delete_records(drafts::TABLE, ['contextid' => $id, 'userid' => $contextlist->get_user()->id]);
        }
    }

    /**
     * Erase only the approved users' drafts in this context.
     *
     * @param approved_userlist $userlist Approved users and context.
     */
    public static function delete_data_for_users(approved_userlist $userlist): void {
        global $DB;
        $ids = $userlist->get_userids();
        if ($ids) {
            [$insql, $params] = $DB->get_in_or_equal($ids);
            $params[] = $userlist->get_context()->id;
            $DB->delete_records_select(drafts::TABLE, "userid $insql AND contextid = ?", $params);
        }
    }
}
