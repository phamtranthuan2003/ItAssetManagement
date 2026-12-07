<div class="page-head">
    <div>
        <h4 class="fw-bold mb-1"><i class="bi bi-file-earmark-plus me-2 text-primary"></i>Lập phiếu thiết bị</h4>
        <div class="subtitle">Cấp phát, chuyển giao hoặc thu hồi thiết bị với đầy đủ người nhận và phòng ban.</div>
    </div>
    <a href="<?= url('tickets') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Danh sách phiếu
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-11">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>
                    <i class="bi bi-file-earmark-plus me-2 text-primary"></i>
                    Lập phiếu: 
                    <strong class="text-primary text-uppercase">
                        <?= match ($type) {
                            'allocation' => 'Cấp phát thiết bị',
                            'transfer'   => 'Chuyển giao điều chuyển',
                            'revocation' => 'Thu hồi thiết bị về kho',
                            default      => 'Cấp phát thiết bị'
                        } ?>
                    </strong>
                </span>
                <?php if (Auth::hasPermission('tickets.create')): ?>
                <div class="btn-group btn-group-sm">
                    <a href="<?= url('tickets/create?type=allocation') ?>" class="btn <?= $type === 'allocation' ? 'btn-primary' : 'btn-outline-primary' ?>">Cấp phát</a>
                    <a href="<?= url('tickets/create?type=transfer') ?>" class="btn <?= $type === 'transfer' ? 'btn-info text-white' : 'btn-outline-info' ?>">Chuyển giao</a>
                    <a href="<?= url('tickets/create?type=revocation') ?>" class="btn <?= $type === 'revocation' ? 'btn-danger' : 'btn-outline-danger' ?>">Thu hồi</a>
                </div>
                <?php endif; ?>
            </div>
            <div class="card-body p-4">
                <form action="<?= url('tickets/store') ?>" method="POST" id="ticketForm">
                    <?= csrf_field() ?>
                    <input type="hidden" name="ticket_type" value="<?= e($type) ?>">

                    <!-- 1. THÔNG TIN CHUNG CỦA PHIẾU -->
                    <h6 class="text-primary fw-bold text-uppercase mb-3 pb-2 border-bottom">
                        <i class="bi bi-card-checklist me-1"></i> 1. Thông tin phiếu
                    </h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Ngày thực hiện <span class="text-danger">*</span></label>
                            <input type="date" name="ticket_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>

                        <!-- CẤP PHÁT: KHO -> NHÂN VIÊN & PHÒNG BAN -->
                        <?php if ($type === 'allocation'): ?>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Nhân viên nhận cấp phát <span class="text-danger">*</span></label>
                                <?php
                                $employeeDepartmentSelectId = 'toDepartmentSelect';
                                $employeeSelectId = 'toEmployeeSelect';
                                $employeeSelectName = 'to_employee_id';
                                $employeeSelectClass = 'form-select';
                                $employeeSelectPlaceholder = '-- Chọn nhân viên nhận --';
                                $employeeSelectOptions = $employees;
                                $employeeSelectRequired = true;
                                require __DIR__ . '/../components/employee_department_select.php';
                                ?>
                            </div>

                            <div class="col-md-5">
                                <label class="form-label fw-semibold">Phòng ban tiếp nhận <span class="text-danger">*</span></label>
                                <select name="to_department_id" id="toDepartmentSelect" data-employee-department-filter class="form-select" required>
                                    <option value="">-- Chọn phòng ban --</option>
                                    <?php foreach ($departments as $dept): ?>
                                        <option value="<?= $dept['id'] ?>"><?= e($dept['name']) ?> (<?= e($dept['code']) ?>)</option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Cấp phát tạm thời -->
                            <div class="col-md-12">
                                <div class="p-3 bg-light rounded border">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="is_temporary" value="1" id="isTemporaryCheck">
                                        <label class="form-check-label fw-semibold text-primary" for="isTemporaryCheck">
                                            <i class="bi bi-clock-history me-1"></i> Đây là cấp phát mượn tạm thời (có thời hạn trả)
                                        </label>
                                    </div>
                                    <div class="mt-2 col-md-4" id="expectedReturnDateField" style="display: none;">
                                        <label class="form-label small fw-semibold text-danger">Ngày dự kiến hoàn trả <span class="text-danger">*</span></label>
                                        <input type="date" name="expected_return_date" class="form-control form-control-sm">
                                        <div class="form-text small">Hệ thống sẽ hiển thị cảnh báo đỏ trên Dashboard khi quá thời hạn này.</div>
                                    </div>
                                </div>
                            </div>

                        <!-- CHUYỂN GIAO: TỪ NGƯỜI NÀY SANG NGƯỜI KHÁC -->
                        <?php elseif ($type === 'transfer'): ?>
                            <div class="col-md-6">
                                <div class="p-3 bg-light rounded border h-100">
                                    <h6 class="fw-bold text-secondary mb-2"><i class="bi bi-box-arrow-right me-1"></i>Bên bàn giao (Hiện tại)</h6>
                                    <div class="mb-2">
                                        <label class="form-label small fw-semibold">Nhân viên bàn giao</label>
                                        <?php
                                        $employeeDepartmentSelectId = 'fromDepartmentSelect';
                                        $employeeSelectId = 'fromEmployeeSelect';
                                        $employeeSelectName = 'from_employee_id';
                                        $employeeSelectClass = 'form-select form-select-sm';
                                        $employeeSelectPlaceholder = '-- Chọn nhân viên đang giữ --';
                                        $employeeSelectOptions = $employees;
                                        $employeeSelectRequired = true;
                                        // Lưu tạm để dùng cho fromDepartmentSelect bên dưới, rồi unset
                                        $_fromDepartmentId = $selectedDepartmentId ?? null;
                                        require __DIR__ . '/../components/employee_department_select.php';
                                        // Unset để không ảnh hưởng sang toEmployeeSelect bên dưới
                                        $selectedEmployeeId = null;
                                        $selectedDepartmentId = null;
                                        ?>
                                    </div>
                                    <div>
                                        <label class="form-label small fw-semibold">Phòng ban giao</label>
                                        <select name="from_department_id" id="fromDepartmentSelect" data-employee-department-filter class="form-select form-select-sm">
                                            <option value="">-- Chọn phòng ban --</option>
                                            <?php foreach ($departments as $dept): ?>
                                                <option value="<?= $dept['id'] ?>" <?= isset($_fromDepartmentId) && (int)$_fromDepartmentId === (int)$dept['id'] ? 'selected' : '' ?>><?= e($dept['name']) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="p-3 bg-info-subtle rounded border border-info-subtle h-100">
                                    <h6 class="fw-bold text-primary mb-2"><i class="bi bi-box-arrow-in-right me-1"></i>Bên tiếp nhận mới</h6>
                                    <div class="mb-2">
                                        <label class="form-label small fw-semibold">Nhân viên tiếp nhận mới <span class="text-danger">*</span></label>
                                        <?php
                                        $employeeDepartmentSelectId = 'toDepartmentSelect';
                                        $employeeSelectId = 'toEmployeeSelect';
                                        $employeeSelectName = 'to_employee_id';
                                        $employeeSelectClass = 'form-select form-select-sm';
                                        $employeeSelectPlaceholder = '-- Chọn nhân viên mới --';
                                        $employeeSelectOptions = $employees;
                                        $employeeSelectRequired = true;
                                        require __DIR__ . '/../components/employee_department_select.php';
                                        ?>
                                    </div>
                                    <div>
                                        <label class="form-label small fw-semibold">Phòng ban mới <span class="text-danger">*</span></label>
                                        <select name="to_department_id" id="toDepartmentSelect" data-employee-department-filter class="form-select form-select-sm" required>
                                            <option value="">-- Chọn phòng ban --</option>
                                            <?php foreach ($departments as $dept): ?>
                                                <option value="<?= $dept['id'] ?>"><?= e($dept['name']) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>

                        <!-- THU HỒI: TỪ NHÂN VIÊN VỀ LẠI KHO -->
                        <?php elseif ($type === 'revocation'): ?>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Nhân viên bàn giao lại thiết bị <span class="text-danger">*</span></label>
                                <?php
                                $employeeDepartmentSelectId = 'fromDepartmentSelect';
                                $employeeSelectId = 'fromEmployeeSelect';
                                $employeeSelectName = 'from_employee_id';
                                $employeeSelectClass = 'form-select';
                                $employeeSelectPlaceholder = '-- Chọn nhân viên hoàn trả --';
                                $employeeSelectOptions = $employees;
                                $employeeSelectRequired = true;
                                require __DIR__ . '/../components/employee_department_select.php';
                                ?>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Phòng ban của nhân viên <span class="text-danger">*</span></label>
                                <select name="from_department_id" id="fromDepartmentSelect" data-employee-department-filter class="form-select" required>
                                    <option value="">-- Chọn phòng ban --</option>
                                    <?php foreach ($departments as $dept): ?>
                                        <option value="<?= $dept['id'] ?>" <?= isset($selectedDepartmentId) && (int)$selectedDepartmentId === (int)$dept['id'] ? 'selected' : '' ?>><?= e($dept['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        <?php endif; ?>

                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Lý do thực hiện</label>
                            <input type="text" name="reason" class="form-control" placeholder="VD: Cấp máy làm việc cho nhân sự mới / Điều chuyển phòng ban / Bàn giao khi nghỉ việc...">
                        </div>
                    </div>

                    <!-- 2. DANH SÁCH THIẾT BỊ VÀ PHỤ KIỆN ĐI KÈM (ĐA THIẾT BỊ) -->
                    <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                        <h6 class="text-primary fw-bold text-uppercase mb-0">
                            <i class="bi bi-devices me-1"></i> 2. Danh sách thiết bị & phụ kiện đi kèm
                        </h6>
                        <button type="button" class="btn btn-outline-primary btn-sm" id="btnAddDeviceRow">
                            <i class="bi bi-plus-lg me-1"></i> Thêm thiết bị vào phiếu
                        </button>
                    </div>

                    <?php if ($type === 'revocation'): ?>
                    <div class="alert alert-info py-2 small">
                        <i class="bi bi-info-circle me-1"></i>
                        Chọn PC: hệ thống tự thu hồi kèm các màn hình đang ghép. Chọn riêng một màn hình: hệ thống thu hồi đúng màn hình đó và tự tách khỏi PC (dùng khi cần thay màn hình mới).
                    </div>
                    <?php endif; ?>

                    <div class="table-responsive mb-4">
                        <table class="table table-bordered align-middle" id="devicesTable">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 32%;">Thiết bị <span class="text-danger">*</span></th>
                                    <th>Phụ kiện kèm theo (chuột, phím, sạc...)</th>
                                    <?php if ($type === 'revocation'): ?>
                                    <th style="width: 25%;">Tình trạng khi thu hồi</th>
                                    <?php endif; ?>
                                    <th style="width: 50px;" class="text-center">Xóa</th>
                                </tr>
                            </thead>
                            <tbody id="deviceRowsContainer">
                                <!-- Hàng mẫu 1 -->
                                <tr>
                                    <td>
                                        <?php if ($type === 'revocation'): ?>
                                        <div class="dropdown position-relative" data-revocation-device-select>
                                            <button type="button" class="form-select form-select-sm text-start" data-device-select-toggle aria-haspopup="listbox" aria-expanded="false">
                                                -- Chọn thiết bị --
                                            </button>
                                            <select name="device_id[]" class="d-none" data-device-select tabindex="-1" aria-hidden="true">
                                                <option value="">-- Chọn thiết bị --</option>
                                                <?php foreach ($allocatedDevices as $dev): ?>
                                                    <option value="<?= (int)$dev['id'] ?>" data-employee-id="<?= (int)$dev['current_employee_id'] ?>" <?= (int)$selectedDeviceId === (int)$dev['id'] ? 'selected' : '' ?>>
                                                        STT <?= (int)$dev['id'] ?> - <?= e($dev['type']) ?><?= trim(($dev['brand'] ?? '') . ' ' . ($dev['model'] ?? '')) !== '' ? ' ' . e(trim($dev['brand'] . ' ' . $dev['model'])) : '' ?><?= !empty($dev['paired_pc_id']) ? ' - Ghép PC #' . (int)$dev['paired_pc_id'] : '' ?> - Đang cấp: <?= e($dev['employee_name'] ?? 'Chưa rõ') ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                            <div class="dropdown-menu w-100 p-2" data-device-select-menu>
                                                <input type="search" class="form-control form-control-sm mb-2" data-device-search-input aria-label="Tìm thiết bị của nhân viên" placeholder="Tìm theo STT, loại, hãng hoặc model..." autocomplete="off">
                                                <div data-device-select-options role="listbox"></div>
                                                <div class="small text-muted px-2 py-1 d-none" data-device-no-results>Không có thiết bị đang cấp cho nhân viên này.</div>
                                            </div>
                                        </div>
                                        <?php else: ?>
                                        <select name="device_id[]" class="form-select form-select-sm" required <?= $type === 'transfer' ? 'data-transfer-device-select' : '' ?> <?= $type === 'allocation' ? 'data-allocation-device-select' : '' ?>>
                                            <option value=""><?= $type === 'transfer' ? '-- Chọn nhân viên bàn giao trước --' : '-- Chọn thiết bị --' ?></option>
                                            <?php if ($type === 'allocation'): ?>
                                                <?php foreach ($inStockDevices as $dev): ?>
                                                    <option value="<?= $dev['id'] ?>" data-device-type="<?= e($dev['type']) ?>" <?= (int)$selectedDeviceId === (int)$dev['id'] ? 'selected' : '' ?>>
                                                        STT <?= (int)$dev['id'] ?> - <?= e($dev['type']) ?><?= trim(($dev['brand'] ?? '') . ' ' . ($dev['model'] ?? '')) !== '' ? ' ' . e(trim($dev['brand'] . ' ' . $dev['model'])) : '' ?><?= !empty($dev['ram_gb']) ? ' (RAM ' . (int)$dev['ram_gb'] . 'GB)' : '' ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            <?php elseif ($type === 'transfer'): ?>
                                                <?php foreach ($allocatedDevices as $dev): ?>
                                                    <option value="<?= (int)$dev['id'] ?>" data-employee-id="<?= (int)$dev['current_employee_id'] ?>" data-department-id="<?= (int)$dev['current_department_id'] ?>" <?= isset($selectedDeviceId) && (int)$selectedDeviceId === (int)$dev['id'] ? 'selected' : '' ?>>
                                                        STT <?= (int)$dev['id'] ?> - <?= e($dev['type']) ?><?= trim(($dev['brand'] ?? '') . ' ' . ($dev['model'] ?? '')) !== '' ? ' ' . e(trim($dev['brand'] . ' ' . $dev['model'])) : '' ?><?= !empty($dev['paired_pc_id']) ? ' - Ghép PC #' . (int)$dev['paired_pc_id'] : '' ?> - Đang cấp: <?= e($dev['employee_name'] ?? 'Chưa rõ') ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <?php foreach ($allocatedDevices as $dev): ?>
                                                    <option value="<?= $dev['id'] ?>">
                                                        STT <?= (int)$dev['id'] ?> - <?= e($dev['type']) ?><?= trim(($dev['brand'] ?? '') . ' ' . ($dev['model'] ?? '')) !== '' ? ' ' . e(trim($dev['brand'] . ' ' . $dev['model'])) : '' ?> - Đang cấp: <?= e($dev['employee_name'] ?? 'Chưa rõ') ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </select>
                                        <?php endif; ?>
                                        <?php if ($type === 'allocation'): ?>
                                        <div class="mt-2 d-none" data-paired-monitor-field>
                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                <label class="form-label small fw-semibold mb-0">Màn hình cấp kèm PC (không bắt buộc)</label>
                                                <span class="badge bg-primary-subtle text-primary" data-paired-monitor-count>0 đã chọn</span>
                                            </div>
                                            <input type="search" class="form-control form-control-sm mb-2" data-paired-monitor-search placeholder="Tìm theo mã, hãng, model hoặc serial..." autocomplete="off">
                                            <div class="border rounded p-2 overflow-auto" style="max-height: 190px;" data-paired-monitor-list>
                                                <?php foreach ($availableMonitors as $monitor): ?>
                                                    <?php
                                                    $monitorLabel = 'STT ' . (int)$monitor['id'] . ' - ' .
                                                        trim(($monitor['brand'] ?? '') . ' ' . ($monitor['model'] ?? ''));
                                                    if (!empty($monitor['serial_number'])) {
                                                        $monitorLabel .= ' - SN: ' . $monitor['serial_number'];
                                                    }
                                                    ?>
                                                    <label class="form-check d-flex align-items-start gap-2 mb-1 p-1 rounded border border-transparent" data-paired-monitor-item>
                                                        <input type="checkbox" class="form-check-input flex-shrink-0 mt-1" name="paired_monitor_ids[0][]" value="<?= (int)$monitor['id'] ?>" data-paired-monitor-option disabled>
                                                        <span class="small"><?= e($monitorLabel) ?></span>
                                                    </label>
                                                <?php endforeach; ?>
                                                <?php if (empty($availableMonitors)): ?>
                                                    <div class="small text-muted text-center py-2" data-paired-monitor-empty>Không có màn hình loại MH đang trong kho.</div>
                                                <?php else: ?>
                                                    <div class="small text-muted text-center py-2 d-none" data-paired-monitor-empty>Không tìm thấy màn hình phù hợp.</div>
                                                <?php endif; ?>
                                            </div>
                                            <div class="form-text">Tích chọn một hoặc nhiều màn hình. Mỗi màn hình được ghi riêng trong phiếu và tự chuyển/thu hồi cùng PC.</div>
                                        </div>
                                        <div class="mt-2 d-none" data-pair-pc-field>
                                            <label class="form-label small fw-semibold mb-1">Ghép màn hình này vào PC đã cấp (không bắt buộc)</label>
                                            <select name="pair_pc_id[]" class="form-select form-select-sm" data-pair-pc-select>
                                                <option value="">-- Không ghép PC --</option>
                                                <?php foreach ($allocatedDevices as $pc): ?>
                                                    <?php if (strcasecmp(trim((string)$pc['type']), 'PC') !== 0) { continue; } ?>
                                                    <option value="<?= (int)$pc['id'] ?>" data-employee-id="<?= (int)$pc['current_employee_id'] ?>">
                                                        PC #<?= (int)$pc['id'] ?> - <?= e(trim(($pc['brand'] ?? '') . ' ' . ($pc['model'] ?? ''))) ?> - Đang cấp: <?= e($pc['employee_name'] ?? 'Chưa rõ') ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                            <div class="form-text">Dùng khi cấp màn hình thay thế cho màn hình cũ của PC đã cấp cho nhân viên.</div>
                                        </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <input type="text" name="accessories[]" class="form-control form-control-sm" placeholder="VD: Chuột có dây, bàn phím, củ sạc Type-C 65W...">
                                    </td>
                                    <?php if ($type === 'revocation'): ?>
                                    <td>
                                        <select name="returned_condition[]" class="form-select form-select-sm" required>
                                            <option value="good" selected>Tốt -> Tự về 'Trong kho'</option>
                                            <option value="broken">Hỏng hóc -> Chuyển 'Bảo trì'</option>
                                            <option value="missing_accessories">Thiếu phụ kiện</option>
                                        </select>
                                    </td>
                                    <?php endif; ?>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-outline-danger btn-sm btn-delete-row" title="Xóa dòng này">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- 3. GHI CHÚ PHIẾU -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Ghi chú phiếu biên bản</label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="Ghi chú thêm về điều kiện sử dụng, thỏa thuận bảo quản tài sản..."></textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2 border-top pt-3">
                        <a href="<?= url('tickets') ?>" class="btn btn-secondary px-4">Hủy</a>
                        <button type="submit" class="btn btn-primary px-4 fw-semibold">
                            <i class="bi bi-check2-circle me-1"></i> Hoàn tất và Tạo phiếu
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const btnAddRow = document.getElementById('btnAddDeviceRow');
    const container = document.getElementById('deviceRowsContainer');

    function updateAllocationRows() {
        if (!container) return;
        const rows = Array.from(container.querySelectorAll('tr'));
        rows.forEach(function (row) {
            const deviceSelect = row.querySelector('[data-allocation-device-select]');
            const monitorOptions = row.querySelectorAll('[data-paired-monitor-option]');
            if (!deviceSelect || monitorOptions.length === 0) return;
            const selectedType = (deviceSelect.selectedOptions.length > 0 && deviceSelect.selectedOptions[0].dataset.deviceType) || '';
            if (selectedType.trim().toLocaleLowerCase() !== 'pc') {
                monitorOptions.forEach(function (option) {
                    option.checked = false;
                });
            }
        });

        const monitorOwners = new Map();
        rows.forEach(function (row, index) {
            row.querySelectorAll('[data-paired-monitor-option]:checked').forEach(function (option) {
                if (!monitorOwners.has(option.value)) monitorOwners.set(option.value, index);
            });
        });

        rows.forEach(function (row, index) {
            const deviceSelect = row.querySelector('[data-allocation-device-select]');
            const monitorField = row.querySelector('[data-paired-monitor-field]');
            const monitorOptions = row.querySelectorAll('[data-paired-monitor-option]');
            monitorOptions.forEach(function (option) {
                option.name = `paired_monitor_ids[${index}][]`;
            });
            if (!deviceSelect || !monitorField) return;

            const selectedType = (deviceSelect.selectedOptions.length > 0 && deviceSelect.selectedOptions[0].dataset.deviceType) || '';
            const normalizedType = selectedType.trim().toLocaleLowerCase();
            const isPc = normalizedType === 'pc';
            const isMonitor = ['mh', 'màn hình', 'màn hình rời', 'monitor'].includes(normalizedType);
            monitorField.classList.toggle('d-none', !isPc);

            const pairField = row.querySelector('[data-pair-pc-field]');
            const pairSelect = row.querySelector('[data-pair-pc-select]');
            if (pairField) pairField.classList.toggle('d-none', !isMonitor);
            if (pairSelect) {
                const employeeSelect = document.getElementById('toEmployeeSelect');
                const employeeId = employeeSelect ? employeeSelect.value : '';
                Array.from(pairSelect.options).forEach(function (option) {
                    if (!option.value) return;
                    option.hidden = !!employeeId && option.dataset.employeeId !== employeeId;
                });
                const currentOption = pairSelect.selectedOptions[0];
                if (currentOption && currentOption.hidden) {
                    pairSelect.value = '';
                }
            }

            const selectedCount = row.querySelectorAll('[data-paired-monitor-option]:checked').length;
            const countBadge = row.querySelector('[data-paired-monitor-count]');
            if (countBadge) countBadge.textContent = `${selectedCount} đã chọn`;

            monitorOptions.forEach(function (option) {
                const selectedInAnotherRow = monitorOwners.has(option.value) && monitorOwners.get(option.value) !== index;
                option.disabled = !isPc || selectedInAnotherRow;
            });

            const search = row.querySelector('[data-paired-monitor-search]');
            const query = search ? search.value.trim().toLocaleLowerCase() : '';
            let visibleCount = 0;
            row.querySelectorAll('[data-paired-monitor-item]').forEach(function (item) {
                const matches = !query || item.textContent.toLocaleLowerCase().includes(query);
                const checkbox = item.querySelector('[data-paired-monitor-option]');
                item.classList.toggle('d-none', !matches);
                item.classList.toggle('bg-primary-subtle', checkbox.checked);
                item.classList.toggle('border-primary-subtle', checkbox.checked);
                if (matches) visibleCount += 1;
            });
            const emptyMessage = row.querySelector('[data-paired-monitor-empty]');
            if (emptyMessage && monitorOptions.length > 0) {
                emptyMessage.classList.toggle('d-none', visibleCount > 0);
            }
        });
    }

    if (btnAddRow && container) {
        btnAddRow.addEventListener('click', function () {
            const firstRow = container.querySelector('tr');
            if (firstRow) {
                const clone = firstRow.cloneNode(true);
                clone.querySelectorAll('select').forEach(function (select) {
                    select.selectedIndex = select.multiple ? -1 : 0;
                });
                clone.querySelectorAll('input[type="text"], [data-paired-monitor-search]').forEach(function (input) {
                    input.value = '';
                });
                clone.querySelectorAll('[data-paired-monitor-option]').forEach(function (checkbox) {
                    checkbox.checked = false;
                });
                const searchInput = clone.querySelector('[data-device-search-input]');
                if (searchInput) searchInput.value = '';
                container.appendChild(clone);
                filterTransferDeviceSelect(clone.querySelector('[data-transfer-device-select]'));
                container.dispatchEvent(new CustomEvent('revocation-device-row-added', { detail: clone }));
                updateAllocationRows();
            }
        });

        container.addEventListener('click', function (e) {
            if (e.target.closest('.btn-delete-row')) {
                const rows = container.querySelectorAll('tr');
                if (rows.length > 1) {
                    e.target.closest('tr').remove();
                    updateAllocationRows();
                } else {
                    alert('Phiếu phải có ít nhất một thiết bị!');
                }
            }
        });
        container.addEventListener('change', function (event) {
            if (event.target.matches('[data-allocation-device-select], [data-paired-monitor-option]')) {
                updateAllocationRows();
            }
        });
        container.addEventListener('input', function (event) {
            if (event.target.matches('[data-paired-monitor-search]')) {
                updateAllocationRows();
            }
        });
        const allocationEmployeeSelect = document.getElementById('toEmployeeSelect');
        if (allocationEmployeeSelect) {
            allocationEmployeeSelect.addEventListener('change', updateAllocationRows);
        }
        updateAllocationRows();
    }

    const fromEmployeeSelect = document.getElementById('fromEmployeeSelect');
    function filterTransferDeviceSelect(select) {
        if (!select) return;

        const employeeId = fromEmployeeSelect ? fromEmployeeSelect.value : '';
        const currentValue = select.value; // Giữ lại value đang chọn
        select.options[0].textContent = employeeId
            ? '-- Chọn thiết bị --'
            : '-- Chọn nhân viên bàn giao trước --';

        Array.from(select.options).slice(1).forEach(function (option) {
            option.hidden = !employeeId || option.dataset.employeeId !== employeeId;
        });

        // Nếu option đang chọn bị ẩn thì reset, ngược lại giữ nguyên
        if (currentValue) {
            const selectedOpt = Array.from(select.options).find(o => o.value === currentValue);
            if (!selectedOpt || selectedOpt.hidden) {
                select.value = '';
            } else {
                select.value = currentValue;
            }
        }
    }

    if (fromEmployeeSelect) {
        fromEmployeeSelect.addEventListener('change', function () {
            container.querySelectorAll('[data-transfer-device-select]').forEach(filterTransferDeviceSelect);
        });
        const fromDepartmentSelect = document.getElementById('fromDepartmentSelect');
        if (fromDepartmentSelect) {
            fromDepartmentSelect.addEventListener('change', function () {
                setTimeout(function () {
                    container.querySelectorAll('[data-transfer-device-select]').forEach(filterTransferDeviceSelect);
                }, 0);
            });
        }
        // Khi load trang: lọc thiết bị theo nhân viên đã được pre-select (nếu có)
        container.querySelectorAll('[data-transfer-device-select]').forEach(filterTransferDeviceSelect);
    }
});
</script>
<?php if ($type === 'revocation'): ?>
<script src="<?= asset('js/revocation-device-select.js') ?>"></script>
<?php endif; ?>
