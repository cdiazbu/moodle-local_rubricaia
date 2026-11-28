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

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    $settings = new admin_settingpage('local_rubricaia', get_string('pluginname', 'local_rubricaia'));
    $ADMIN->add('localplugins', $settings);
    $url = new moodle_url('/admin/settings.php', ['section' => 'aiprovider']);
    $link = html_writer::link($url, get_string('configureprovider', 'local_rubricaia'), ['class' => 'btn btn-primary']);
    $settings->add(new admin_setting_heading(
        'local_rubricaia/connection',
        get_string('connection', 'local_rubricaia'),
        html_writer::tag('p', get_string('setupguide', 'local_rubricaia')) . $link
    ));
}
