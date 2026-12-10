/**
 * File: public/assets/js/main.js
 * JavaScript hỗ trợ giao diện và logic client-side
 */

document.addEventListener('DOMContentLoaded', function () {
    // 1. Tự động đóng alert sau 6 giây
    const alerts = document.querySelectorAll('.alert-dismissible');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            bsAlert.close();
        }, 6000);
    });

    // 1b. Sidebar dạng off-canvas trên màn hình nhỏ
    const navToggle = document.getElementById('navToggle');
    const navScrim = document.getElementById('navScrim');
    const navClose = document.getElementById('navClose');

    function closeNav() {
        document.body.classList.remove('nav-open');
        if (navToggle) {
            navToggle.setAttribute('aria-expanded', 'false');
        }
    }

    if (navToggle) {
        navToggle.addEventListener('click', function () {
            const open = document.body.classList.toggle('nav-open');
            navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    }
    if (navScrim) {
        navScrim.addEventListener('click', closeNav);
    }
    if (navClose) {
        navClose.addEventListener('click', closeNav);
    }
    document.querySelectorAll('#appSidebar a').forEach(function (link) {
        link.addEventListener('click', function () {
            if (window.innerWidth < 992) {
                closeNav();
            }
        });
    });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeNav();
        }
    });

    // 1c. Chuyển đổi chế độ xem danh sách thiết bị: bảng / thẻ
    const viewButtons = document.querySelectorAll('[data-device-view]');
    const viewPanels = document.querySelectorAll('[data-view-panel]');
    if (viewButtons.length && viewPanels.length) {
        const storageKey = 'assetdesk_devices_view';

        function setDeviceView(view) {
            viewPanels.forEach(function (panel) {
                panel.classList.toggle('d-none', panel.dataset.viewPanel !== view);
            });
            viewButtons.forEach(function (button) {
                const active = button.dataset.deviceView === view;
                button.classList.toggle('active', active);
                button.setAttribute('aria-pressed', active ? 'true' : 'false');
            });
        }

        let savedView = null;
        try {
            savedView = window.localStorage.getItem(storageKey);
        } catch (error) {
            savedView = null;
        }
        setDeviceView(savedView === 'table' ? 'table' : 'cards');

        viewButtons.forEach(function (button) {
            button.addEventListener('click', function () {
                const view = button.dataset.deviceView;
                setDeviceView(view);
                try {
                    window.localStorage.setItem(storageKey, view);
                } catch (error) {
                    /* bỏ qua khi trình duyệt chặn localStorage */
                }
            });
        });
    }

    // 1d. Bộ lọc thiết bị cập nhật bằng fetch, không tải lại trang
    const quickIdInput = document.querySelector('[data-device-id-search]');
    if (quickIdInput) {
        const filterForm = quickIdInput.closest('form');
        const tablePanel = document.querySelector('[data-view-panel="table"]');
        const cardsPanel = document.querySelector('[data-view-panel="cards"]');
        const totalLabel = document.querySelector('[data-device-total]');
        const statsRow = document.querySelector('[data-device-stats]');

        let filterTimer = null;
        let filterAbort = null;

        function buildFilterUrl() {
            const params = new URLSearchParams();
            new FormData(filterForm).forEach(function (value, key) {
                if (key === 'page' || value === '') {
                    return;
                }
                params.append(key, value);
            });
            const query = params.toString();
            if (!query) {
                return filterForm.action;
            }
            return filterForm.action + (filterForm.action.indexOf('?') === -1 ? '?' : '&') + query;
        }

        async function runLiveFilter() {
            if (filterAbort) {
                filterAbort.abort();
            }
            filterAbort = new AbortController();

            try {
                const response = await fetch(buildFilterUrl(), {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    signal: filterAbort.signal
                });
                if (!response.ok) {
                    return;
                }
                const doc = new DOMParser().parseFromString(await response.text(), 'text/html');
                const newTable = doc.querySelector('[data-view-panel="table"]');
                const newCards = doc.querySelector('[data-view-panel="cards"]');
                const newTotal = doc.querySelector('[data-device-total]');
                const newStats = doc.querySelector('[data-device-stats]');

                if (newTable && tablePanel) {
                    tablePanel.innerHTML = newTable.innerHTML;
                }
                if (newCards && cardsPanel) {
                    cardsPanel.innerHTML = newCards.innerHTML;
                }
                if (newTotal && totalLabel) {
                    totalLabel.textContent = newTotal.textContent;
                }
                if (newStats && statsRow) {
                    statsRow.innerHTML = newStats.innerHTML;
                }
                window.history.replaceState(null, '', buildFilterUrl());
            } catch (error) {
                if (error.name !== 'AbortError') {
                    console.error(error);
                }
            }
        }

        function scheduleLiveFilter(delay) {
            window.clearTimeout(filterTimer);
            filterTimer = window.setTimeout(runLiveFilter, delay);
        }

        quickIdInput.addEventListener('input', function () {
            const digits = quickIdInput.value.replace(/\D+/g, '');
            if (digits !== quickIdInput.value) {
                quickIdInput.value = digits;
            }
            scheduleLiveFilter(350);
        });

        quickIdInput.addEventListener('keydown', function (event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                scheduleLiveFilter(0);
            }
        });

        // Các trường lọc khác (select, checkbox, CPU, SSD) phát sự kiện này thay vì submit form
        filterForm.addEventListener('live-filter', function () {
            scheduleLiveFilter(0);
        });

        filterForm.addEventListener('submit', function (event) {
            event.preventDefault();
            scheduleLiveFilter(0);
        });
    }

    // 1e. Áp dụng lọc trực tiếp (không tải lại trang) cho các trang danh sách khác
    document.querySelectorAll('form[data-live-filter]').forEach(function (form) {
        if (form.querySelector('[data-device-id-search]')) {
            return;
        }
        const resultsTargets = document.querySelectorAll('[data-live-results]');
        if (!resultsTargets.length) {
            return;
        }

        let liveTimer = null;
        let liveAbort = null;

        function buildLiveUrl() {
            const params = new URLSearchParams();
            new FormData(form).forEach(function (value, key) {
                if (key === 'page' || value === '') {
                    return;
                }
                params.append(key, value);
            });
            const query = params.toString();
            if (!query) {
                return form.action;
            }
            return form.action + (form.action.indexOf('?') === -1 ? '?' : '&') + query;
        }

        async function runLiveFilter() {
            if (liveAbort) {
                liveAbort.abort();
            }
            liveAbort = new AbortController();

            try {
                const response = await fetch(buildLiveUrl(), {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    signal: liveAbort.signal
                });
                if (!response.ok) {
                    return;
                }
                const doc = new DOMParser().parseFromString(await response.text(), 'text/html');
                const freshTargets = doc.querySelectorAll('[data-live-results]');
                resultsTargets.forEach(function (target, index) {
                    if (freshTargets[index]) {
                        target.innerHTML = freshTargets[index].innerHTML;
                    }
                });
                window.history.replaceState(null, '', buildLiveUrl());
            } catch (error) {
                if (error.name !== 'AbortError') {
                    console.error(error);
                }
            }
        }

        function scheduleLiveFilter(delay) {
            window.clearTimeout(liveTimer);
            liveTimer = window.setTimeout(runLiveFilter, delay);
        }

        form.addEventListener('live-filter', function () {
            scheduleLiveFilter(0);
        });

        form.addEventListener('submit', function (event) {
            event.preventDefault();
            scheduleLiveFilter(0);
        });
    });

    // 2. Giao diện nhập thiết bị: màn hình được nhập như thiết bị độc lập (không mặc định theo PC)
    const deviceTypeSelect = document.getElementById('deviceTypeSelect');
    if (deviceTypeSelect) {
        const monitorKeywords = ['mh', 'màn hình', 'màn hình rời', 'monitor'];
        const pcKeywords = ['pc', 'laptop'];

        function normalizeType(value) {
            return (value || '').trim().toLocaleLowerCase();
        }

        function toggleDeviceFields() {
            const val = normalizeType(deviceTypeSelect.value);
            const isMonitor = monitorKeywords.includes(val);
            const isPcLike = pcKeywords.includes(val);

            document.querySelectorAll('[data-spec-hardware]').forEach(function (field) {
                field.classList.toggle('d-none', !isPcLike);
            });

            const monitorHint = document.getElementById('monitorHint');
            if (monitorHint) {
                monitorHint.classList.toggle('d-none', !isMonitor);
            }

        }

        ['input', 'change'].forEach(function (eventName) {
            deviceTypeSelect.addEventListener(eventName, toggleDeviceFields);
        });
        toggleDeviceFields();
    }

    // 3. Bật/tắt chọn hạn trả khi check Cấp phát tạm thời
    const isTemporaryCheck = document.getElementById('isTemporaryCheck');
    const returnDateField = document.getElementById('expectedReturnDateField');
    if (isTemporaryCheck && returnDateField) {
        function toggleReturnDate() {
            returnDateField.style.display = isTemporaryCheck.checked ? 'block' : 'none';
            const input = returnDateField.querySelector('input');
            if (input) {
                input.required = isTemporaryCheck.checked;
            }
        }
        isTemporaryCheck.addEventListener('change', toggleReturnDate);
        toggleReturnDate();
    }

    // 4. Ô chọn dài: thêm thanh tìm kiếm bên trong dropdown
    (function initSearchableSelects() {
        if (typeof HTMLSelectElement === 'undefined') {
            return;
        }

        const initialized = new WeakSet();
        const apis = new WeakMap();
        const openApis = new Set();

        function shouldEnhance(select) {
            if (!(select instanceof HTMLSelectElement)) {
                return false;
            }
            if (initialized.has(select) || select.multiple || select.disabled) {
                return false;
            }
            if (select.closest('[data-maintenance-device-picker]')) {
                return false;
            }
            if (select.closest('[data-revocation-device-select]')) {
                return false;
            }
            if (select.closest('[data-employee-search-select]')) {
                return false;
            }
            if (select.classList.contains('d-none')) {
                return false;
            }

            const options = Array.from(select.options);
            const meaningful = options.filter(function (option) {
                return option.value !== '';
            }).length;
            const wanted = select.dataset.searchable === '1';
            return wanted || meaningful >= 12 || Boolean(select.dataset.remoteUrl);
        }

        function enhance(select) {
            const hadRequired = select.required;
            if (hadRequired) {
                select.required = false;
                select.dataset.ssRequired = '1';
            }

            const wrapper = document.createElement('div');
            wrapper.className = 'search-select';
            wrapper.dataset.ssEnhanced = '1';
            select.parentNode.insertBefore(wrapper, select);
            wrapper.appendChild(select);
            select.classList.add('d-none');
            select.setAttribute('aria-hidden', 'true');
            select.tabIndex = -1;
            const modalHost = select.closest('.modal');

            const isSmall = select.classList.contains('form-select-sm');
            const toggle = document.createElement('button');
            toggle.type = 'button';
            toggle.className = 'ss-toggle form-select' + (isSmall ? ' form-select-sm' : '');
            toggle.setAttribute('aria-haspopup', 'listbox');
            toggle.setAttribute('aria-expanded', 'false');
            toggle.innerHTML = '<span class="ss-label"></span>';
            wrapper.appendChild(toggle);

            const menu = document.createElement('div');
            menu.className = 'ss-menu';
            menu.innerHTML =
                '<div class="ss-search-wrap"><i class="bi bi-search"></i>' +
                '<input type="search" class="ss-search" placeholder="Tìm kiếm..." autocomplete="off" aria-label="Tìm kiếm lựa chọn"></div>' +
                '<div class="ss-options" role="listbox"></div>';
            (modalHost || document.body).appendChild(menu);

            const label = toggle.querySelector('.ss-label');
            const searchInput = menu.querySelector('.ss-search');
            const optionsBox = menu.querySelector('.ss-options');

            const remoteUrl = select.dataset.remoteUrl || '';
            const linkedDepartmentSelect = select.dataset.remoteDepartmentSelect
                ? document.getElementById(select.dataset.remoteDepartmentSelect)
                : null;
            const linkedEmployeeSelect = select.dataset.remoteEmployeeSelect
                ? document.getElementById(select.dataset.remoteEmployeeSelect)
                : null;
            const remotePageSize = 20;
            let remoteOffset = 0;
            let remoteHasMore = true;
            let remoteLoading = false;
            let remoteSeq = 0;
            let remoteAbort = null;
            let remoteDebounce = null;

            function remoteItemLabel(item) {
                if (select.dataset.remoteLabel === 'compact') {
                    return item.label_compact || item.label_full || item.label || '';
                }
                return item.label_full || item.label || item.label_compact || '';
            }

            function applyRemoteItem(option, item) {
                option.textContent = remoteItemLabel(item);
                if (item.type !== undefined && item.type !== null) {
                    option.dataset.deviceType = item.type;
                }
                if (item.employee_id !== undefined && item.employee_id !== null) {
                    option.dataset.employeeId = String(item.employee_id);
                }
                if (item.department_id !== undefined && item.department_id !== null) {
                    option.dataset.departmentId = String(item.department_id);
                }
            }

            function buildRemoteUrl(offset) {
                const url = new URL(remoteUrl, window.location.href);
                url.searchParams.set('q', searchInput.value.trim());
                url.searchParams.set('limit', String(remotePageSize));
                url.searchParams.set('offset', String(offset));
                if (select.dataset.remoteScope) {
                    url.searchParams.set('scope', select.dataset.remoteScope);
                }
                if (select.dataset.remoteVariant) {
                    url.searchParams.set('variant', select.dataset.remoteVariant);
                }
                if (select.dataset.remoteStatus) {
                    url.searchParams.set('status', select.dataset.remoteStatus);
                }
                if (linkedDepartmentSelect && linkedDepartmentSelect.value) {
                    url.searchParams.set('department_id', linkedDepartmentSelect.value);
                }
                if (linkedEmployeeSelect && linkedEmployeeSelect.value) {
                    url.searchParams.set('employee_id', linkedEmployeeSelect.value);
                }
                return url;
            }

            function showRemoteEmpty(show) {
                let empty = optionsBox.querySelector('.ss-empty');
                if (!show) {
                    if (empty) {
                        empty.remove();
                    }
                    return;
                }
                if (!empty) {
                    empty = document.createElement('div');
                    empty.className = 'ss-empty';
                    empty.textContent = 'Không tìm thấy lựa chọn phù hợp.';
                    optionsBox.appendChild(empty);
                }
            }

            function ensureRemoteOption(item) {
                let option = Array.from(select.options).find(function (candidate) {
                    return candidate.value === String(item.id);
                });
                if (!option) {
                    option = document.createElement('option');
                    option.value = String(item.id);
                    select.appendChild(option);
                }
                applyRemoteItem(option, item);
                return option;
            }

            function createRemoteItem(item) {
                const itemButton = document.createElement('button');
                itemButton.type = 'button';
                itemButton.className = 'ss-option';
                itemButton.setAttribute('role', 'option');
                itemButton.setAttribute('aria-selected', select.value === String(item.id) ? 'true' : 'false');
                itemButton.textContent = remoteItemLabel(item);
                itemButton.addEventListener('click', function () {
                    const option = ensureRemoteOption(item);
                    select.value = option.value;
                    updateLabel();
                    select.dispatchEvent(new Event('change', { bubbles: true }));
                    close();
                    toggle.focus();
                });
                return itemButton;
            }

            async function loadRemotePage(reset) {
                if (!remoteUrl) {
                    return;
                }
                if (reset) {
                    if (remoteAbort) {
                        remoteAbort.abort();
                    }
                    optionsBox.replaceChildren();
                    remoteOffset = 0;
                    remoteHasMore = true;
                } else if (remoteLoading || !remoteHasMore) {
                    return;
                }

                showRemoteEmpty(false);

                const needsEmployee = select.dataset.remoteScope === 'allocated' ||
                    select.dataset.remoteScope === 'allocated_pc';
                if (needsEmployee && linkedEmployeeSelect && !linkedEmployeeSelect.value) {
                    remoteHasMore = false;
                    showRemoteEmpty(true);
                    return;
                }

                const seq = ++remoteSeq;
                remoteLoading = true;
                remoteAbort = new AbortController();

                const loader = document.createElement('div');
                loader.className = 'd-flex justify-content-center py-2';
                loader.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';
                optionsBox.appendChild(loader);

                try {
                    const response = await fetch(buildRemoteUrl(remoteOffset), {
                        headers: { 'X-Requested-With': 'XMLHttpRequest' },
                        signal: remoteAbort.signal
                    });
                    if (!response.ok) {
                        return;
                    }
                    const data = await response.json();
                    if (seq !== remoteSeq) {
                        return;
                    }

                    const items = Array.isArray(data.items) ? data.items : [];
                    items.forEach(function (item) {
                        optionsBox.appendChild(createRemoteItem(item));
                    });
                    remoteOffset += items.length;
                    remoteHasMore = Boolean(data.has_more) && items.length > 0;

                    if (!items.length && !optionsBox.querySelector('.ss-option')) {
                        showRemoteEmpty(true);
                    }
                } catch (error) {
                    if (error.name !== 'AbortError') {
                        console.error(error);
                    }
                } finally {
                    if (seq === remoteSeq) {
                        remoteLoading = false;
                        loader.remove();
                    }
                }
            }

            function applyRemotePlaceholder() {
                const emptyText = select.dataset.remotePlaceholderEmpty || '';
                const readyText = select.dataset.remotePlaceholderReady || '';
                if (!emptyText && !readyText) {
                    return;
                }
                if (select.options[0]) {
                    select.options[0].textContent = linkedEmployeeSelect && !linkedEmployeeSelect.value
                        ? (emptyText || readyText)
                        : (readyText || emptyText);
                }
            }

            function selectedText() {
                const option = select.options[select.selectedIndex];
                return option ? option.textContent.trim() : '';
            }

            function updateLabel() {
                const empty = !select.value;
                label.textContent = empty
                    ? (select.options[0] ? select.options[0].textContent.trim() : '-- Chọn --')
                    : selectedText();
                toggle.classList.toggle('is-placeholder', empty);
                toggle.classList.remove('is-invalid');
            }

            function renderOptions() {
                optionsBox.replaceChildren();
                const query = searchInput.value.trim().toLocaleLowerCase();
                let count = 0;

                Array.from(select.options).forEach(function (option) {
                    if (option.hidden) {
                        return;
                    }
                    const text = option.textContent.trim();
                    if (query && !text.toLocaleLowerCase().includes(query)) {
                        return;
                    }
                    count += 1;
                    const item = document.createElement('button');
                    item.type = 'button';
                    item.className = 'ss-option';
                    item.setAttribute('role', 'option');
                    item.setAttribute('aria-selected', option.value === select.value ? 'true' : 'false');
                    item.textContent = text;
                    item.addEventListener('click', function () {
                        select.value = option.value;
                        updateLabel();
                        select.dispatchEvent(new Event('change', { bubbles: true }));
                        close();
                        toggle.focus();
                    });
                    optionsBox.appendChild(item);
                });

                if (count === 0) {
                    const empty = document.createElement('div');
                    empty.className = 'ss-empty';
                    empty.textContent = 'Không tìm thấy lựa chọn phù hợp.';
                    optionsBox.appendChild(empty);
                }
            }

            function positionMenu() {
                const rect = toggle.getBoundingClientRect();
                const width = Math.min(Math.max(rect.width, 220), window.innerWidth - 16);
                menu.style.width = width + 'px';
                menu.style.left = Math.max(8, Math.min(rect.left, window.innerWidth - width - 8)) + 'px';
                menu.style.top = (rect.bottom + 6) + 'px';

                const menuHeight = menu.offsetHeight;
                if (rect.bottom + 6 + menuHeight > window.innerHeight - 8) {
                    menu.style.top = Math.max(8, rect.top - 6 - menuHeight) + 'px';
                }
            }

            let openedAt = 0;

            function open() {
                openApis.forEach(function (api) {
                    if (api !== apiRef) {
                        api.close();
                    }
                });
                openedAt = Date.now();
                searchInput.value = '';
                if (remoteUrl) {
                    loadRemotePage(true);
                } else {
                    renderOptions();
                }
                wrapper.classList.add('open');
                menu.classList.add('show');
                toggle.setAttribute('aria-expanded', 'true');
                updateLabel();
                positionMenu();
                openApis.add(apiRef);
                searchInput.focus();
            }

            function close() {
                wrapper.classList.remove('open');
                menu.classList.remove('show');
                toggle.setAttribute('aria-expanded', 'false');
                openApis.delete(apiRef);
            }

            function openInvalid() {
                open();
                toggle.classList.add('is-invalid');
                searchInput.placeholder = 'Vui lòng chọn một giá trị';
            }

            const apiRef = { open: open, close: close, openInvalid: openInvalid };
            apis.set(select, apiRef);

            // Đồng bộ nhãn khi mã khác gán select.value trực tiếp.
            const valueDescriptor = Object.getOwnPropertyDescriptor(HTMLSelectElement.prototype, 'value');
            if (valueDescriptor && valueDescriptor.get && valueDescriptor.set) {
                try {
                    Object.defineProperty(select, 'value', {
                        configurable: true,
                        enumerable: true,
                        get: function () {
                            return valueDescriptor.get.call(this);
                        },
                        set: function (nextValue) {
                            valueDescriptor.set.call(this, nextValue);
                            updateLabel();
                        }
                    });
                } catch (error) {
                    /* trình duyệt cũ: bỏ qua đồng bộ tự động */
                }
            }

            toggle.addEventListener('click', function () {
                if (menu.classList.contains('show')) {
                    close();
                } else {
                    open();
                }
            });
            select.addEventListener('change', updateLabel);
            searchInput.addEventListener('input', function () {
                if (!remoteUrl) {
                    renderOptions();
                    return;
                }
                window.clearTimeout(remoteDebounce);
                remoteDebounce = window.setTimeout(function () {
                    loadRemotePage(true);
                }, 250);
            });
            if (remoteUrl) {
                optionsBox.addEventListener('scroll', function () {
                    if (optionsBox.scrollTop + optionsBox.clientHeight >= optionsBox.scrollHeight - 24) {
                        loadRemotePage(false);
                    }
                });
                if (linkedDepartmentSelect) {
                    linkedDepartmentSelect.addEventListener('change', function () {
                        if (select.value) {
                            select.value = '';
                            updateLabel();
                        }
                        if (menu.classList.contains('show')) {
                            loadRemotePage(true);
                        }
                    });
                }
                if (linkedEmployeeSelect) {
                    linkedEmployeeSelect.addEventListener('change', function () {
                        if (select.value) {
                            select.value = '';
                            updateLabel();
                        }
                        applyRemotePlaceholder();
                        if (menu.classList.contains('show')) {
                            loadRemotePage(true);
                        }
                    });
                }
            }
            searchInput.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    event.preventDefault();
                    close();
                    toggle.focus();
                    return;
                }
                if (event.key === 'Enter') {
                    event.preventDefault();
                    const target = optionsBox.querySelector('.ss-option.is-focused') || optionsBox.querySelector('.ss-option');
                    if (target) {
                        target.click();
                    }
                    return;
                }
                if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
                    event.preventDefault();
                    const items = Array.from(optionsBox.querySelectorAll('.ss-option'));
                    if (!items.length) {
                        return;
                    }
                    let index = items.findIndex(function (item) {
                        return item.classList.contains('is-focused');
                    });
                    index = event.key === 'ArrowDown'
                        ? Math.min(items.length - 1, index + 1)
                        : Math.max(0, index - 1);
                    items.forEach(function (item) {
                        item.classList.remove('is-focused');
                    });
                    items[index].classList.add('is-focused');
                    items[index].scrollIntoView({ block: 'nearest' });
                }
            });
            document.addEventListener('click', function (event) {
                if (!wrapper.contains(event.target) && !menu.contains(event.target)) {
                    close();
                }
            });
            window.addEventListener('scroll', function (event) {
                if (menu.contains(event.target) || wrapper.contains(event.target)) {
                    return;
                }
                if (Date.now() - openedAt < 250) {
                    return;
                }
                close();
            }, true);
            window.addEventListener('resize', close);
            if (modalHost) {
                modalHost.addEventListener('hidden.bs.modal', close);
            }

            applyRemotePlaceholder();
            updateLabel();
            initialized.add(select);
        }

        function resetClonedContainers(root) {
            root.querySelectorAll('[data-ss-enhanced]').forEach(function (wrapper) {
                const select = wrapper.querySelector('select');
                if (!select || initialized.has(select)) {
                    return;
                }
                if (select.dataset.ssRequired === '1') {
                    select.required = true;
                }
                delete select.dataset.ssRequired;
                select.classList.remove('d-none');
                select.removeAttribute('aria-hidden');
                select.removeAttribute('tabindex');
                wrapper.parentNode.insertBefore(select, wrapper);
                wrapper.remove();
            });
        }

        function initWithin(root) {
            if (!root || root.nodeType !== 1) {
                return;
            }
            resetClonedContainers(root);

            const candidates = [];
            if (root.matches && root.matches('select')) {
                candidates.push(root);
            }
            if (root.querySelectorAll) {
                root.querySelectorAll('select').forEach(function (select) {
                    candidates.push(select);
                });
            }
            candidates.forEach(function (select) {
                if (shouldEnhance(select)) {
                    enhance(select);
                }
            });
        }

        document.addEventListener('submit', function (event) {
            const form = event.target;
            if (!form || form.tagName !== 'FORM') {
                return;
            }
            const missing = Array.from(form.querySelectorAll('select[data-ss-required="1"]')).find(function (select) {
                return !select.disabled && !select.value;
            });
            if (!missing) {
                return;
            }
            event.preventDefault();
            event.stopImmediatePropagation();
            const api = apis.get(missing);
            if (api) {
                api.openInvalid();
            } else {
                missing.focus();
            }
        }, true);

        initWithin(document.body);

        const observer = new MutationObserver(function (mutations) {
            mutations.forEach(function (mutation) {
                mutation.addedNodes.forEach(function (node) {
                    if (node.nodeType === 1) {
                        initWithin(node);
                    }
                });
            });
        });
        observer.observe(document.body, { childList: true, subtree: true });
    })();
});
