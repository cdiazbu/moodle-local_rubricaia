// Progressive enhancement. Generating, reviewing and publishing also work without JavaScript.
(function() {
    'use strict';

    function setupReview(review) {
        const list = review.querySelector('[data-rai-rows]');
        const editor = review.querySelector('[data-rai-editor]');
        const preview = review.querySelector('[data-rai-preview]');
        const matrix = preview.querySelector('table');
        const editMode = review.querySelector('[data-rai-edit-mode]');
        const previewMode = review.querySelector('[data-rai-preview-mode]');
        const print = review.querySelector('[data-rai-print]');
        const status = review.querySelector('[data-rai-state]');
        let dirty = review.hasAttribute('data-rai-unsaved');
        function beforeLeave(event) {
            event.preventDefault();
            event.returnValue = '';
        }
        function updateStatus(pending) {
            dirty = pending;
            const message = pending ? status.dataset.pending : status.dataset.saved;
            if (status.textContent !== message) {
                status.textContent = message;
            }
            if (pending) {
                window.addEventListener('beforeunload', beforeLeave);
            } else {
                window.removeEventListener('beforeunload', beforeLeave);
            }
        }
        updateStatus(dirty);
        status.hidden = false;
        review.addEventListener('submit', event => {
            if (dirty && event.submitter?.dataset.raiRestore && !window.confirm(event.submitter.dataset.raiRestore)) {
                event.preventDefault();
                return;
            }
            window.removeEventListener('beforeunload', beforeLeave);
        });
        window.addEventListener('pageshow', () => updateStatus(dirty));
        const percent = new Intl.NumberFormat(document.documentElement.lang || undefined,
            {style: 'percent', maximumFractionDigits: 1});

        function renderMatrix(rows) {
            const body = matrix.tBodies[0];
            body.replaceChildren();
            matrix.querySelector('[data-rai-caption]').textContent = review.elements.title.value;
            rows.forEach(row => {
                const line = body.insertRow();
                const heading = document.createElement('th');
                heading.scope = 'row';
                heading.textContent = row.querySelector('.rai-criterion-name').value;
                const weight = document.createElement('small');
                weight.textContent = row.querySelector('.rai-weight').textContent.trim();
                heading.append(weight);
                line.append(heading);
                row.querySelectorAll('.rai-level').forEach(level => {
                    const cell = line.insertCell();
                    const score = document.createElement('strong');
                    score.textContent = list.dataset.points + ' · ' + level.querySelector('input').value;
                    cell.append(score, document.createTextNode(level.querySelector('textarea').value));
                });
            });
        }

        function showPreview(active) {
            if (active) {
                renderMatrix(Array.from(list.rows));
            }
            editMode.setAttribute('aria-pressed', String(!active));
            previewMode.setAttribute('aria-pressed', String(active));
            editor.hidden = active;
            preview.hidden = !active;
        }

        function refresh() {
            const rows = Array.from(list.rows);
            const maxima = rows.map(row => {
                const scores = Array.from(row.querySelectorAll('[data-rai-score]'));
                scores.forEach((input, i) => {
                    const value = input.valueAsNumber;
                    const invalid = !/^(0|[1-9][0-9]{0,2})$/.test(input.value)
                        || (i === 0 ? value !== 0 : value <= scores[i - 1].valueAsNumber);
                    input.setCustomValidity(input.value && invalid ? list.dataset.invalidscores : '');
                    const error = input.closest('.rai-level').querySelector('.rai-field-error');
                    const show = input.validity.customError || input.validity.badInput;
                    error.textContent = show ? list.dataset.invalidscores : '';
                    error.hidden = !show;
                    input.setAttribute('aria-invalid', String(show));
                    if (show) {
                        input.setAttribute('aria-describedby', error.id);
                    } else {
                        input.removeAttribute('aria-describedby');
                    }
                });
                return scores.every(input => input.validity.valid) ? scores[scores.length - 1].valueAsNumber : NaN;
            });
            const total = maxima.reduce((sum, value) => sum + value, 0);
            review.querySelector('[data-rai-total]').textContent = Number.isFinite(total) ? String(total) : '—';
            review.querySelector('[data-rai-printtotal]').textContent = review.querySelector('[data-rai-total]').textContent;
            rows.forEach((row, index) => {
                row.querySelectorAll('[data-rai-index]').forEach(number => { number.textContent = index + 1; });
                row.querySelector('[data-rai-weight]').textContent = total > 0 ? percent.format(maxima[index] / total) : '—';
                row.querySelector('[data-rai-move="up"]').disabled = index === 0;
                row.querySelector('[data-rai-move="down"]').disabled = index === rows.length - 1;
                row.querySelector('.rai-weight').hidden = false;
                row.querySelector('.rai-moves').hidden = false;
                row.querySelectorAll('.rai-move, .rai-remove').forEach(button => {
                    button.setAttribute('aria-label', button.textContent.trim() + ' · ' + row.querySelector('.rai-criterion-name').value);
                });
            });
            if (!preview.hidden) {
                renderMatrix(rows);
            }
        }

        list.addEventListener('click', event => {
            const button = event.target.closest('[data-rai-move]');
            if (!button) {
                return;
            }
            const row = button.closest('[data-rai-row]');
            const up = button.dataset.raiMove === 'up';
            if (up) {
                list.insertBefore(row, row.previousElementSibling);
            } else {
                list.insertBefore(row.nextElementSibling, row);
            }
            refresh();
            updateStatus(true);
            (button.disabled ? row.querySelector('[data-rai-move]:enabled') : button).focus();
            review.querySelector('[data-rai-position]').textContent =
                row.querySelector('label').textContent.trim() + ' · ' + row.querySelector('.rai-criterion-name').value;
        });
        review.addEventListener('input', () => {
            refresh();
            updateStatus(true);
        });
        const restart = review.parentElement.querySelector('[data-confirm]');
        restart.addEventListener('submit', event => {
            if (!window.confirm(restart.dataset.confirm)) {
                event.preventDefault();
            } else {
                window.removeEventListener('beforeunload', beforeLeave);
            }
        });
        review.addEventListener('invalid', event => {
            if (editor.hidden && editor.contains(event.target)) {
                showPreview(false);
            }
        }, true);
        editMode.addEventListener('click', () => showPreview(false));
        previewMode.addEventListener('click', () => showPreview(true));
        print.addEventListener('click', () => {
            showPreview(true);
            window.print();
        });
        refresh();
        review.querySelector('[data-rai-modes]').hidden = false;
        print.hidden = false;
    }

    function init() {
        const app = document.querySelector('.local-rubricaia');
        if (!app) {
            return;
        }
        const generate = app.querySelector('[data-rai-generate]');
        if (generate) {
            generate.addEventListener('submit', function() {
                const button = generate.querySelector('button[type="submit"]');
                if (button) {
                    button.disabled = true;
                    button.textContent = button.dataset.working;
                    generate.setAttribute('aria-busy', 'true');
                }
            });
        }
        const review = app.querySelector('[data-rai-review]');
        if (review) {
            setupReview(review);
        }
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
}());
