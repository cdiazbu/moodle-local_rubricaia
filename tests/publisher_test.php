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
 * Test the native rubric workflow.
 *
 * @covers \local_rubricaia\publisher
 *
 * @package    local_rubricaia
 * @copyright  2026 Rúbrica IA contributors
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class publisher_test extends \advanced_testcase {
    public function test_plastics_template_preserves_order_and_weights(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $generator = $this->getDataGenerator();
        $course = $generator->create_course();
        $assign = $generator->create_module('assign', ['course' => $course->id, 'grade' => 10]);
        $context = \context_module::instance($assign->cmid);
        $draft = workshop::example('plastic');
        $draft['criteria'] = array_reverse($draft['criteria']);
        $draft['criteria'][0]['levels'][3]['score'] = 6;
        publisher::apply($context, $assign->id, $draft);
        $controller = publisher::manager($context)->get_controller('rubric');
        $criteria = array_values($controller->get_definition()->rubric_criteria);
        $this->assertSame(array_column($draft['criteria'], 'name'), array_column($criteria, 'description'));
        $this->assertEquals(6, max(array_column($criteria[0]['levels'], 'score')));
        $this->assertSame(21, workshop::review($draft, true)['total']);
    }

    /**
     * Verify native ready definition and repeat protection.
     */
    public function test_native_ready_definition_and_repeat_protection(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $generator = $this->getDataGenerator();
        $course = $generator->create_course();
        $assign = $generator->create_module('assign', ['course' => $course->id, 'grade' => 10]);
        $context = \context_module::instance($assign->cmid);
        $draft = workshop::example();
        publisher::apply($context, $assign->id, $draft);
        $manager = publisher::manager($context);
        $this->assertSame('rubric', $manager->get_active_method());
        $controller = $manager->get_controller('rubric');
        $this->assertTrue($controller->is_form_available());
        $this->assertCount(3, $controller->get_definition()->rubric_criteria);
        $this->assertSame('alreadydefined', publisher::blocker($context, $assign->id));
        $this->expectException(\moodle_exception::class);
        publisher::apply($context, $assign->id, $draft);
    }
}
