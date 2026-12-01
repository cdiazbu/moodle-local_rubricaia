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
 * Contract shared by AI output, the editable draft and the Moodle grading form.
 *
 * @package    local_rubricaia
 * @copyright  2026 Rúbrica IA contributors
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class rubric {
    /** @var int Minimum number of criteria. */
    public const MIN_CRITERIA = 2;
    /** @var int Maximum number of criteria. */
    public const MAX_CRITERIA = 8;
    /** @var int Minimum number of levels per criterion. */
    public const MIN_LEVELS = 2;
    /** @var int Maximum number of levels per criterion. */
    public const MAX_LEVELS = 5;

    /**
     * Validate a required plain-text rubric field.
     *
     * @param mixed $value Input value.
     * @param int $limit Maximum length in characters.
     * @param string $error Language string for validation errors.
     * @return string Validated text.
     */
    public static function text(mixed $value, int $limit, string $error): string {
        if (!is_string($value)) {
            throw new \moodle_exception($error, 'local_rubricaia');
        }
        $value = trim(clean_param($value, PARAM_TEXT));
        if ($value === '' || \core_text::strlen($value) > $limit) {
            throw new \moodle_exception($error, 'local_rubricaia');
        }
        return $value;
    }

    /**
     * Check that the rubric dimensions are supported.
     *
     * @param int $criteria Criterion count.
     * @param int $levels Levels per criterion.
     */
    public static function sizes(int $criteria, int $levels): void {
        if (
            $criteria < self::MIN_CRITERIA || $criteria > self::MAX_CRITERIA
                || $levels < self::MIN_LEVELS || $levels > self::MAX_LEVELS
        ) {
            throw new \moodle_exception('invalidsize', 'local_rubricaia');
        }
    }

    /**
     * Validate a generated or teacher-edited rubric.
     *
     * @param array $raw Submitted rubric.
     * @param int $criteria Expected criterion count.
     * @param int $levels Expected levels per criterion.
     * @param bool $fromai Whether the provider supplied descriptors without points.
     * @return array Normalised rubric.
     */
    public static function validate(array $raw, int $criteria, int $levels, bool $fromai): array {
        self::sizes($criteria, $levels);
        $rows = $raw['criteria'] ?? null;
        if (!is_array($rows) || !array_is_list($rows) || count($rows) !== $criteria) {
            throw new \moodle_exception('invalidshape', 'local_rubricaia');
        }
        $result = ['title' => self::text($raw['title'] ?? null, 200, 'invalidtitle'), 'criteria' => []];
        $names = [];
        foreach ($rows as $rowindex => $row) {
            $name = self::text($row['name'] ?? null, 200, 'invalidcriterion');
            $key = \core_text::strtolower($name);
            $cells = $row['levels'] ?? null;
            if (isset($names[$key]) || !is_array($cells) || !array_is_list($cells) || count($cells) !== $levels) {
                throw new \moodle_exception('invalidshape', 'local_rubricaia');
            }
            $names[$key] = true;
            $previous = -1;
            $entries = [];
            $descriptions = [];
            foreach ($cells as $i => $cell) {
                $description = self::text($fromai ? $cell : ($cell['text'] ?? null), 600, 'invaliddescriptor');
                $descriptionkey = \core_text::strtolower($description);
                if (isset($descriptions[$descriptionkey])) {
                    throw self::cell_error('duplicatelevels', $rowindex, $i);
                }
                $descriptions[$descriptionkey] = true;
                $score = $fromai ? $i : ($cell['score'] ?? null);
                if (
                    (!is_int($score) && !is_string($score)) || !preg_match('/^(0|[1-9][0-9]{0,2})$/D', (string)$score)
                        || ($i === 0 && (int)$score !== 0) || (int)$score <= $previous
                ) {
                    throw self::cell_error('invalidscores', $rowindex, $i);
                }
                $previous = (int)$score;
                $entries[] = ['text' => $description, 'score' => $previous];
            }
            $result['criteria'][] = ['name' => $name, 'levels' => $entries];
        }
        return $result;
    }

    /**
     * Identify the cell that needs a correction.
     *
     * @param string $reason Localised error string identifier.
     * @param int $row Zero-based criterion.
     * @param int $level Zero-based level.
     * @return \moodle_exception Validation error.
     */
    private static function cell_error(string $reason, int $row, int $level): \moodle_exception {
        $details = (object)['criterion' => $row + 1, 'level' => $level + 1, 'reason' => get_string($reason, 'local_rubricaia')];
        return new \moodle_exception('badcell', 'local_rubricaia', '', $details);
    }

    /**
     * Bound the size of unfinished fields before storing a draft or an undo snapshot.
     *
     * @param array $raw Submitted title and rows in display order.
     */
    public static function check_draft(array $raw): void {
        if (\core_text::strlen($raw['title']) > 200) {
            throw new \moodle_exception('invalidtitle', 'local_rubricaia');
        }
        foreach ($raw['criteria'] as $row) {
            self::sizes(count($raw['criteria']), count($row['levels']));
            if (\core_text::strlen($row['name']) > 200) {
                throw new \moodle_exception('invalidcriterion', 'local_rubricaia');
            }
            foreach ($row['levels'] as $cell) {
                if (\core_text::strlen($cell['text']) > 600 || strlen((string)$cell['score']) > 8) {
                    throw new \moodle_exception('invalidbrief', 'local_rubricaia');
                }
            }
        }
    }

    /**
     * Change one dimension in the current draft while retaining incomplete teacher edits.
     *
     * @param array $raw Submitted title and rows in display order.
     * @param string $action Structural edit to perform.
     * @param int|null $position Zero-based row to remove.
     * @return array Resized draft.
     */
    public static function resize(array $raw, string $action, ?int $position = null): array {
        self::check_draft($raw);
        $rows = $raw['criteria'];
        $criteria = count($rows);
        $levels = count($rows[0]['levels']);
        switch ($action) {
            case 'addcriterion':
                self::sizes($criteria + 1, $levels);
                $cells = [];
                foreach (range(0, $levels - 1) as $score) {
                    $cells[] = ['text' => '', 'score' => $score];
                }
                $rows[] = ['name' => '', 'levels' => $cells];
                break;
            case 'removecriterion':
                self::sizes($criteria - 1, $levels);
                if ($position === null || !isset($rows[$position])) {
                    throw new \moodle_exception('invalidorder', 'local_rubricaia');
                }
                array_splice($rows, $position, 1);
                break;
            case 'addlevel':
                self::sizes($criteria, $levels + 1);
                foreach ($rows as $index => $row) {
                    $last = (int)$row['levels'][$levels - 1]['score'];
                    $rows[$index]['levels'][] = ['text' => '', 'score' => $last < 999 ? $last + 1 : ''];
                }
                break;
            case 'removelevel':
                self::sizes($criteria, $levels - 1);
                foreach (array_keys($rows) as $index) {
                    array_pop($rows[$index]['levels']);
                }
                break;
            default:
                throw new \moodle_exception('staledraft', 'local_rubricaia');
        }
        $raw['criteria'] = $rows;
        return $raw;
    }

    /**
     * Decode the JSON document returned by a text provider.
     *
     * @param string $answer Provider response.
     * @param int $criteria Requested criterion count.
     * @param int $levels Requested level count.
     * @return array Validated rubric.
     */
    public static function decode(string $answer, int $criteria, int $levels): array {
        $answer = trim($answer);
        if (strlen($answer) > 100000) {
            throw new \moodle_exception('invalidshape', 'local_rubricaia');
        }
        // Many text providers wrap valid JSON in a single Markdown code block.
        $answer = preg_replace('/\A\x60{3}(?:json)?\s*(.*?)\s*\x60{3}\z/is', '$1', $answer);
        $raw = json_decode($answer, true, 12);
        if (!is_array($raw)) {
            throw new \moodle_exception('invalidjson', 'local_rubricaia');
        }
        return self::validate($raw, $criteria, $levels, true);
    }
}
