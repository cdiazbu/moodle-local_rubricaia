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

use local_rubricaia\ai;
use local_rubricaia\drafts;
use local_rubricaia\publisher;
use local_rubricaia\rubric;
use local_rubricaia\workshop;

require(__DIR__ . '/../../config.php');

$id = required_param('id', PARAM_INT);
[$course, $cm] = get_course_and_cm_from_cmid($id, 'assign');
require_login($course, true, $cm);
$context = context_module::instance($id);
require_capability('local/rubricaia:create', $context);
require_capability('moodle/grade:managegradingforms', $context);
$assignment = $DB->get_record('assign', ['id' => $cm->instance], 'id,name,intro,introformat,grade', MUST_EXIST);
$url = new moodle_url('/local/rubricaia/index.php', ['id' => $id]);
$activityurl = new moodle_url('/mod/assign/view.php', ['id' => $id]);
$manageurl = publisher::manager($context)->get_management_url($activityurl);
$PAGE->set_url($url);
$PAGE->set_context($context);
$PAGE->set_cm($cm, $course);
$PAGE->set_pagelayout('incourse');
$PAGE->set_title(get_string('pluginname', 'local_rubricaia'));
$PAGE->set_heading($course->fullname);
$PAGE->activityheader->disable();
$PAGE->requires->js('/local/rubricaia/ui.js');

$st = 'local_rubricaia';
$reason = publisher::blocker($context, $assignment->id);
$available = !$reason && ai::available($context);
$accepted = \core_ai\manager::get_user_policy_status($USER->id);
$admin = has_capability('moodle/site:config', context_system::instance());
$drafts = $SESSION->local_rubricaia ?? [];
// Bound temporary session storage on shared teaching accounts.
$drafts = array_filter($drafts, static fn($d) => $d['time'] > time() - DAYSECS);
$saved = drafts::get($context->id, $USER->id);
$post = $_SERVER['REQUEST_METHOD'] === 'POST';
if (!$post && ($drafts[$id]['revision'] ?? null) !== ($saved->revision ?? null)) {
    unset($drafts[$id]);
}
if (!isset($drafts[$id])) {
    $defaultlang = substr(current_language(), 0, 2);
    $intro = trim(content_to_text($assignment->intro, $assignment->introformat));
    $task = trim(content_to_text($assignment->name, FORMAT_PLAIN) . "\n" . $intro);
    $drafts[$id] = ['token' => bin2hex(random_bytes(16)), 'time' => time(), 'rubric' => null, 'example' => false,
        'brief' => ['task' => \core_text::substr($task, 0, 8000), 'focus' => '', 'ncriteria' => 4, 'nlevels' => 4,
            'language' => array_key_exists($defaultlang, workshop::languages()) ? $defaultlang : 'es']];
    if ($saved) {
        $content = json_decode($saved->content, true, 512, JSON_THROW_ON_ERROR);
        $drafts[$id]['rubric'] = $content['rubric'];
        $drafts[$id]['example'] = $content['example'];
        $drafts[$id]['revision'] = $saved->revision;
        $drafts[$id]['saved'] = true;
    }
}
$state = $drafts[$id];
$error = '';
$rawreview = null;
if ($post) {
    require_sesskey();
    $action = required_param('action', PARAM_ALPHANUM);
    $token = required_param('token', PARAM_ALPHANUM);
    try {
        if (!hash_equals($state['token'], $token)) {
            throw new moodle_exception('staledraft', $st);
        }
        if ($reason && !($action === 'restart' && $saved)) {
            throw new moodle_exception($reason, $st);
        }
        if ($action === 'generate' && $state['rubric'] === null) {
            $brief = ['task' => required_param('task', PARAM_TEXT), 'focus' => optional_param('focus', '', PARAM_TEXT),
                'ncriteria' => required_param('ncriteria', PARAM_INT), 'nlevels' => required_param('nlevels', PARAM_INT),
                'language' => required_param('language', PARAM_ALPHA)];
            $state['brief'] = $brief;
            $brief['task'] = rubric::text($brief['task'], 8000, 'invalidtask');
            rubric::sizes($brief['ncriteria'], $brief['nlevels']);
            if (\core_text::strlen($brief['focus']) > 2000 || !isset(workshop::languages()[$brief['language']])) {
                throw new moodle_exception('invalidbrief', $st);
            }
            if (!$available) {
                throw new moodle_exception('unavailable', $st);
            }
            if (!$accepted) {
                if (!optional_param('acceptpolicy', false, PARAM_BOOL)) {
                    throw new moodle_exception('needpolicy', $st);
                }
                require_capability('moodle/ai:acceptpolicy', context_user::instance($USER->id));
                \core_ai\manager::user_policy_accepted($USER->id, $context->id);
                $accepted = \core_ai\manager::get_user_policy_status($USER->id);
            }
            $brief['language'] = workshop::languages()[$brief['language']];
            $state['rubric'] = ai::generate($context, $USER->id, $brief);
            $state['example'] = false;
        } else if ($action === 'example' && $state['rubric'] === null) {
            $state['rubric'] = workshop::example(optional_param('exampletype', 'oral', PARAM_ALPHA));
            $state['example'] = true;
        } else if ($action === 'restart' && $state['rubric'] !== null) {
            drafts::write($context, $assignment->id, $state['revision'] ?? null, null);
            $state['rubric'] = null;
            $state['example'] = false;
            unset($state['previous'], $state['revision'], $state['saved']);
        } else if ($action === 'restore' && isset($state['previous'])) {
            $state['rubric'] = $state['previous'];
            unset($state['previous'], $state['saved']);
        } else if ($state['rubric'] !== null) {
            $rows = $state['rubric']['criteria'];
            $nlevels = count($rows[0]['levels']);
            $indices = array_keys($rows);
            $order = optional_param_array('roworder', $indices, PARAM_INT);
            $sorted = $order;
            sort($sorted, SORT_NUMERIC);
            if ($sorted !== $indices) {
                throw new moodle_exception('invalidorder', $st);
            }
            $rawreview = ['title' => optional_param('title', '', PARAM_TEXT), 'criteria' => []];
            foreach ($order as $i) {
                $row = $rows[$i];
                $record = ['name' => optional_param('name_' . $i, '', PARAM_TEXT), 'levels' => []];
                foreach (array_keys($row['levels']) as $j) {
                    $suffix = $i . '_' . $j;
                    $record['levels'][] = ['text' => optional_param('descriptor_' . $suffix, '', PARAM_TEXT),
                        'score' => optional_param('score_' . $suffix, '', PARAM_RAW_TRIMMED)];
                }
                $rawreview['criteria'][] = $record;
            }
            if ($action === 'apply') {
                $rubric = rubric::validate($rawreview, count($rows), $nlevels, false);
                publisher::apply($context, $assignment->id, $rubric, $state['revision'] ?? null);
                unset($SESSION->local_rubricaia[$id]);
                redirect($manageurl, get_string('applied', $st), null, \core\output\notification::NOTIFY_SUCCESS);
            } else if ($action === 'savedraft') {
                $content = ['rubric' => $rawreview, 'example' => $state['example']];
                $state['revision'] = drafts::write($context, $assignment->id, $state['revision'] ?? null, $content);
                $state['rubric'] = $rawreview;
                $state['saved'] = true;
                unset($state['previous']);
            } else {
                $position = null;
                if (preg_match('/^removecriterion([0-7])$/D', $action, $match)) {
                    $position = array_search((int)$match[1], $order, true);
                    if ($position === false) {
                        throw new moodle_exception('invalidorder', $st);
                    }
                    $action = 'removecriterion';
                }
                $state['rubric'] = rubric::resize($rawreview, $action, $position);
                $state['previous'] = $rawreview;
                unset($state['saved']);
            }
        } else {
            throw new moodle_exception('staledraft', $st);
        }
        $state['token'] = bin2hex(random_bytes(16));
    } catch (moodle_exception $e) {
        $error = $e->module === $st ? $e->getMessage() : get_string('unexpected', $st);
    }
}
$state['time'] = time();
unset($drafts[$id]);
$drafts[$id] = $state;
$SESSION->local_rubricaia = array_slice($drafts, -8, null, true);
if ($post && $error === '') {
    if ($action === 'savedraft') {
        redirect($url, get_string('draftsaved', $st), null, \core\output\notification::NOTIFY_SUCCESS);
    }
    redirect($url);
}

