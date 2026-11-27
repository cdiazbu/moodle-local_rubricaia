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

/** Contract shared by AI output, the editable draft and the Moodle grading form. */
final class rubric {
    public const MIN_CRITERIA = 2;
    public const MAX_CRITERIA = 8;
    public const MIN_LEVELS = 2;
    public const MAX_LEVELS = 5;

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

    public static function sizes(int $criteria, int $levels): void {
        if ($criteria < self::MIN_CRITERIA || $criteria > self::MAX_CRITERIA
                || $levels < self::MIN_LEVELS || $levels > self::MAX_LEVELS) {
            throw new \moodle_exception('invalidsize', 'local_rubricaia');
        }
    }

    /** Scores are supplied by the teacher during review. AI generates descriptors only. */
    public static function validate(array $raw, int $criteria, int $levels, bool $fromai): array {
        self::sizes($criteria, $levels);
        $rows = $raw['criteria'] ?? null;
        if (!is_array($rows) || !array_is_list($rows) || count($rows) !== $criteria) {
            throw new \moodle_exception('invalidshape', 'local_rubricaia');
        }
        $result = ['title' => self::text($raw['title'] ?? null, 200, 'invalidtitle'), 'criteria' => []];
        $names = [];
        foreach ($rows as $row) {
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
                    throw new \moodle_exception('duplicatelevels', 'local_rubricaia');
                }
                $descriptions[$descriptionkey] = true;
                $score = $fromai ? $i : ($cell['score'] ?? null);
                if ((!is_int($score) && !is_string($score)) || !preg_match('/^(0|[1-9][0-9]{0,2})$/D', (string)$score)
                        || ($i === 0 && (int)$score !== 0) || (int)$score <= $previous) {
                    throw new \moodle_exception('invalidscores', 'local_rubricaia');
                }
                $previous = (int)$score;
                $entries[] = ['text' => $description, 'score' => $previous];
            }
            $result['criteria'][] = ['name' => $name, 'levels' => $entries];
        }
        return $result;
    }

    public static function decode(string $answer, int $criteria, int $levels): array {
        $answer = trim($answer);
        if (strlen($answer) > 100000) {
            throw new \moodle_exception('invalidshape', 'local_rubricaia');
        }
        // Many text providers wrap valid JSON in a single Markdown code block.
        $answer = preg_replace('/\A\Q```\E(?:json)?\s*(.*?)\s*\Q```\E\z/is', '$1', $answer);
        $raw = json_decode($answer, true, 12);
        if (!is_array($raw)) {
            throw new \moodle_exception('invalidshape', 'local_rubricaia');
        }
        return self::validate($raw, $criteria, $levels, true);
    }
}
