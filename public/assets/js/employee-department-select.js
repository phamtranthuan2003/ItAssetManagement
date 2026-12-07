/**
 * Searchable employee dropdowns linked to department selects.
 * Options are loaded in pages from the backend (search + scroll to load more).
 */
document.addEventListener('DOMContentLoaded', function () {
    const widgets = [];
    const PAGE_SIZE = 20;

    document.querySelectorAll('[data-employee-search-select]').forEach(function (wrapper) {
        const employeeSelect = wrapper.querySelector('[data-employee-select]');
        const departmentSelect = wrapper.dataset.departmentSelectId
            ? document.getElementById(wrapper.dataset.departmentSelectId)
            : null;
        const toggle = wrapper.querySelector('[data-employee-select-toggle]');
        const menu = wrapper.querySelector('[data-employee-select-menu]');
        const searchInput = wrapper.querySelector('[data-employee-search-input]');
        const optionsContainer = wrapper.querySelector('[data-employee-select-options]');
        const noResults = wrapper.querySelector('[data-employee-no-results]');
        const remoteUrl = wrapper.dataset.remoteUrl;

        if (!employeeSelect || !toggle || !menu || !searchInput || !optionsContainer || !noResults || !remoteUrl) {
            return;
        }

        const widget = { employeeSelect, menu, searchInput, toggle, openMenu: null };
        widgets.push(widget);

        let syncingDepartment = false;
        let abortController = null;
        let requestSeq = 0;
        let loading = false;
        let hasMore = true;
        let nextOffset = 0;
        let debounceTimer = null;

        function labelFor(item) {
            if (wrapper.dataset.remoteLabel === 'compact') {
                return item.label_compact || item.label_full || '';
            }
            return item.label_full || item.label_compact || '';
        }

        function buildUrl(offset) {
            const url = new URL(remoteUrl, window.location.origin);
            url.searchParams.set('q', searchInput.value.trim());
            url.searchParams.set('limit', PAGE_SIZE);
            url.searchParams.set('offset', offset);
            if (departmentSelect && departmentSelect.value) {
                url.searchParams.set('department_id', departmentSelect.value);
            }
            if (wrapper.dataset.remoteStatus) {
                url.searchParams.set('status', wrapper.dataset.remoteStatus);
            }
            return url;
        }

        function ensureOption(item) {
            let option = Array.from(employeeSelect.options).find(function (candidate) {
                return candidate.value === String(item.id);
            });
            if (!option) {
                option = document.createElement('option');
                option.value = String(item.id);
                employeeSelect.appendChild(option);
            }
            option.textContent = labelFor(item);
            option.dataset.departmentId = String(item.department_id);
            return option;
        }

        function selectItem(item) {
            const option = ensureOption(item);
            employeeSelect.value = option.value;
            employeeSelect.dispatchEvent(new Event('change', { bubbles: true }));
            toggle.textContent = option.textContent.trim();
            searchInput.value = '';
            searchInput.setCustomValidity('');
            syncDepartmentFromEmployee(item);
            closeMenu();
            toggle.focus();
        }

        function createOptionItem(item) {
            const itemButton = document.createElement('button');
            itemButton.type = 'button';
            itemButton.className = 'dropdown-item text-wrap';
            itemButton.setAttribute('role', 'option');
            itemButton.setAttribute('aria-selected', employeeSelect.value === String(item.id) ? 'true' : 'false');
            itemButton.dataset.employeeOptionValue = String(item.id);
            itemButton.textContent = labelFor(item);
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

                if (!items.length && !optionsContainer.querySelector('[data-employee-option-value]')) {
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

        function syncDepartmentFromEmployee(item) {
            if (!departmentSelect || item.department_id == null) {
                return;
            }
            const departmentOption = Array.from(departmentSelect.options).find(function (candidate) {
                return candidate.value === String(item.department_id);
            });
            if (!departmentOption) {
                return;
            }
            syncingDepartment = true;
            departmentSelect.value = String(item.department_id);
            departmentSelect.dispatchEvent(new Event('change', { bubbles: true }));
            syncingDepartment = false;
        }

        function openMenu() {
            menu.classList.add('show');
            toggle.setAttribute('aria-expanded', 'true');
            searchInput.focus();
            loadPage(true);
        }

        function closeMenu() {
            menu.classList.remove('show');
            toggle.setAttribute('aria-expanded', 'false');
        }
        widget.openMenu = openMenu;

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
                closeMenu();
                toggle.focus();
            }
        });

        optionsContainer.addEventListener('scroll', function () {
            if (optionsContainer.scrollTop + optionsContainer.clientHeight >= optionsContainer.scrollHeight - 24) {
                loadPage(false);
            }
        });

        if (departmentSelect) {
            departmentSelect.addEventListener('change', function () {
                if (syncingDepartment) {
                    return;
                }
                employeeSelect.value = '';
                employeeSelect.dispatchEvent(new Event('change', { bubbles: true }));
                toggle.textContent = employeeSelect.options[0].textContent.trim();
                searchInput.value = '';
                searchInput.setCustomValidity('');
                if (menu.classList.contains('show')) {
                    loadPage(true);
                }
            });
        }

        document.addEventListener('click', function (event) {
            if (!wrapper.contains(event.target)) {
                closeMenu();
            }
        });

        const selectedOption = employeeSelect.selectedOptions[0];
        toggle.textContent = selectedOption && selectedOption.value
            ? selectedOption.textContent.trim()
            : employeeSelect.options[0].textContent.trim();
    });

    document.querySelectorAll('form').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            const requiredWidget = widgets.find(function (widget) {
                return form.contains(widget.employeeSelect) &&
                    widget.employeeSelect.dataset.required === '1' &&
                    !widget.employeeSelect.value;
            });

            if (!requiredWidget) {
                return;
            }

            event.preventDefault();
            requiredWidget.searchInput.setCustomValidity('Vui lòng chọn nhân viên.');
            requiredWidget.openMenu();
            requiredWidget.searchInput.reportValidity();
        });
    });
});
