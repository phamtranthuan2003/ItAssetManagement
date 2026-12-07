<?php
$typeIcon = static function (string $type): string {
    $normalized = mb_strtolower(trim($type));
    if ($normalized === 'pc') return 'pc-display';
    if ($normalized === 'laptop') return 'laptop';
    if (in_array($normalized, ['mh', 'màn hình', 'màn hình rời', 'monitor'], true)) return 'display';
    if (str_contains($normalized, 'in')) return 'printer';
    return 'box-seam';
};
$paginationLinks = static function (int $page, int $totalPages) use ($filters): array {
    $links = [];
    for ($i = 1; $i <= $totalPages; $i++) {
        if ($i === 1 || $i === $totalPages || abs($i - $page) <= 2) {
            $links[] = ['type' => 'page', 'number' => $i];
        } elseif (abs($i - $page) === 3) {
            $links[] = ['type' => 'gap'];
        }
    }
    return $links;
};
?>

<div class="page-head">
    <div>
        <h4 class="fw-bold mb-1"><i class="bi bi-hdd-stack me-2 text-primary"></i>Kho thiết bị</h4>
        <div class="subtitle">Kiểm soát toàn bộ tài sản CNTT: cấu hình, trạng thái và người đang sử dụng.</div>
    </div>
    <div class="d-flex gap-2">
        <?php if (Auth::hasPermission('devices.export')): ?>
        <a href="<?= url('devices/export?' . http_build_query($filters)) ?>" class="btn btn-outline-success">
            <i class="bi bi-file-earmark-excel me-1"></i> Xuất Excel / CSV
        </a>
        <?php endif; ?>
        <?php if (Auth::hasPermission('devices.create')): ?>
        <a href="<?= url('devices/create') ?>" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Nhập thiết bị mới
        </a>
        <?php endif; ?>
    </div>
</div>

