const filters = document.querySelector('#compare .comparison-filters');

if (filters) {
    const rows = document.querySelectorAll('#compare tr[data-category]');
    const buttons = filters.querySelectorAll('button');
    const status = document.querySelector('[data-compare-status]');

    filters.addEventListener('click', (event) => {
        const selected = event.target.closest('button');
        if (!selected) return;

        const category = selected.dataset.filter;
        let count = 0;
        for (const row of rows) {
            row.hidden = category !== '' && row.dataset.category !== category;
            if (!row.hidden) count++;
        }
        for (const button of buttons) {
            button.setAttribute('aria-pressed', String(button === selected));
        }
        status.textContent = count + (count === 1 ? ' model shown' : ' models shown');
    });
    filters.hidden = false;
}
