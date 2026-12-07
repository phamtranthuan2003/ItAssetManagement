<?php
$selectedEmployeeOption = null;
if (isset($selectedEmployeeId) && (int)$selectedEmployeeId > 0) {
    foreach ($employeeSelectOptions as $employeeOption) {
        if ((int)$employeeOption['id'] === (int)$selectedEmployeeId) {
            $selectedEmployeeOption = $employeeOption;
            break;
        }
    }
}
?>
<div
    class="employee-department-select dropdown position-relative"
    data-employee-search-select
    data-department-select-id="<?= e($employeeDepartmentSelectId ?? '') ?>"
    data-remote-url="<?= url('api/options/employees') ?>"
    data-remote-label="full"
    data-remote-status="<?= e($employeeSelectStatus ?? '') ?>">
    <button
        type="button"
        class="<?= e($employeeSelectClass) ?> text-start"
        data-employee-select-toggle
        aria-label="<?= e($employeeSelectPlaceholder) ?>"
        aria-haspopup="listbox"
        aria-expanded="false">
        <?= $selectedEmployeeOption
            ? e($selectedEmployeeOption['fullname'] . ' (' . $selectedEmployeeOption['code'] . ' - ' . $selectedEmployeeOption['department_name'] . ')')
            : e($employeeSelectPlaceholder) ?>
    </button>
    <select
        name="<?= e($employeeSelectName) ?>"
        id="<?= e($employeeSelectId) ?>"
        class="d-none"
        data-employee-select
        data-required="<?= !empty($employeeSelectRequired) ? '1' : '0' ?>"
        tabindex="-1"
        aria-hidden="true">
        <option value=""><?= e($employeeSelectPlaceholder) ?></option>
        <?php if ($selectedEmployeeOption): ?>
            <option
                value="<?= (int)$selectedEmployeeOption['id'] ?>"
                data-department-id="<?= (int)$selectedEmployeeOption['department_id'] ?>"
                selected>
                <?= e($selectedEmployeeOption['fullname'] . ' (' . $selectedEmployeeOption['code'] . ' - ' . $selectedEmployeeOption['department_name'] . ')') ?>
            </option>
        <?php endif; ?>
    </select>
    <div class="dropdown-menu w-100 p-2" data-employee-select-menu>
        <input
            type="search"
            class="form-control form-control-sm mb-2"
            data-employee-search-input
            aria-label="Tìm nhân viên theo họ tên hoặc mã nhân viên"
            placeholder="Tìm theo tên hoặc mã nhân viên..."
            autocomplete="off">
        <div class="employee-select-options" data-employee-select-options role="listbox"></div>
        <div class="small text-muted px-2 py-1 d-none" data-employee-no-results>Không tìm thấy nhân viên phù hợp.</div>
    </div>
</div>
