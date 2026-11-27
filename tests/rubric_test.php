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

namespace local_rubricaia;

/** @covers \local_rubricaia\rubric */
final class rubric_test extends \advanced_testcase {
    public function test_reject_duplicate_scores_after_manual_edit(): void {
        $draft = workshop::example();
        $draft['criteria'][1]['levels'][2]['score'] = 1;
        $this->expectException(\moodle_exception::class);
        rubric::validate($draft, 3, 4, false);
    }

    public function test_reject_partial_provider_output(): void {
        $this->expectException(\moodle_exception::class);
        rubric::decode('{"title":"Report","criteria":[]}', 3, 4);
    }

    public function test_markdown_json_and_teacher_score_weight(): void {
        $json = '{"title":"Report","criteria":[{"name":"Accuracy","levels":["No data","Cites data"]},'
            . '{"name":"Reasoning","levels":["No link","Explains link"]}]}';
        $draft = rubric::decode("```json\n" . $json . "\n```", 2, 2);
        $draft['criteria'][0]['levels'][1]['score'] = '4';
        $edited = rubric::validate($draft, 2, 2, false);
        $this->assertSame(4, $edited['criteria'][0]['levels'][1]['score']);
        $this->assertSame(1, $edited['criteria'][1]['levels'][1]['score']);
    }
}
