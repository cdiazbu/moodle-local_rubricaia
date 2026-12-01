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

use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\approved_userlist;
use core_privacy\local\request\userlist;
use core_privacy\local\request\writer;
use local_rubricaia\privacy\provider;

/**
 * Test saved drafts independently of the session and of applied grading definitions.
 *
 * @package    local_rubricaia
 * @copyright  2026 Rúbrica IA contributors
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_rubricaia\drafts
 * @covers     \local_rubricaia\privacy\provider
 */
final class drafts_test extends \core_privacy\tests\provider_testcase {
    /**
     * Save, reopen, reject stale writes and strictly validate before publication.
     */
    public function test_incomplete_draft_lifecycle(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $course = $this->getDataGenerator()->create_course();
        $assign = $this->getDataGenerator()->create_module('assign', ['course' => $course->id, 'grade' => 10]);
        $context = \context_module::instance($assign->cmid);
        $userid = get_admin()->id;
        $rubric = workshop::example();
        $partial = $rubric;
        $partial['criteria'][0]['levels'][2] = ['text' => '', 'score' => ''];
        $content = ['rubric' => $partial, 'example' => true];
        $first = drafts::write($context, $assign->id, null, $content);
        $saved = drafts::get($context->id, $userid);
        $this->assertSame($content, json_decode($saved->content, true));
        $this->assertNull(publisher::blocker($context, $assign->id));
        try {
            rubric::validate($partial, 3, 4, false);
            $this->fail('A blank descriptor must block publication.');
        } catch (\moodle_exception $e) {
            $this->assertSame('invaliddescriptor', $e->errorcode);
        }
        $second = drafts::write($context, $assign->id, $first, ['rubric' => $rubric, 'example' => true]);
        $this->assertNotSame($first, $second);
        try {
            drafts::write($context, $assign->id, $first, null);
            $this->fail('A stale request must not discard newer work.');
        } catch (\moodle_exception $e) {
            $this->assertSame('staledraft', $e->errorcode);
        }
        publisher::apply($context, $assign->id, $rubric, $second);
        $this->assertNull(drafts::get($context->id, $userid));
        $this->assertSame('alreadydefined', publisher::blocker($context, $assign->id));
    }

    /**
     * Scope export and erasure by owner and assignment, including activity deletion.
     */
    public function test_private_drafts(): void {
        $this->resetAfterTest();
        $generator = $this->getDataGenerator();
        $course = $generator->create_course();
        $assign = $generator->create_module('assign', ['course' => $course->id]);
        $context = \context_module::instance($assign->cmid);
        $first = $generator->create_user();
        $second = $generator->create_user();
        $content = ['rubric' => workshop::example(), 'example' => true];
        foreach ([$first, $second] as $user) {
            $generator->enrol_user($user->id, $course->id, 'editingteacher');
            $this->setUser($user);
            drafts::write($context, $assign->id, null, $content);
        }
        $this->assertEquals([$context->id], provider::get_contexts_for_userid($first->id)->get_contextids());
        $owners = new userlist($context, 'local_rubricaia');
        provider::get_users_in_context($owners);
        $this->assertEqualsCanonicalizing([$first->id, $second->id], $owners->get_userids());
        $export = new approved_contextlist($first, 'local_rubricaia', [$context->id]);
        provider::export_user_data($export);
        $data = writer::with_context($context)->get_data([get_string('pluginname', 'local_rubricaia')]);
        $this->assertSame($content['rubric']['title'], $data->rubric->title);
        provider::delete_data_for_users(new approved_userlist($context, 'local_rubricaia', [$first->id]));
        $this->assertNull(drafts::get($context->id, $first->id));
        $this->assertNotNull(drafts::get($context->id, $second->id));
        $this->setAdminUser();
        course_delete_module($assign->cmid);
        $this->assertNull(drafts::get($context->id, $second->id));
    }
}
