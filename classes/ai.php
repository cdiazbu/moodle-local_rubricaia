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

use core_ai\aiactions\generate_text;
use core_ai\manager;

/**
 * Delegates credentials, provider routing, rate limits and usage records to Moodle.
 *
 * @package    local_rubricaia
 * @copyright  2026 Rúbrica IA contributors
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class ai {
    /**
     * Check whether text generation is available at the assignment.
     *
     * @param \context_module $context Module context.
     * @return bool Whether a text provider can process the action.
     */
    public static function available(\context_module $context): bool {
        $manager = \core\di::get(manager::class);
        return $manager->is_action_available(generate_text::class)
            && (!method_exists($manager, 'is_action_enabled_in_context')
                || $manager->is_action_enabled_in_context($context, generate_text::class));
    }

    /**
     * Request and validate a rubric through the site AI manager.
     *
     * @param \context_module $context Module context.
     * @param int $userid Requesting user.
     * @param array $brief Validated teaching brief.
     * @return array Normalised rubric.
     */
    public static function generate(\context_module $context, int $userid, array $brief): array {
        if (!self::available($context)) {
            throw new \moodle_exception('unavailable', 'local_rubricaia');
        }
        if (!manager::get_user_policy_status($userid)) {
            throw new \moodle_exception('needpolicy', 'local_rubricaia');
        }
        $criteria = $brief['ncriteria'];
        $levels = $brief['nlevels'];
        $input = json_encode(['task' => $brief['task'], 'instructions' => $brief['focus'],
            'language' => $brief['language']], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        $language = $brief['language'];
        if ($language === 'Español') {
            $instructions = "Eres docente. Diseña en español una rúbrica analítica para la tarea indicada. "
                . "Escribe exactamente {$criteria} criterios distintos con {$levels} niveles por criterio, de menor a mayor logro. "
                . "Titula cada criterio con un nombre breve, sin numerarlo. Ajusta el vocabulario a la edad y los objetivos. "
                . "Cada nivel debe describir algo que el docente pueda observar en el trabajo. El primero describe un desempeño "
                . "que obtiene cero puntos. Por ejemplo, en un criterio sobre fuentes, distingue entre presentar la afirmación "
                . "sin fuente, identificar la fuente y explicar cómo la fuente respalda la afirmación. Usa detalles de esta tarea. "
                . "Evita limitarte a expresiones como «insuficiente», «suficiente» o «excelente». "
                . "El título y los nombres admiten 200 caracteres. Cada descriptor admite 600. "
                . "Completa cada hueco de la plantilla y conserva todos sus criterios y niveles. "
                . "Devuelve solo JSON. Todas las frases del contenido deben estar en español.";
        } else {
            $instructions = "Write the entire rubric in {$language}. Use exactly {$criteria} distinct criteria and exactly "
                . "{$levels} achievement levels per criterion, from zero evidence to strongest performance. "
                . "Describe observable features of the actual task and concrete differences between adjacent levels. "
                . "Honour the learning objectives and student age. Use concise criterion names without numbering. "
                . "Limit the title and names to 200 characters each and each descriptor to 600. "
                . "Fill every placeholder in the template and preserve its dimensions. "
                . "Return JSON only. Every title, criterion and descriptor must be in {$language}.";
        }
        $criterion = ['name' => '…', 'levels' => array_fill(0, $levels, '…')];
        $template = ['title' => '…', 'criteria' => array_fill(0, $criteria, $criterion)];
        $prompt = $instructions . "\n" . json_encode($template, JSON_UNESCAPED_UNICODE) . "\n" . $input;
        $action = new generate_text(contextid: $context->id, userid: $userid, prompttext: $prompt);
        try {
            $response = \core\di::get(manager::class)->process_action($action);
        } catch (\moodle_exception $e) {
            // Some providers raise an exception for timeouts or connection failures.
            throw new \moodle_exception('providerfailed', 'local_rubricaia');
        }
        if (!$response->get_success()) {
            $error = match ((int)$response->get_errorcode()) {
                401, 403 => 'providerauth',
                429 => 'providerquota',
                default => 'providerfailed',
            };
            throw new \moodle_exception($error, 'local_rubricaia');
        }
        return rubric::decode((string)($response->get_response_data()['generatedcontent'] ?? ''), $criteria, $levels);
    }
}
