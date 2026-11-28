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

/**
 * Moodle owns AI action records, policy acceptances and native grading definitions.
 *
 * @package    local_rubricaia
 * @copyright  2026 Rúbrica IA contributors
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class provider implements \core_privacy\local\metadata\provider {
    /**
     * Describe the core subsystems that process workshop data.
     *
     * @param collection $collection Metadata collection.
     * @return collection Updated metadata collection.
     */
    public static function get_metadata(collection $collection): collection {
        $collection->link_subsystem('core_ai', 'privacy:metadata:core_ai');
        $collection->link_subsystem('core_grading', 'privacy:metadata:core_grading');
        return $collection;
    }
}
