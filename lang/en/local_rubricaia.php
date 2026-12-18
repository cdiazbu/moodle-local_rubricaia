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

$string['acceptpolicy'] = 'I have read and accept Moodle’s AI usage policy.';
$string['addcriterion'] = 'Add criterion';
$string['addlevel'] = 'Add a level to every criterion';
$string['alreadydefined'] = 'This assignment already has a rubric. View or edit it in advanced grading.';
$string['alreadygraded'] = 'This assignment already has grades. To create a new rubric, use an ungraded assignment.';
$string['applied'] = 'Rubric activated. You can now use it to grade this assignment.';
$string['apply'] = 'Apply rubric to assignment';
$string['applystep'] = 'Apply';
$string['back'] = 'Back to assignment';
$string['badcell'] = 'Criterion {$a->criterion}, level {$a->level}. {$a->reason}';
$string['busy'] = 'Someone else is applying a rubric. Reload this page to see the result.';
$string['configureprovider'] = 'Configure AI provider';
$string['connection'] = 'AI connection';
$string['criteria'] = 'Criteria';
$string['criterion'] = 'Criterion';
$string['descriptor'] = 'Descriptor';
$string['draftcurrent'] = 'Draft saved to your account for this assignment.';
$string['draftsaved'] = 'Draft saved. Return to this assignment with the same account to continue.';
$string['duplicatelevels'] = 'Two levels in the same criterion have the same descriptor. Describe a different performance at each level.';
$string['editmatrix'] = 'Edit matrix';
$string['editstructure'] = 'Change rubric structure';
$string['example1level0'] = 'Lists isolated ideas without introducing the topic.';
$string['example1level1'] = 'Introduces the topic but moves between ideas without explaining their relationship.';
$string['example1level2'] = 'States a main idea, orders the arguments and ends with a related conclusion.';
$string['example1level3'] = 'States a thesis, connects each argument to the previous one and closes by showing how the evidence supports the conclusion.';
$string['example2level0'] = 'Makes claims without examples or sources.';
$string['example2level1'] = 'Mentions an example but leaves the claim it supports unclear.';
$string['example2level2'] = 'Connects each main claim to a relevant example and identifies its source.';
$string['example2level3'] = 'Compares two identifiable sources and explains what each contributes to the argument.';
$string['example3level0'] = 'Reads from the supporting material without explaining its message to the audience.';
$string['example3level1'] = 'Explains part of the talk in their own words but leaves terms unexplained.';
$string['example3level2'] = 'Clarifies key terms with examples and uses pauses to separate ideas.';
$string['example3level3'] = 'Adapts examples to the audience, signals transitions and rephrases an idea in response to a question.';
$string['examplebody'] = 'Choose a general oral presentation or an investigation of a plastic using real samples. Both templates work without an AI connection.';
$string['examplecard'] = 'Try a worked example';
$string['examplecriterion1'] = 'Structure of the talk';
$string['examplecriterion2'] = 'Use of evidence';
$string['examplecriterion3'] = 'Communication with the audience';
$string['examplesource'] = 'Worked example · Oral presentation';
$string['exampletitle'] = 'Oral presentation with evidence';
$string['focus'] = 'Guidance for the AI';
$string['focusplaceholder'] = 'For example, for year 8, assess whether claims cite a source and whether facts are distinguished from opinions.';
$string['forgetdraft'] = 'Discard my saved draft';
$string['generate'] = 'Generate AI draft';
$string['gradehint'] = 'Moodle scales the total to the assignment maximum of {$a} points.';
$string['invalidbrief'] = 'Check the language and keep guidance within 2,000 characters.';
$string['invalidcriterion'] = 'Each criterion needs a name of up to 200 characters.';
$string['invaliddescriptor'] = 'Each level needs a descriptor of up to 600 characters.';
$string['invalidjson'] = 'The provider returned an unreadable or incomplete response. Try fewer criteria or levels. Generating again may use more quota.';
$string['invalidorder'] = 'The criterion order could not be read. Reopen the draft.';
$string['invalidscores'] = 'The first level in each criterion must score 0. Subsequent scores must be increasing whole numbers up to 999.';
$string['invalidshape'] = 'The draft must contain the requested numbers of criteria and levels and unique criterion names. Check your guidance and try again.';
$string['invalidsize'] = 'Choose 2–8 criteria and 2–5 levels.';
$string['invalidtask'] = 'Write an assignment brief between 1 and 8,000 characters long.';
$string['invalidtitle'] = 'Enter a rubric name of up to 200 characters.';
$string['language'] = 'Rubric language';
$string['level'] = 'Level';
$string['levels'] = 'Levels per criterion';
$string['lockeditem'] = 'This assignment’s grade item is locked. You can apply the rubric now. To record grades, unlock the item in gradebook setup.';
$string['manage'] = 'Open advanced grading';
$string['matrixpreview'] = 'Preview rubric';
$string['movedown'] = '↓ Move down';
$string['moveup'] = '↑ Move up';
$string['needpoints'] = 'Select Point as the grade type in the assignment settings to apply a rubric.';
$string['needpolicy'] = 'Accept the AI usage policy to generate your first draft.';
$string['norubric'] = 'The rubric method is disabled on this site. An administrator can enable it in advanced grading settings.';
$string['openexample'] = 'Open editable example';
$string['optional'] = 'Optional';
$string['othermethod'] = 'This assignment uses another advanced grading method. You can review it from the assignment.';
$string['pendingchanges'] = 'You have unsaved changes.';
$string['plastic1level0'] = 'Names the material without representing its structure.';
$string['plastic1level1'] = 'Draws a chain but leaves its repeating unit unidentified.';
$string['plastic1level2'] = 'Represents the repeating unit and shows how it connects within the polymer chain.';
$string['plastic1level3'] = 'Uses the diagram to explain how a structural feature influences the behaviour of the material.';
$string['plastic2level0'] = 'Uses adjectives without identifying a testable property.';
$string['plastic2level1'] = 'Identifies a property but does not describe how it manifests itself.';
$string['plastic2level2'] = 'Describes two properties and gives an observation or measurement illustrating each.';
$string['plastic2level3'] = 'Compares one property with that of another material under similar conditions and uses available evidence to explain the difference.';
$string['plastic3level0'] = 'Lists objects without connecting them to the plastic under study.';
$string['plastic3level1'] = 'Identifies a specific use but leaves the choice of plastic unexplained.';
$string['plastic3level2'] = 'Explains two uses and connects each to a relevant property.';
$string['plastic3level3'] = 'Also identifies a limitation for one use and justifies a possible alternative.';
$string['plastic4level0'] = 'Provides no identifiable sample or demonstration of its use.';
$string['plastic4level1'] = 'Shows an object and names its use but gives no basis for identifying its material.';
$string['plastic4level2'] = 'Presents a sample, explains the basis for its identification and points to a feature that makes use of a material property.';
$string['plastic4level3'] = 'Uses the sample to demonstrate its function and distinguishes direct observations from information confirmed by a label or data sheet.';
$string['plastic5level0'] = 'The audience cannot locate the information needed to follow the explanation.';
$string['plastic5level1'] = 'The slides identify the topic but images lack labels or references needed to interpret them.';
$string['plastic5level2'] = 'Organises structure, properties, uses and samples into a legible sequence with labelled figures and identifiable sources.';
$string['plastic5level3'] = 'Connects photographs of the samples to diagrams or data and directs attention to the detail supporting each explanation.';
$string['plastic6level0'] = 'Reads isolated fragments without explaining how the phases connect.';
$string['plastic6level1'] = 'Introduces the phases but leaves terms unexplained or loses the thread during transitions.';
$string['plastic6level2'] = 'Explains each phase in their own words, clarifies technical terms and relates the sample to the main idea.';
$string['plastic6level3'] = 'Connects the phases and returns to an observation from the sample to support the final conclusion.';
$string['plasticcriterion1'] = 'Polymer structure';
$string['plasticcriterion2'] = 'Material properties';
$string['plasticcriterion3'] = 'Uses and material selection';
$string['plasticcriterion4'] = 'Physical samples';
$string['plasticcriterion5'] = 'Presentation materials';
$string['plasticcriterion6'] = 'Oral communication';
$string['plastictitle'] = 'A plastic in everyday life';
$string['pluginname'] = 'Rubric AI';
$string['prepare'] = 'Prepare';
$string['preparelead'] = 'What should students demonstrate? Start with the assignment brief and choose how to assess it.';
$string['preparetitle'] = 'Design your rubric';
$string['printmatrix'] = 'Print rubric';
$string['privacy:metadata:core_ai'] = 'Moodle manages policy acceptance, sends the task and guidance to the AI provider and records AI usage.';
$string['privacy:metadata:core_grading'] = 'Moodle advanced grading stores the approved rubric and its author.';
$string['privacy:metadata:draft'] = 'An unfinished rubric saved by its author for one assignment.';
$string['privacy:metadata:draft:content'] = 'Draft title, criteria, level descriptions, scores and whether a template was used.';
$string['privacy:metadata:draft:contextid'] = 'The assignment context to which the draft belongs.';
$string['privacy:metadata:draft:timemodified'] = 'When the author last saved the draft.';
$string['privacy:metadata:draft:userid'] = 'The teacher who saved the draft.';
$string['providerauth'] = 'The provider rejected the connection. Ask an administrator to check the key and model access.';
$string['providerfailed'] = 'The provider could not generate the rubric. Try again or ask an administrator to check the connection.';
$string['providerquota'] = 'The provider reached a usage limit. Check the service quota before retrying.';
$string['readpolicy'] = 'Read the AI usage policy';
$string['removecriterion'] = 'Remove criterion';
$string['removelevel'] = 'Remove the last level from every criterion';
$string['restart'] = 'Discard draft and go back';
$string['restartconfirm'] = 'Discard this draft and its saved copy?';
$string['restoreconfirm'] = 'Restore the draft from before the structural change and discard subsequent edits?';
$string['restorestructure'] = 'Restore draft from before the structural change';
$string['review'] = 'Review';
$string['reviewlead'] = 'Read the levels from left to right. Refine the language and scores before activating the rubric for this assignment.';
$string['reviewtitle'] = 'Review your rubric';
$string['rubricaia:create'] = 'Create rubrics with AI';
$string['savedraft'] = 'Save draft';
$string['score'] = 'Points';
$string['scorehint'] = 'Start each criterion at 0. To give it more weight, increase the scores of its levels.';
$string['sending'] = 'The assignment brief and your guidance are sent to the provider. Leave out personal details.';
$string['sessioncurrent'] = 'Save your draft to continue in another session, even with fields left blank.';
$string['setupguide'] = 'Open Moodle’s AI providers, choose your service, enter its API key and enable Generate text. Assignments use the site’s active text generation provider.';
$string['staledraft'] = 'The draft has changed or expired. Reload this page to open the available version.';
$string['steplabel'] = 'Rubric creation steps';
$string['structure'] = 'Structure';
$string['task'] = 'Assignment brief';
$string['taskhint'] = 'This is the text the provider will receive. You can edit it before generating the rubric.';
$string['templatechoice'] = 'Rubric template';
$string['title'] = 'Rubric name';
$string['totallabel'] = 'Rubric maximum';
$string['unavailable'] = 'Text generation is unavailable for this assignment. An administrator can check the provider and the course and activity AI settings.';
$string['unexpected'] = 'The operation could not be completed. Check the fields and your permissions for the activity.';
$string['weight'] = 'Grade weight';
$string['working'] = 'Generating the draft…';
