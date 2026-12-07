document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('deviceRowsContainer');
    const employeeSelect = document.getElementById('fromEmployeeSelect');
    const form = document.getElementById('ticketForm');

    if (!container || !employeeSelect || !form) {
        return;
    }

    const initializedRows = new WeakSet();
    const rowApis = new WeakMap();
    const PAGE_SIZE = 20;

    function placeholderFor(hasEmployee) {
        return hasEmployee ? '-- Chọn thiết bị --' : '-- Chọn nhân viên trước --';
    }

    function initializeRow(wrapper) {
        if (!wrapper || initializedRows.has(wrapper)) {
            return;
        }

        const select = wrapper.querySelector('[data-device-select]');
        const toggle = wrapper.querySelector('[data-device-select-toggle]');
        const menu = wrapper.querySelector('[data-device-select-menu]');
        const searchInput = wrapper.querySelector('[data-device-search-input]');
        const optionsContainer = wrapper.querySelector('[data-device-select-options]');
        const noResults = wrapper.querySelector('[data-device-no-results]');
        const remoteUrl = select ? select.dataset.remoteUrl : '';

        if (!select || !toggle || !menu || !searchInput || !optionsContainer || !noResults || !remoteUrl) {
            return;
        }
        initializedRows.add(wrapper);

        let abortController = null;
        let requestSeq = 0;
        let loading = false;
        let hasMore = true;
        let nextOffset = 0;
        let debounceTimer = null;

        function buildUrl(offset) {
            const url = new URL(remoteUrl, window.location.origin);
            url.searchParams.set('q', searchInput.value.trim());
            url.searchParams.set('limit', PAGE_SIZE);
            url.searchParams.set('offset', offset);
            url.searchParams.set('scope', select.dataset.remoteScope || 'allocated');
            if (employeeSelect.value) {
                url.searchParams.set('employee_id', employeeSelect.value);
            }
            return url;
        }

        function ensureOption(item) {
            let option = Array.from(select.options).find(function (candidate) {
                return candidate.value === String(item.id);
            });
            if (!option) {
                option = document.createElement('option');
                option.value = String(item.id);
                select.appendChild(option);
            }
            option.textContent = item.label || '';
            if (item.employee_id !== undefined && item.employee_id !== null) {
                option.dataset.employeeId = String(item.employee_id);
            }
            return option;
        }

        function selectItem(item) {
            const option = ensureOption(item);
            select.value = option.value;
            select.dispatchEvent(new Event('change', { bubbles: true }));
            toggle.textContent = option.textContent.trim();
            searchInput.value = '';
            searchInput.setCustomValidity('');
            closeMenu();
            toggle.focus();
        }

        function createOptionItem(item) {
            const itemButton = document.createElement('button');
            itemButton.type = 'button';
            itemButton.className = 'dropdown-item text-wrap';
            itemButton.setAttribute('role', 'option');
            itemButton.setAttribute('aria-selected', select.value === String(item.id) ? 'true' : 'false');
            itemButton.dataset.deviceOptionValue = String(item.id);
            itemButton.textContent = item.label || '';
            itemButton.addEventListener('click', function () {
                selectItem(item);
            });
            return itemButton;
        }

        async function loadPage(reset) {
            if (reset) {
                if (abortController) {
                    abortController.abort();
                }
                optionsContainer.replaceChildren();
                nextOffset = 0;
                hasMore = true;
                noResults.classList.add('d-none');
            } else if (loading || !hasMore) {
                return;
            }

            if (!employeeSelect.value) {
                hasMore = false;
                noResults.classList.remove('d-none');
                return;
            }

            const seq = ++requestSeq;
            loading = true;
            abortController = new AbortController();

            const loader = document.createElement('div');
            loader.className = 'd-flex justify-content-center py-2';
            loader.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';
            optionsContainer.appendChild(loader);

            try {
                const response = await fetch(buildUrl(nextOffset), {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    signal: abortController.signal
                });
                if (!response.ok) {
                    return;
                }
                const data = await response.json();
                if (seq !== requestSeq) {
                    return;
                }

                const items = Array.isArray(data.items) ? data.items : [];
                items.forEach(function (item) {
                    optionsContainer.appendChild(createOptionItem(item));
                });
                nextOffset += items.length;
                hasMore = Boolean(data.has_more) && items.length > 0;

                if (!items.length && !optionsContainer.querySelector('[data-device-option-value]')) {
                    noResults.classList.remove('d-none');
                }
            } catch (error) {
                if (error.name !== 'AbortError') {
                    console.error(error);
                }
            } finally {
                if (seq === requestSeq) {
                    loading = false;
                    loader.remove();
                }
            }
        }

        function setPlaceholder() {
            if (select.value) {
                return;
            }
            toggle.textContent = placeholderFor(Boolean(employeeSelect.value));
        }

        function closeMenu() {
            menu.classList.remove('show');
            toggle.setAttribute('aria-expanded', 'false');
        }

        function openMenu() {
            menu.classList.add('show');
            toggle.setAttribute('aria-expanded', 'true');
            searchInput.focus();
            loadPage(true);
        }

        rowApis.set(wrapper, { openMenu: openMenu, closeMenu: closeMenu });

        toggle.addEventListener('click', function () {
            if (menu.classList.contains('show')) {
                closeMenu();
            } else {
                openMenu();
            }
        });

        searchInput.addEventListener('input', function () {
            searchInput.setCustomValidity('');
            window.clearTimeout(debounceTimer);
            debounceTimer = window.setTimeout(function () {
                loadPage(true);
            }, 250);
        });

        searchInput.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                const wrapperEl = searchInput.closest('[data-revocation-device-select]');
                closeMenu();
                wrapperEl.querySelector('[data-device-select-toggle]').focus();
            }
        });

        optionsContainer.addEventListener('scroll', function () {
            if (optionsContainer.scrollTop + optionsContainer.clientHeight >= optionsContainer.scrollHeight - 24) {
                loadPage(false);
            }
        });

        const selectedOption = select.selectedOptions[0];
        toggle.textContent = selectedOption && selectedOption.value
            ? selectedOption.textContent.trim()
            : placeholderFor(Boolean(employeeSelect.value));
    }

    container.querySelectorAll('[data-revocation-device-select]').forEach(initializeRow);

    container.addEventListener('revocation-device-row-added', function (event) {
        initializeRow(event.detail.querySelector('[data-revocation-device-select]'));
    });

    employeeSelect.addEventListener('change', function () {
        container.querySelectorAll('[data-revocation-device-select]').forEach(function (wrapper) {
            const select = wrapper.querySelector('[data-device-select]');
            const toggle = wrapper.querySelector('[data-device-select-toggle]');
            if (!select || !toggle) {
                return;
            }
            select.value = '';
            toggle.textContent = placeholderFor(Boolean(employeeSelect.value));
            const api = rowApis.get(wrapper);
            if (api) {
                api.closeMenu();
            }
        });
    });

    document.addEventListener('click', function (event) {
        container.querySelectorAll('[data-revocation-device-select]').forEach(function (wrapper) {
            if (!wrapper.contains(event.target)) {
                const menu = wrapper.querySelector('[data-device-select-menu]');
                const toggle = wrapper.querySelector('[data-device-select-toggle]');
                if (menu) {
                    menu.classList.remove('show');
                }
                if (toggle) {
                    toggle.setAttribute('aria-expanded', 'false');
                }
            }
        });
    });

    form.addEventListener('submit', function (event) {
        const missingSelection = Array.from(container.querySelectorAll('[data-revocation-device-select]')).find(function (wrapper) {
            return !wrapper.querySelector('[data-device-select]').value;
        });

        if (!missingSelection) {
            return;
        }

        event.preventDefault();
        const searchInput = missingSelection.querySelector('[data-device-search-input]');
        searchInput.setCustomValidity('Vui lòng chọn thiết bị của nhân viên đã chọn.');
        const api = rowApis.get(missingSelection);
        if (api) {
            api.openMenu();
        }
        searchInput.reportValidity();
    });
});
