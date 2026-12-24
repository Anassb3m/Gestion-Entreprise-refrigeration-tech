import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.querySelector('#app-sidebar');
    const menuToggle = document.querySelector('#app-menu-toggle');
    const backdrop = document.querySelector('#app-sidebar-backdrop');

    if (!sidebar || !menuToggle || !backdrop) {
        return;
    }

    const closeSidebar = () => {
        sidebar.classList.remove('is-open');
        backdrop.classList.remove('is-visible');
        menuToggle.setAttribute('aria-expanded', 'false');
    };

    menuToggle.addEventListener('click', () => {
        const isOpen = sidebar.classList.toggle('is-open');
        backdrop.classList.toggle('is-visible', isOpen);
        menuToggle.setAttribute('aria-expanded', String(isOpen));
    });

    backdrop.addEventListener('click', closeSidebar);
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeSidebar();
        }
    });
});

const list = document.querySelector('#products-list');
if (list) {
    let sequence = list.children.length;
    const refresh = () => {
        let cents = 0n;
        const rounded = amount => BigInt(Math.round((amount || 0) * 100));
        const formatted = value => (value / 100n) + '.' + String(value % 100n).padStart(2, '0');
        for (const row of list.children) {
            const field = key => row.querySelector('[name$="[' + key + ']"]').valueAsNumber || 0;
            if (Number.isSafeInteger(field('quantite')) && Number.isFinite(field('prix_unitaire'))) {
                cents += BigInt(field('quantite')) * rounded(field('prix_unitaire'));
            }
            row.querySelector('.remove-row').disabled = list.children.length === 1;
        }
        const net = cents - (cents * rounded(document.querySelector('#discount').valueAsNumber) + 5000n) / 10000n;
        const tax = (net * rounded(document.querySelector('#vat').valueAsNumber) + 5000n) / 10000n;
        document.querySelector('#price-summary').textContent = 'Net HT ' + formatted(net) + ' DH · TVA ' + formatted(tax) + ' DH';
        document.querySelector('#total').value = formatted(net + tax);
    };
    document.querySelector('#add-row').addEventListener('click', () => {
        const row = list.firstElementChild.cloneNode(true);
        for (const input of row.querySelectorAll('input')) {
            input.name = input.name.replace(/^products\[\d+\]/, 'products[' + sequence + ']');
            input.value = input.name.endsWith('[quantite]') ? '1' : '';
        }
        row.querySelector('details').open = false;
        sequence++;
        list.append(row);
        refresh();
        row.querySelector('input').focus();
    });
    list.closest('form').addEventListener('input', refresh);
    list.addEventListener('click', event => {
        if (event.target.closest('.remove-row') && list.children.length > 1) {
            event.target.closest('.product-line').remove();
            refresh();
        }
    });
    refresh();
}

// Keep column names beside values when a table reflows into phone cards.
for (const table of document.querySelectorAll('.app-content table.table')) {
    const headings = table.tHead?.rows[0]?.cells;
    if (!headings || !table.tBodies.length) continue;
    table.classList.add('adaptive-list');
    const body = table.tBodies[0];
    if (!body.rows.length) {
        const cell = body.insertRow().insertCell();
        cell.colSpan = headings.length;
        cell.className = 'text-center text-muted py-4';
        cell.textContent = 'Aucun élément à afficher.';
    }
    for (const row of body.rows) {
        for (const cell of row.cells) {
            if (cell.colSpan === 1) cell.dataset.label = headings[cell.cellIndex]?.textContent.trim() || '';
        }
    }
}
