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
 * @covers \local_rubricaia\rubric
 *
 * @package    local_rubricaia
 * @copyright  2026 Rúbrica IA contributors
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class rubric_test extends \advanced_testcase {
    /**
     * A structural edit keeps unfinished text, order and custom points.
     */
    public function test_resize_partial_draft(): void {
        $draft = workshop::example();
        $draft['criteria'][0]['levels'][3] = ['text' => '', 'score' => 6];
        $larger = rubric::resize($draft, 'addlevel');
        $this->assertSame(['text' => '', 'score' => 7], $larger['criteria'][0]['levels'][4]);
        $this->assertSame($draft, rubric::resize($larger, 'removelevel'));
        $larger = rubric::resize($draft, 'addcriterion');
        $this->assertSame($draft, rubric::resize($larger, 'removecriterion', 3));
        $this->expectException(\moodle_exception::class);
        rubric::resize(rubric::resize($draft, 'removecriterion', 2), 'removecriterion', 1);
    }

    /**
     * Verify reject duplicate scores after manual edit.
     */
    public function test_reject_duplicate_scores_after_manual_edit(): void {
        $draft = workshop::example();
        $draft['criteria'][1]['levels'][2]['score'] = 1;
        $this->expectException(\moodle_exception::class);
        rubric::validate($draft, 3, 4, false);
    }

    /**
     * Verify reject partial provider output.
     */
    public function test_reject_partial_provider_output(): void {
        $this->expectException(\moodle_exception::class);
        rubric::decode('{"title":"Report","criteria":[]}', 3, 4);
    }

    /**
     * Verify markdown json and teacher score weight.
     */
    public function test_markdown_json_and_teacher_score_weight(): void {
        $json = '{"title":"Report","criteria":[{"name":"Accuracy","levels":["No data","Cites data"]},'
            . '{"name":"Reasoning","levels":["No link","Explains link"]}]}';
        $draft = rubric::decode("\x60\x60\x60json\n" . $json . "\n\x60\x60\x60", 2, 2);
        $draft['criteria'][0]['levels'][1]['score'] = '4';
        $edited = rubric::validate($draft, 2, 2, false);
        $this->assertSame(4, $edited['criteria'][0]['levels'][1]['score']);
        $this->assertSame(1, $edited['criteria'][1]['levels'][1]['score']);
    }
}