<div class="row g-3 mb-4" data-device-stats>
    <div class="col-6 col-xl-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3 py-3">
                <div class="stat-icon gradient-primary"><i class="bi bi-boxes"></i></div>
                <div>
                    <div class="small text-muted">Tổng thiết bị</div>
                    <div class="fs-4 fw-bold text-dark"><?= number_format($deviceTypeCounts['total']) ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3 py-3">
                <div class="stat-icon gradient-info"><i class="bi bi-pc-display"></i></div>
                <div>
                    <div class="small text-muted">PC</div>
                    <div class="fs-4 fw-bold text-dark"><?= number_format($deviceTypeCounts['pc']) ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3 py-3">
                <div class="stat-icon gradient-success"><i class="bi bi-laptop"></i></div>
                <div>
                    <div class="small text-muted">Laptop</div>
                    <div class="fs-4 fw-bold text-dark"><?= number_format($deviceTypeCounts['laptop']) ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3 py-3">
                <div class="stat-icon gradient-warning"><i class="bi bi-display"></i></div>
                <div>
                    <div class="small text-muted">Màn hình</div>
                    <div class="fs-4 fw-bold text-dark"><?= number_format($deviceTypeCounts['monitor']) ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form action="<?= url('devices') ?>" method="GET" class="row g-3" data-auto-filter data-live-filter>
            <div class="col-12 d-flex align-items-center justify-content-between">
                <span class="section-title border-0 pb-0 mb-0"><i class="bi bi-funnel"></i> Bộ lọc tìm kiếm</span>
                <a href="<?= url('devices') ?>" class="btn btn-light btn-sm text-secondary border">
                    <i class="bi bi-arrow-counterclockwise me-1"></i> Đặt lại
                </a>
            </div>

            <div class="col-md-2">
                <label class="form-label">STT/ID</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" name="keyword" class="form-control" inputmode="numeric" autocomplete="off"
                           placeholder="VD: 13"
                           value="<?= e($filters['keyword']) ?>" data-device-id-search>
                </div>
            </div>

            <div class="col-md-2">
                <label class="form-label">Loại thiết bị</label>
                <select name="type" class="form-select">
                    <option value="">Tất cả loại</option>
                    <option value="PC" <?= $filters['type'] === 'PC' ? 'selected' : '' ?>>PC</option>
                    <option value="Laptop" <?= $filters['type'] === 'Laptop' ? 'selected' : '' ?>>Laptop</option>
                    <option value="Màn hình" <?= $filters['type'] === 'Màn hình' ? 'selected' : '' ?>>Màn hình</option>
                    <option value="Khác" <?= $filters['type'] === 'Khác' ? 'selected' : '' ?>>Khác</option>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Trạng thái kho</label>
                <select name="status" class="form-select">
                    <option value="">Tất cả trạng thái</option>
                    <option value="in_stock" <?= $filters['status'] === 'in_stock' ? 'selected' : '' ?>>Trong kho</option>
                    <option value="allocated" <?= $filters['status'] === 'allocated' ? 'selected' : '' ?>>Đang cấp phát</option>
                    <option value="maintenance" <?= $filters['status'] === 'maintenance' ? 'selected' : '' ?>>Bảo trì</option>
                    <option value="liquidated" <?= $filters['status'] === 'liquidated' ? 'selected' : '' ?>>Thanh lý</option>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Tình trạng máy</label>
                <select name="condition_state" class="form-select">
                    <option value="">Tất cả tình trạng</option>
                    <option value="new" <?= $filters['condition_state'] === 'new' ? 'selected' : '' ?>>Mới 100%</option>
                    <option value="used" <?= $filters['condition_state'] === 'used' ? 'selected' : '' ?>>Đang dùng tốt</option>
                    <option value="broken" <?= $filters['condition_state'] === 'broken' ? 'selected' : '' ?>>Hỏng hóc</option>
                    <option value="under_warranty" <?= $filters['condition_state'] === 'under_warranty' ? 'selected' : '' ?>>Đang bảo hành</option>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Phòng ban sử dụng</label>
                <select name="department_id" id="deviceDepartmentFilter" class="form-select" data-department-employee-filter>
                    <option value="">Tất cả phòng ban</option>
                    <?php foreach ($departments as $dept): ?>
                        <option value="<?= $dept['id'] ?>" <?= $filters['department_id'] == $dept['id'] ? 'selected' : '' ?>>
                            <?= e($dept['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Người đang sử dụng</label>
                <select
                    name="employee_id"
                    class="form-select"
                    data-department-filtered-employee
                    data-remote-url="<?= url('api/options/employees') ?>"
                    data-remote-label="compact"
                    data-remote-department-select="deviceDepartmentFilter">
                    <option value="">Tất cả người dùng</option>
                    <?php foreach ($employees as $employee): ?>
                        <?php if ((string)$filters['employee_id'] === (string)$employee['id']): ?>
                        <option value="<?= (int)$employee['id'] ?>" data-department-id="<?= (int)$employee['department_id'] ?>" selected>
                            <?= e($employee['fullname']) ?> (<?= e($employee['code']) ?>)
                        </option>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Cấu hình CPU</label>
                <input type="text" name="cpu" class="form-control" placeholder="i5, i7, Ryzen..." value="<?= e($filters['cpu']) ?>" data-debounce-filter>
            </div>

            <div class="col-md-3">
                <label class="form-label">RAM</label>
                <select name="ram_gb" class="form-select">
                    <option value="">Tất cả RAM</option>
                    <?php foreach ($ramOptions as $ram): ?>
                        <option value="<?= (int)$ram ?>" <?= (string)$filters['ram_gb'] === (string)$ram ? 'selected' : '' ?>><?= (int)$ram ?> GB</option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Ổ cứng SSD</label>
                <input type="text" name="ssd_capacity" class="form-control" placeholder="256GB, 512GB..." value="<?= e($filters['ssd_capacity']) ?>" data-debounce-filter>
            </div>

            <div class="col-md-3 d-flex align-items-center gap-4 pt-md-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_overdue" value="1" id="filterOverdue" <?= !empty($filters['is_overdue']) ? 'checked' : '' ?>>
                    <label class="form-check-label small fw-semibold text-danger" for="filterOverdue">Quá hạn trả</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="expiring_warranty" value="1" id="filterExpiring" <?= !empty($filters['expiring_warranty']) ? 'checked' : '' ?>>
                    <label class="form-check-label small fw-semibold text-warning-emphasis" for="filterExpiring">Sắp hết bảo hành</label>
                </div>
            </div>

            <div class="col-12 d-flex justify-content-end">
                <button type="submit" class="btn btn-primary btn-sm px-4"><i class="bi bi-search me-1"></i> Áp dụng bộ lọc</button>
            </div>
        </form>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div class="text-muted small">
        Tìm thấy <strong class="text-dark" data-device-total><?= number_format($totalDevices) ?></strong> thiết bị phù hợp
    </div>
    <div class="view-switch" role="group" aria-label="Chế độ hiển thị">
        <button type="button" data-device-view="table" aria-pressed="false">
            <i class="bi bi-table"></i> Bảng
        </button>
        <button type="button" data-device-view="cards" aria-pressed="true">
            <i class="bi bi-grid-3x3-gap"></i> Thẻ
        </button>
    </div>
</div>

<div data-view-panel="table">
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 90px;">STT</th>
                        <th>Thiết bị</th>
                        <th>Cấu hình</th>
                        <th>Trạng thái</th>
                        <th>Tình trạng</th>
                        <th>Người dùng / Phòng ban</th>
                        <th>Hạn bảo hành</th>
                        <th class="text-end" style="width: 130px;">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($devices)): ?>
                    <tr>
                        <td colspan="8">
                            <div class="empty-state">
                                <i class="bi bi-inbox"></i>
                                <div class="fw-semibold text-dark">Không tìm thấy thiết bị phù hợp</div>
                                <div class="small">Hãy thử nới lỏng điều kiện tìm kiếm hoặc đặt lại bộ lọc.</div>
                            </div>
                        </td>
                    </tr>
                    <?php else: ?>
                        <?php foreach ($devices as $d): ?>
                        <tr>
                            <td>
                                <a href="<?= url('devices/' . $d['id']) ?>" class="fw-bold text-decoration-none text-mono fs-6">
                                    #<?= (int)$d['id'] ?>
                                </a>
                                <div class="small text-muted text-mono"><?= e($d['serial_number'] ?: '—') ?></div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="stat-icon gradient-primary" style="width: 38px; height: 38px; font-size: 1rem; border-radius: 10px;">
                                        <i class="bi bi-<?= $typeIcon($d['type']) ?>"></i>
                                    </div>
                                    <div>
                                        <div class="fw-semibold text-dark"><?= e($d['type']) ?> <?= e($d['model'] ?: '') ?></div>
                                        <small class="text-muted"><?= e($d['brand'] ?: '—') ?></small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                    <?php if (!empty($d['cpu'])): ?>
                                        <span class="badge bg-light text-dark border fw-normal"><?= e($d['cpu']) ?></span>
                                    <?php endif; ?>
                                    <?php if (!empty($d['ram_gb'])): ?>
                                        <span class="badge bg-light text-dark border fw-normal">RAM <?= e($d['ram_gb']) ?>GB</span>
                                    <?php endif; ?>
                                    <?php if (!empty($d['ssd_capacity'])): ?>
                                        <span class="badge bg-light text-dark border fw-normal">SSD <?= e($d['ssd_capacity']) ?></span>
                                    <?php endif; ?>
                                    <?php if (!empty($d['gpu'])): ?>
                                        <span class="badge bg-light text-dark border fw-normal">GPU <?= e($d['gpu']) ?></span>
                                    <?php endif; ?>
                                    <?php if (empty($d['cpu']) && empty($d['ram_gb']) && empty($d['ssd_capacity']) && empty($d['gpu'])): ?>
                                        <span class="text-muted small">—</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td><?= renderStatusBadge($d['status']) ?></td>
                            <td><?= renderConditionBadge($d['condition_state']) ?></td>
                            <td>
                                <?php if (!empty($d['employee_name'])): ?>
                                    <div class="fw-semibold text-dark">
                                        <a href="<?= url('employees/' . $d['current_employee_id']) ?>" class="text-decoration-none">
                                            <?= e($d['employee_name']) ?>
                                        </a>
                                    </div>
                                    <div class="small text-muted"><?= e($d['department_name']) ?></div>
                                    <?php if ($d['is_temporary']): ?>
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle small mt-1">
                                            <i class="bi bi-clock me-1"></i>Mượn tạm đến <?= formatDate($d['expected_return_date']) ?>
                                        </span>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="text-muted small"><i class="bi bi-house-door me-1"></i>Trong kho</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (!empty($d['warranty_expiry'])): ?>
                                    <small class="text-muted"><?= formatDate($d['warranty_expiry']) ?></small>
                                <?php else: ?>
                                    <small class="text-muted">—</small>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="<?= url('devices/' . $d['id'] . '?' . http_build_query(['return_to' => $returnTo])) ?>" class="btn btn-outline-secondary" title="Xem chi tiết">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <?php if (Auth::hasPermission('devices.update')): ?>
                                    <a href="<?= url('devices/' . $d['id'] . '/edit?' . http_build_query(['return_to' => $returnTo])) ?>" class="btn btn-outline-primary" title="Sửa thông tin">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <?php endif; ?>
                                    <?php if (Auth::hasPermission('devices.delete')): ?>
                                    <button type="button" class="btn btn-outline-danger" title="Xóa" data-bs-toggle="modal" data-bs-target="#deleteModal<?= $d['id'] ?>">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                    <?php endif; ?>
                                </div>

                                <?php if (Auth::hasPermission('devices.delete')): ?>
                                <div class="modal fade text-start" id="deleteModal<?= $d['id'] ?>" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <form action="<?= url('devices/' . $d['id'] . '/delete') ?>" method="POST">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="return_to" value="<?= e($returnTo) ?>">
                                                <div class="modal-header">
                                                    <h5 class="modal-title text-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i>Xác nhận xóa thiết bị</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    Bạn có chắc chắn muốn xóa thiết bị <strong>#<?= (int)$d['id'] ?></strong> (<?= e($d['model'] ?: $d['type']) ?>) khỏi hệ thống? Các lịch sử và chi tiết phiếu liên quan cũng sẽ bị xóa. Thao tác này không thể hoàn tác.
                                                    <?php if (!empty($d['current_employee_id'])): ?>
                                                    <div class="form-check mt-3">
                                                        <input class="form-check-input" type="checkbox" name="delete_employee" value="1" id="deleteEmployee<?= (int)$d['id'] ?>">
                                                        <label class="form-check-label" for="deleteEmployee<?= (int)$d['id'] ?>">
                                                            Xóa luôn nhân viên <strong><?= e($d['employee_name'] ?? '') ?></strong>
                                                        </label>
                                                        <div class="form-text">
                                                            Không tích chọn: chỉ xóa thiết bị này. Nếu nhân viên còn thiết bị khác, hệ thống sẽ yêu cầu xác nhận thêm trước khi xóa nhân viên và đưa các thiết bị đó về kho.
                                                        </div>
                                                    </div>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy bỏ</button>
                                                    <button type="submit" class="btn btn-danger">Xác nhận xóa</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if ($totalPages > 1): ?>
        <div class="card-footer bg-white d-flex justify-content-between align-items-center py-3">
            <small class="text-muted">Trang <?= $page ?> / <?= $totalPages ?> &bull; <?= number_format($totalDevices) ?> thiết bị</small>
            <nav>
                <ul class="pagination pagination-sm mb-0">
                    <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                        <a class="page-link" href="<?= url('devices?' . http_build_query(array_merge($filters, ['page' => max(1, $page - 1)]))) ?>">Trước</a>
                    </li>
                    <?php foreach ($paginationLinks($page, $totalPages) as $link): ?>
                        <?php if ($link['type'] === 'gap'): ?>
                        <li class="page-item disabled"><span class="page-link border-0 bg-transparent">…</span></li>
                        <?php else: ?>
                        <li class="page-item <?= ($page == $link['number']) ? 'active' : '' ?>">
                            <a class="page-link" href="<?= url('devices?' . http_build_query(array_merge($filters, ['page' => $link['number']]))) ?>"><?= $link['number'] ?></a>
                        </li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                    <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">
                        <a class="page-link" href="<?= url('devices?' . http_build_query(array_merge($filters, ['page' => min($totalPages, $page + 1)]))) ?>">Sau</a>
                    </li>
                </ul>
            </nav>
        </div>
        <?php endif; ?>
    </div>
</div>

<section class="d-none" data-view-panel="cards">
    <?php if (empty($devices)): ?>
    <div class="card">
        <div class="empty-state">
            <i class="bi bi-inbox"></i>
            <div class="fw-semibold text-dark">Không tìm thấy thiết bị phù hợp</div>
            <div class="small">Hãy thử nới lỏng điều kiện tìm kiếm hoặc đặt lại bộ lọc.</div>
        </div>
    </div>
    <?php else: ?>
    <div class="device-grid">
        <?php foreach ($devices as $d): ?>
        <article class="device-card">
            <div class="device-card-head">
                <div class="device-card-icon"><i class="bi bi-<?= $typeIcon($d['type']) ?>"></i></div>
                <div class="device-card-title">
                    <strong><?= e($d['type']) ?><?= $d['model'] ? ' ' . e($d['model']) : '' ?></strong>
                    <small><?= e($d['brand'] ?: 'Không rõ hãng') ?><?= !empty($d['serial_number']) ? ' • SN: ' . e($d['serial_number']) : '' ?></small>
                </div>
                <a href="<?= url('devices/' . $d['id'] . '?' . http_build_query(['return_to' => $returnTo])) ?>" class="device-card-id text-decoration-none">#<?= (int)$d['id'] ?></a>
            </div>

            <div class="device-card-badges">
                <?= renderStatusBadge($d['status']) ?>
                <?= renderConditionBadge($d['condition_state']) ?>
            </div>

            <?php if (!empty($d['cpu']) || !empty($d['ram_gb']) || !empty($d['ssd_capacity']) || !empty($d['gpu'])): ?>
            <div class="device-card-chips">
                <?php if (!empty($d['cpu'])): ?>
                    <span class="badge bg-light text-dark border fw-normal"><?= e($d['cpu']) ?></span>
                <?php endif; ?>
                <?php if (!empty($d['ram_gb'])): ?>
                    <span class="badge bg-light text-dark border fw-normal">RAM <?= e($d['ram_gb']) ?>GB</span>
                <?php endif; ?>
                <?php if (!empty($d['ssd_capacity'])): ?>
                    <span class="badge bg-light text-dark border fw-normal">SSD <?= e($d['ssd_capacity']) ?></span>
                <?php endif; ?>
                <?php if (!empty($d['gpu'])): ?>
                    <span class="badge bg-light text-dark border fw-normal">GPU <?= e($d['gpu']) ?></span>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <div class="device-card-holder">
                <?php if (!empty($d['employee_name'])): ?>
                    <strong><i class="bi bi-person me-1"></i><?= e($d['employee_name']) ?></strong>
                    <span><?= e($d['department_name'] ?: 'Chưa rõ phòng ban') ?></span>
                    <?php if ($d['is_temporary']): ?>
                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle align-self-start mt-1">
                            <i class="bi bi-clock me-1"></i>Mượn tạm đến <?= formatDate($d['expected_return_date']) ?>
                        </span>
                    <?php endif; ?>
                <?php else: ?>
                    <strong><i class="bi bi-house-door me-1"></i>Đang trong kho</strong>
                    <span>Sẵn sàng cấp phát</span>
                <?php endif; ?>
            </div>

            <div class="device-card-foot">
                <span class="text-muted" style="font-size: .72rem;">
                    <i class="bi bi-shield-check me-1"></i>
                    <?= !empty($d['warranty_expiry']) ? 'BH đến ' . formatDate($d['warranty_expiry']) : 'Chưa có bảo hành' ?>
                </span>
                <div class="device-card-actions">
                    <a href="<?= url('devices/' . $d['id'] . '?' . http_build_query(['return_to' => $returnTo])) ?>" class="btn btn-outline-secondary" title="Xem chi tiết">
                        <i class="bi bi-eye"></i>
                    </a>
                    <?php if (Auth::hasPermission('devices.update')): ?>
                    <a href="<?= url('devices/' . $d['id'] . '/edit?' . http_build_query(['return_to' => $returnTo])) ?>" class="btn btn-outline-primary" title="Sửa thông tin">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </article>
        <?php endforeach; ?>
    </div>

    <?php if ($totalPages > 1): ?>
    <div class="card mt-4">
        <div class="card-body d-flex justify-content-between align-items-center py-3 flex-wrap gap-2">
            <small class="text-muted">Trang <?= $page ?> / <?= $totalPages ?> &bull; <?= number_format($totalDevices) ?> thiết bị</small>
            <nav>
                <ul class="pagination pagination-sm mb-0">
                    <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                        <a class="page-link" href="<?= url('devices?' . http_build_query(array_merge($filters, ['page' => max(1, $page - 1)]))) ?>">Trước</a>
                    </li>
                    <?php foreach ($paginationLinks($page, $totalPages) as $link): ?>
                        <?php if ($link['type'] === 'gap'): ?>
                        <li class="page-item disabled"><span class="page-link border-0 bg-transparent">…</span></li>
                        <?php else: ?>
                        <li class="page-item <?= ($page == $link['number']) ? 'active' : '' ?>">
                            <a class="page-link" href="<?= url('devices?' . http_build_query(array_merge($filters, ['page' => $link['number']]))) ?>"><?= $link['number'] ?></a>
                        </li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                    <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">
                        <a class="page-link" href="<?= url('devices?' . http_build_query(array_merge($filters, ['page' => min($totalPages, $page + 1)]))) ?>">Sau</a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
    <?php endif; ?>
    <?php endif; ?>
</section>
