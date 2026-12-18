# Rubric AI

<img src="https://github.com/cdiazbu/moodle-local_rubricaia/releases/download/v1.1.1/CD-Rubric-AI-Negro-512.png" alt="Rubric AI logo in black and white" width="112">

Turn a Moodle assignment brief into a rubric you can edit, preview and use in the standard assignment grader. Start with an AI-generated draft or explore the full workflow with an editable example that needs no API key.

[Guía en español](README.es.md) · [Installable ZIP](https://github.com/cdiazbu/moodle-local_rubricaia/releases/latest) · [Report an issue](https://github.com/cdiazbu/moodle-local_rubricaia/issues)

## See Rubric AI in use

The screenshots show the same plastics investigation from the assignment brief to the printable rubric.

[Prepare the rubric](https://github.com/cdiazbu/moodle-local_rubricaia/releases/download/v1.1.1/01-Assignment-brief.png) · [Edit criteria and weights](https://github.com/cdiazbu/moodle-local_rubricaia/releases/download/v1.1.1/02-Edit-criteria-and-weights.png) · [Preview the rubric matrix](https://github.com/cdiazbu/moodle-local_rubricaia/releases/download/v1.1.1/03-Preview-rubric-matrix.png)

[See the full gallery and release notes for 1.1.1](https://github.com/cdiazbu/moodle-local_rubricaia/releases/tag/v1.1.1)

## Install

Requires Moodle 4.5 or later, Assignments and the standard Rubric grading method. Upload the release ZIP through **Site administration → Plugins → Install plugins** and complete the upgrade. For a manual installation, place the code in the Moodle web root at `local/rubricaia`.

## Try it without an API key

1. Open a new assignment with point grading as an editing teacher. Choose **Rubric AI** in the activity navigation or the **More** menu.
2. Choose the oral presentation template (three criteria) or the plastics investigation (six criteria). Open the editable example.
3. Edit descriptors and scores, move criteria, and check their percentage weights. Preview the matrix to compare levels or print it. Score each criterion from zero in strictly increasing whole numbers.
4. Save a session draft to return to it later or apply it to the assignment. Moodle opens the native grading definition and scales the rubric total to the assignment maximum. Applying requires a point-graded assignment without grades or an existing grading definition.

## Editing the structure

Use **Change rubric structure** to add a criterion or change the number of levels across all criteria. Each criterion has a remove button. Structural changes keep the current edits in the session and offer one step of restoration. Save the draft before leaving. The printable matrix includes the assignment, rubric total and grade scale.

## Generate with AI

A site administrator configures the institution’s provider in Moodle's AI subsystem and enables **Generate text**. A hosted provider requires outbound HTTPS and may charge according to the institution's plan. The plugin is free and contains no credentials. Each site manages its own keys and quotas. The teacher selects 2–8 criteria, 2–5 levels and an output language, adds instructions and requests a draft. Moodle manages acceptance of its AI policy.

## Permissions and data

Teachers need `local/rubricaia:create` and `moodle/grade:managegradingforms` at activity level. Generation sends the visible brief, teacher instructions, language and requested structure through Moodle's AI subsystem. Moodle and the provider may log prompts and responses. The plugin does not retrieve student submissions, grades or rosters for the prompt. Session drafts are retained for up to 24 hours since last access, up to eight assignments per session. Published rubrics are stored by Moodle's grading subsystem.

## License

GNU GPL v3 or later. See [COPYING.txt](COPYING.txt).
