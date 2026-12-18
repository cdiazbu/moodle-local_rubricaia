# Rubric AI

Build a native Moodle assignment rubric from the task brief. Teachers review the criteria, performance descriptors and scores before applying the rubric. The existing Moodle grader records the grades.

[Guía en español](README.es.md) · [Installable ZIP](https://github.com/cdiazbu/moodle-local_rubricaia/releases/latest) · [Report an issue](https://github.com/cdiazbu/moodle-local_rubricaia/issues)

## Install

Tested on Moodle 4.5 and 5.3. Requires Moodle 4.5 or later, Assignments and the standard Rubric grading method. Upload the release ZIP through **Site administration → Plugins → Install plugins** and complete the upgrade. For a manual installation, place the code in the Moodle web root at `local/rubricaia`.

## Try it without an API key

1. Open a new assignment with point grading as an editing teacher. Choose **Rubric AI** in the activity navigation or the **More** menu.
2. Choose the oral presentation template (three criteria) or the plastics investigation (six criteria). Open the editable example.
3. Use **Edit matrix** to edit descriptors and scores side by side, move criteria and check their percentage weights. On narrow screens the levels stack below each criterion. Select **Preview rubric** for a read-only view, or **Print rubric** to print it. Score each criterion from zero in strictly increasing whole numbers.
4. Select **Save draft** at any point, even with empty titles, descriptors or scores. Reopen Rubric AI on the same assignment with the same account in a later session to continue. Complete the rubric before applying it. Moodle opens the native grading definition and scales the rubric total to the assignment maximum. Applying requires a point-graded assignment without grades or an existing grading definition.

## Editing the structure

Use **Change rubric structure** to add a criterion or change the number of levels across all criteria. Each criterion has a remove button. Structural changes keep the current edits in the session and offer one step of restoration. Save the draft before leaving. The printable matrix includes the assignment, rubric total and grade scale.

## Generate with AI

A site administrator configures the institution’s provider in Moodle's AI subsystem and enables **Generate text**. A hosted provider requires outbound HTTPS and may charge according to the institution's plan. The plugin is free and contains no credentials. Each site manages its own keys and quotas. The teacher selects 2–8 criteria, 2–5 levels and an output language, adds instructions and requests a draft. Moodle manages acceptance of its AI policy.

## Permissions and data

Teachers need `local/rubricaia:create` and `moodle/grade:managegradingforms` at activity level. Generation sends the visible brief, teacher instructions, language and requested structure through Moodle's AI subsystem. Moodle and the provider may log prompts and responses. The plugin does not retrieve student submissions, grades or rosters for the prompt. Explicitly saved drafts are private to each teacher and assignment. They contain the rubric and a template flag. Applying or discarding your draft removes your saved copy. Moodle also removes saved drafts when the assignment or account is deleted. Temporary working copies and undo history stay in the session. Published rubrics are stored by Moodle's grading subsystem.

## License

GNU GPL v3 or later. See [COPYING.txt](COPYING.txt).
