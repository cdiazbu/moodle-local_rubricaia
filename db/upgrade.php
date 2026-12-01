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

defined('MOODLE_INTERNAL') || die();

/**
 * Upgrade the plugin database.
 *
 * @param int $oldversion Installed version.
 * @return bool Whether the upgrade completed.
 */
function xmldb_local_rubricaia_upgrade(int $oldversion): bool {
    global $DB;
    if ($oldversion < 2026120100) {
        $manager = $DB->get_manager();
        if (!$manager->table_exists('local_rubricaia_draft')) {
            $manager->install_one_table_from_xmldb_file(__DIR__ . '/install.xml', 'local_rubricaia_draft');
        }
        upgrade_plugin_savepoint(true, 2026120100, 'local', 'rubricaia');
    }
    return true;
}
