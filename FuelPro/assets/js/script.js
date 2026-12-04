document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.getElementById('sidebar');
    const menuButton = document.getElementById('menuButton');
    const backdrop = document.getElementById('sidebarBackdrop');

    const setSidebar = (open) => {
        sidebar?.classList.toggle('open', open);
        backdrop?.classList.toggle('open', open);
        document.body.classList.toggle('sidebar-open', open);
        menuButton?.setAttribute('aria-expanded', String(open));
        menuButton?.setAttribute('aria-label', open ? 'Close navigation' : 'Open navigation');
    };

    const closeSidebar = () => setSidebar(false);

    menuButton?.addEventListener('click', () => {
        setSidebar(!sidebar?.classList.contains('open'));
    });

    backdrop?.addEventListener('click', closeSidebar);

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && sidebar?.classList.contains('open')) {
            closeSidebar();
            menuButton?.focus();
        }
    });

    window.matchMedia('(min-width: 992px)').addEventListener('change', (event) => {
        if (event.matches) {
            closeSidebar();
        }
    });

    document.querySelectorAll('.sidebar-nav a').forEach((link) => {
        link.addEventListener('click', closeSidebar);
    });

    document.querySelectorAll('.alert-success').forEach((alert) => {
        window.setTimeout(() => {
            alert.classList.remove('show');
            window.setTimeout(() => alert.remove(), 180);
        }, 4500);
    });

    // Delete confirmation: Bootstrap modal (falls back to window.confirm if Bootstrap is missing)
    const confirmModalElement = document.getElementById('confirmModal');
    const confirmModal = confirmModalElement && window.bootstrap ? new bootstrap.Modal(confirmModalElement) : null;
    let pendingForm = null;

    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            event.preventDefault();
            const message = form.dataset.confirm || 'Are you sure you want to continue?';

            if (!confirmModal) {
                if (window.confirm(message)) {
                    form.submit();
                }
                return;
            }

            pendingForm = form;
            document.getElementById('confirmModalMessage').textContent = message;
            confirmModal.show();
        });
    });

    document.getElementById('confirmModalYes')?.addEventListener('click', () => {
        if (pendingForm) {
            const form = pendingForm;
            pendingForm = null;
            confirmModal.hide();
            form.submit();
        }
    });

    // DataTables: sorting, paging and instant client-side search on every list page.
    // (The Search/Filter form above the table also works on the server with SQL ILIKE.)
    if (window.jQuery && jQuery.fn.DataTable) {
        jQuery('table.js-datatable').each(function () {
            const table = jQuery(this);
            const api = table.DataTable({
                dom: 'rt<"table-footer"<"dt-info"i><"dt-paging"p>>',
                pageLength: 10,
                order: [],
                autoWidth: false,
                columnDefs: [{ orderable: false, targets: 'no-sort' }],
                language: {
                    emptyTable: this.dataset.empty || 'No records found.',
                    zeroRecords: 'No matching records found.',
                    info: 'Showing _START_ to _END_ of _TOTAL_ records',
                    infoEmpty: '0 records',
                    infoFiltered: '(filtered from _MAX_)',
                    paginate: { previous: '&lsaquo;', next: '&rsaquo;' }
                }
            });

            const input = document.querySelector('[data-search="' + this.id + '"]');
            input?.addEventListener('input', () => api.search(input.value).draw());
        });
    }

    document.querySelectorAll('form.needs-validation').forEach((form) => {
        form.addEventListener('submit', (event) => {
            form.classList.add('was-validated');

            if (!form.checkValidity()) {
                event.preventDefault();
                form.reportValidity();
                return;
            }

            const button = form.querySelector('button[type="submit"]');

            if (button && !button.disabled) {
                button.disabled = true;
                button.dataset.originalText = button.innerHTML;
                button.setAttribute('aria-busy', 'true');
                button.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span>Processing...';
            }
        });

        form.querySelectorAll('input, select, textarea').forEach((field) => {
            field.addEventListener('input', () => field.classList.remove('is-invalid'));
        });
    });

    const passwordInput = document.getElementById('password');
    const passwordToggle = document.getElementById('passwordToggle');

    passwordToggle?.addEventListener('click', () => {
        const showPassword = passwordInput?.type === 'password';
        if (!passwordInput) {
            return;
        }

        passwordInput.type = showPassword ? 'text' : 'password';
        passwordToggle.setAttribute('aria-pressed', String(showPassword));
        passwordToggle.setAttribute('aria-label', showPassword ? 'Hide password' : 'Show password');
        passwordToggle.innerHTML = `<i class="bi ${showPassword ? 'bi-eye-slash' : 'bi-eye'}"></i>`;
    });

    const dispensingForm = document.getElementById('dispensingForm');

    if (dispensingForm) {
        const fuelSelect = document.getElementById('fuel_type_id');
        const litersInput = document.getElementById('liters');
        const pricePreview = document.getElementById('previewPrice');
        const totalPreview = document.getElementById('previewTotal');
        const stockHint = document.getElementById('stockHint');
        const currency = new Intl.NumberFormat('en-PH', {
            style: 'currency',
            currency: 'PHP'
        });

        const updatePreview = () => {
            const option = fuelSelect.options[fuelSelect.selectedIndex];
            const price = Number(option?.dataset.price || 0);
            const stock = Number(option?.dataset.stock || 0);
            const liters = Number(litersInput.value || 0);

            pricePreview.textContent = currency.format(price);
            totalPreview.textContent = currency.format(price * liters);
            litersInput.max = stock > 0 ? String(stock) : '';

            if (stock > 0) {
                stockHint.textContent = `${stock.toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 })} L available`;
                litersInput.setCustomValidity(liters > stock ? `Only ${stock.toFixed(2)} L is available.` : '');
            } else {
                stockHint.textContent = 'Select a fuel type to see available stock.';
                litersInput.setCustomValidity('');
            }
        };

        fuelSelect.addEventListener('change', updatePreview);
        litersInput.addEventListener('input', updatePreview);
        updatePreview();
    }
});


