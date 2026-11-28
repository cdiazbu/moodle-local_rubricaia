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

/**
 * Add the rubric workshop to assignment settings.
 *
 * @param settings_navigation $navigation Settings navigation tree.
 * @param context $context Current context.
 */
function local_rubricaia_extend_settings_navigation(settings_navigation $navigation, context $context): void {
    global $PAGE;
    if (
        $context->contextlevel != CONTEXT_MODULE || $PAGE->cm->modname !== 'assign'
            || !has_all_capabilities(['local/rubricaia:create', 'moodle/grade:managegradingforms'], $context)
    ) {
        return;
    }
    $parent = $navigation->find('modulesettings', navigation_node::TYPE_SETTING);
    if ($parent) {
        $parent->add(
            get_string('pluginname', 'local_rubricaia'),
            new moodle_url('/local/rubricaia/index.php', ['id' => $PAGE->cm->id]),
            navigation_node::TYPE_SETTING,
            null,
            'local_rubricaia',
            new pix_icon('i/grades', '')
        );
    }
}
