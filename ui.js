// Progressive enhancement. Generating, reviewing and publishing also work without JavaScript.
(function() {
    'use strict';

    function setupReview(review) {
        const list = review.querySelector('[data-rai-rows]');
        const preview = review.querySelector('[data-rai-preview]');
        const matrix = preview.querySelector('table');
        const percent = new Intl.NumberFormat(document.documentElement.lang || undefined,
            {style: 'percent', maximumFractionDigits: 1});

        function renderMatrix(rows) {
            const body = matrix.tBodies[0];
            body.replaceChildren();
            matrix.caption.textContent = review.elements.title.value;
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

        function refresh() {
            const rows = Array.from(list.children);
            const maxima = rows.map(row => {
                const scores = Array.from(row.querySelectorAll('[data-rai-score]'));
                scores.forEach((input, i) => {
                    const value = input.valueAsNumber;
                    const invalid = i === 0 ? value !== 0 : value <= scores[i - 1].valueAsNumber;
                    input.setCustomValidity(input.value && invalid ? list.dataset.invalidscores : '');
                });
                return scores.every(input => input.validity.valid) ? scores[scores.length - 1].valueAsNumber : NaN;
            });
            const total = maxima.reduce((sum, value) => sum + value, 0);
            review.querySelector('[data-rai-total]').textContent = Number.isFinite(total) ? String(total) : '—';
            rows.forEach((row, index) => {
                row.querySelectorAll('[data-rai-index]').forEach(number => { number.textContent = index + 1; });
                row.querySelector('[data-rai-weight]').textContent = total > 0 ? percent.format(maxima[index] / total) : '—';
                row.querySelector('[data-rai-move="up"]').disabled = index === 0;
                row.querySelector('[data-rai-move="down"]').disabled = index === rows.length - 1;
                row.querySelector('.rai-row-tools').hidden = false;
            });
            if (preview.open) {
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
            (button.disabled ? row.querySelector('[data-rai-move]:enabled') : button).focus();
            review.querySelector('[data-rai-position]').textContent =
                row.querySelector('legend').textContent.trim() + ' · ' + row.querySelector('.rai-criterion-name').value;
        });
        review.addEventListener('input', refresh);
        preview.addEventListener('toggle', () => {
            if (preview.open) {
                renderMatrix(Array.from(list.children));
            }
        });
        preview.querySelector('[data-rai-print]').addEventListener('click', () => window.print());
        refresh();
        preview.hidden = false;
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
        const restart = app.querySelector('[data-confirm]');
        if (restart) {
            restart.addEventListener('submit', function(event) {
                if (!window.confirm(restart.dataset.confirm)) {
                    event.preventDefault();
                }
            });
        }
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
}());
