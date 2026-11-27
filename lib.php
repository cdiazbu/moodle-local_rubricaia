<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Rúbrica IA.
 *
 * @package    local_rubricaia
 * @copyright  2026 Rúbrica IA contributors
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/** Add the workshop to the assignment's activity navigation. */
function local_rubricaia_extend_settings_navigation(settings_navigation $navigation, context $context): void {
    global $PAGE;
    if ($context->contextlevel != CONTEXT_MODULE || $PAGE->cm->modname !== 'assign'
            || !has_all_capabilities(['local/rubricaia:create', 'moodle/grade:managegradingforms'], $context)) {
        return;
    }
    $parent = $navigation->find('modulesettings', navigation_node::TYPE_SETTING);
    if ($parent) {
        $parent->add(get_string('pluginname', 'local_rubricaia'),
            new moodle_url('/local/rubricaia/index.php', ['id' => $PAGE->cm->id]),
            navigation_node::TYPE_SETTING, null, 'local_rubricaia', new pix_icon('i/grades', ''));
    }
}
