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

/** Display data and the local worked example. */
final class workshop {
    public static function options(array $values, mixed $current): array {
        $options = [];
        foreach ($values as $value => $label) {
            $options[] = ['value' => $value, 'label' => $label, 'selected' => (string)$value === (string)$current];
        }
        return $options;
    }

    public static function languages(): array {
        return ['es' => 'Español', 'en' => 'English', 'ca' => 'Català', 'eu' => 'Euskara',
            'gl' => 'Galego', 'fr' => 'Français', 'pt' => 'Português'];
    }

    public static function example(string $type = 'oral'): array {
        $prefix = $type === 'plastic' ? 'plastic' : 'example';
        $count = $type === 'plastic' ? 6 : 3;
        $criteria = [];
        foreach (range(1, $count) as $i) {
            $levels = [];
            foreach (range(0, 3) as $j) {
                $levels[] = get_string($prefix . $i . 'level' . $j, 'local_rubricaia');
            }
            $criteria[] = ['name' => get_string($prefix . 'criterion' . $i, 'local_rubricaia'), 'levels' => $levels];
        }
        return rubric::validate(['title' => get_string($prefix . 'title', 'local_rubricaia'), 'criteria' => $criteria],
            $count, 4, true);
    }

    public static function review(array $raw, bool $example): array {
        $rows = [];
        $total = 0;
        foreach ($raw['criteria'] as $i => $row) {
            $levels = [];
            foreach ($row['levels'] as $j => $level) {
                $levels[] = ['ci' => $i, 'li' => $j, 'ordinal' => $j + 1, 'text' => $level['text'], 'score' => $level['score']];
            }
            $rows[] = ['ci' => $i, 'ordinal' => $i + 1, 'name' => $row['name'], 'levels' => $levels];
            $total += max(array_map('intval', array_column($levels, 'score')));
        }
        return ['title' => $raw['title'], 'rows' => $rows, 'total' => $total, 'example' => $example,
            'matrixlevels' => range(1, count($rows[0]['levels']))];
    }
}