// Searchable select: type to filter a long list instead of scrolling it (vehicles by plate / owner / model, suppliers by name).
// Any <select data-searchable="placeholder"> is upgraded; the select stays the real form field.
// Optional: data-plate on an <option> ranks plate matches first; data-search-empty sets the "no match" message.
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('select[data-searchable]').forEach((select) => {
        const items = [...select.options].filter((option) => option.value !== '').map((option) => ({
            value: option.value,
            label: option.textContent.trim().replace(/\s+/g, ' '),
            plate: (option.dataset.plate || '').toLowerCase()
        }));
        const normalize = (text) => text.toLowerCase().replace(/[\s-]+/g, '');

        const wrap = document.createElement('div');
        wrap.className = 'search-select';
        select.parentNode.insertBefore(wrap, select);
        wrap.appendChild(select);
        select.classList.add('search-select-native');
        select.tabIndex = -1;

        const input = document.createElement('input');
        input.type = 'text';
        input.className = 'form-control search-select-input' + (select.classList.contains('is-invalid') ? ' is-invalid' : '');
        input.placeholder = select.dataset.searchable;
        input.autocomplete = 'off';
        input.setAttribute('role', 'combobox');
        input.setAttribute('aria-expanded', 'false');
        input.setAttribute('aria-controls', select.id + 'List');
        input.setAttribute('aria-label', select.dataset.searchable);
        wrap.insertBefore(input, select);

        const list = document.createElement('ul');
        list.className = 'search-select-list';
        list.id = select.id + 'List';
        list.setAttribute('role', 'listbox');
        list.hidden = true;
        wrap.appendChild(list);

        let matches = [];
        let active = -1;

        const chosen = () => items.find((item) => item.value === select.value);

        const close = () => {
            list.hidden = true;
            input.setAttribute('aria-expanded', 'false');
            active = -1;
        };

        const setActive = (index) => {
            active = index;
            [...list.children].forEach((node, i) => node.classList.toggle('active', i === index));
            list.children[index]?.scrollIntoView({ block: 'nearest' });
        };

        const pick = (item) => {
            select.value = item.value;
            input.value = item.label;
            input.classList.remove('is-invalid');
            select.classList.remove('is-invalid');
            close();
        };

        const render = () => {
            const query = normalize(input.value);
            matches = items
                .filter((item) => query === '' || normalize(item.label).includes(query))
                .sort((a, b) => Number(!normalize(a.plate || a.label).startsWith(query)) - Number(!normalize(b.plate || b.label).startsWith(query)))
                .slice(0, 50);

            list.innerHTML = '';

            if (matches.length === 0) {
                const empty = document.createElement('li');
                empty.className = 'search-select-empty';
                empty.textContent = select.dataset.searchEmpty || 'No match found.';
                list.appendChild(empty);
            }

            matches.forEach((item) => {
                const li = document.createElement('li');
                li.setAttribute('role', 'option');
                li.textContent = item.label;
                li.addEventListener('mousedown', (event) => {
                    event.preventDefault();
                    pick(item);
                });
                list.appendChild(li);
            });

            list.hidden = false;
            input.setAttribute('aria-expanded', 'true');
            setActive(matches.length ? 0 : -1);
        };

        input.addEventListener('focus', () => {
            input.select();
            render();
        });

        input.addEventListener('input', () => {
            select.value = ''; // typing again clears the previous choice until one is picked
            render();
        });

        input.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
                event.preventDefault();
                if (list.hidden) {
                    render();
                } else if (matches.length) {
                    setActive((active + (event.key === 'ArrowDown' ? 1 : -1) + matches.length) % matches.length);
                }
            } else if (event.key === 'Enter' && !list.hidden) {
                event.preventDefault();
                if (matches[active]) {
                    pick(matches[active]);
                }
            } else if (event.key === 'Escape') {
                close();
            }
        });

        input.addEventListener('blur', () => {
            close();
            const current = chosen();
            input.value = current ? current.label : '';
        });

        // Show the validation message on the visible box when nothing is chosen.
        select.addEventListener('invalid', () => input.focus());

        const initial = chosen();
        if (initial) {
            input.value = initial.label;
        }
    });
});