$brief = $state['brief'];
$review = $state['rubric'] !== null;
$countoptions = range(rubric::MIN_CRITERIA, rubric::MAX_CRITERIA);
$leveloptions = range(rubric::MIN_LEVELS, rubric::MAX_LEVELS);
$data = [
    'url' => $url->out(false), 'cmid' => $id, 'sesskey' => sesskey(), 'token' => $state['token'],
    'activity' => format_string($assignment->name, true, ['context' => $context, 'escape' => false]),
    'activityurl' => $activityurl->out(false), 'manageurl' => $manageurl->out(false), 'error' => $error,
    'blocked' => $reason ? get_string($reason, $st) : '', 'review' => $review, 'available' => $available,
    'draftstatus' => get_string(empty($state['saved']) ? 'sessioncurrent' : 'draftcurrent', $st),
    'canforget' => $reason && $saved,
    'settingsurl' => $admin ? (new moodle_url('/admin/settings.php', ['section' => 'aiprovider']))->out(false) : '',
    'needpolicy' => !$accepted, 'policy' => get_string('userpolicy', 'core_ai'),
    'task' => $brief['task'], 'focus' => $brief['focus'],
    'criteriaoptions' => workshop::options(array_combine($countoptions, $countoptions), $brief['ncriteria']),
    'leveloptions' => workshop::options(array_combine($leveloptions, $leveloptions), $brief['nlevels']),
    'languageoptions' => workshop::options(workshop::languages(), $brief['language']),
    'grademax' => (int)$assignment->grade,
];
if ($review) {
    $data += workshop::review($rawreview ?: $state['rubric'], $state['example']);
    $data['unsaved'] = $rawreview !== null;
    $data['canrestore'] = isset($state['previous']);
    $data['gradelocked'] = publisher::grade_locked($assignment->id);
}
echo $OUTPUT->header();
echo $OUTPUT->render_from_template('local_rubricaia/workshop', $data);
echo $OUTPUT->footer();
