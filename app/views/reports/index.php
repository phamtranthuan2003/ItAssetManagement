<div class="page-head">
    <div>
        <h4 class="fw-bold mb-1"><i class="bi bi-bar-chart-line me-2 text-primary"></i>Báo cáo &amp; Thống kê</h4>
        <div class="subtitle">Số liệu tổng hợp hiện trạng tài sản PC, Laptop trong toàn công ty.</div>
    </div>
    <a href="<?= url('devices/export') ?>" class="btn btn-outline-success">
        <i class="bi bi-file-earmark-excel me-1"></i> Xuất toàn bộ dữ liệu
    </a>
</div>

<!-- THẺ CHỈ SỐ -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <a href="<?= url('devices') ?>" class="stat-card-link" title="Xem toàn bộ thiết bị">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <div class="stat-icon gradient-primary"><i class="bi bi-boxes"></i></div>
                        <span class="text-muted small">Tổng tài sản thiết bị</span>
                    </div>
                    <h3 class="fw-bold text-dark mb-0"><?= $stats['total'] ?></h3>
                    <div class="small text-muted mt-1">PC: <?= $stats['pc_count'] ?> &bull; Laptop: <?= $stats['laptop_count'] ?></div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-3">
        <a href="<?= url('devices?status=in_stock') ?>" class="stat-card-link" title="Xem thiết bị sẵn sàng trong kho">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <div class="stat-icon gradient-success"><i class="bi bi-check2-circle"></i></div>
                        <span class="text-muted small">Sẵn sàng trong kho</span>
                    </div>
                    <h3 class="fw-bold text-success mb-0"><?= $stats['in_stock'] ?></h3>
                    <div class="small text-muted mt-1"><?= round(($stats['in_stock'] / max(1, $stats['total'])) * 100) ?>% tổng kho</div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-3">
        <a href="<?= url('devices?status=allocated') ?>" class="stat-card-link" title="Xem thiết bị đang khai thác">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <div class="stat-icon gradient-info"><i class="bi bi-person-check"></i></div>
                        <span class="text-muted small">Đang khai thác</span>
                    </div>
                    <h3 class="fw-bold text-primary mb-0"><?= $stats['allocated'] ?></h3>
                    <div class="small text-muted mt-1"><?= round(($stats['allocated'] / max(1, $stats['total'])) * 100) ?>% tổng kho</div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-3">
        <a href="<?= url('devices?status=maintenance') ?>" class="stat-card-link" title="Xem thiết bị đang bảo dưỡng">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <div class="stat-icon gradient-warning"><i class="bi bi-tools"></i></div>
                        <span class="text-muted small">Cần bảo dưỡng / xử lý</span>
                    </div>
                    <h3 class="fw-bold text-warning mb-0"><?= $stats['maintenance'] ?></h3>
                    <div class="small text-muted mt-1">Thanh lý: <?= $stats['liquidated'] ?></div>
                </div>
            </div>
        </a>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- BÁO CÁO PHÂN BỔ PHÒNG BAN -->
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span><i class="bi bi-pie-chart me-2 text-primary"></i>Phân bổ thiết bị theo Phòng Ban</span>
                <a href="<?= url('devices/export?status=allocated') ?>" class="btn btn-sm btn-outline-secondary" title="Xuất CSV thiết bị đang cấp phát">
                    <i class="bi bi-file-earmark-excel me-1"></i> Xuất CSV
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Phòng ban</th>
                            <th class="text-center">Số thiết bị</th>
                            <th class="text-end">Tỷ lệ sử dụng</th>
                            <th class="text-end" style="width: 90px;">Chi tiết</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $totalAlloc = max(1, $stats['allocated']);
                        foreach ($deptStats as $dept): 
                            $ratio = round(($dept['device_count'] / $totalAlloc) * 100);
                        ?>
                        <tr>
                            <td>
                                <a href="<?= url('devices?department_id=' . $dept['department_id']) ?>" class="fw-semibold text-decoration-none text-reset" title="Xem thiết bị của phòng ban">
                                    <?= e($dept['department_name']) ?>
                                </a>
                                <div class="small text-muted font-monospace"><?= e($dept['department_code']) ?></div>
                            </td>
                            <td class="text-center">
                                <a href="<?= url('devices?department_id=' . $dept['department_id']) ?>" class="badge bg-primary text-decoration-none fs-6" title="Xem thiết bị của phòng ban">
                                    <?= $dept['device_count'] ?>
                                </a>
                            </td>
                            <td class="text-end">
                                <div class="d-flex align-items-center justify-content-end gap-2">
                                    <div class="progress flex-grow-1" style="height: 6px; width: 100px;">
                                        <div class="progress-bar bg-primary" style="width: <?= $ratio ?>%"></div>
                                    </div>
                                    <span class="small fw-semibold"><?= $ratio ?>%</span>
                                </div>
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="<?= url('devices?department_id=' . $dept['department_id']) ?>" class="btn btn-outline-secondary" title="Xem thiết bị của phòng ban">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="<?= url('devices/export?department_id=' . $dept['department_id']) ?>" class="btn btn-outline-success" title="Xuất CSV thiết bị của phòng ban">
                                        <i class="bi bi-file-earmark-excel"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- DANH SÁCH CẤP TẠM QUÁ HẠN -->
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
                <span class="text-danger fw-bold"><i class="bi bi-clock-history me-2"></i>Thiết bị mượn tạm QUÁ HẠN</span>
                <div class="d-flex align-items-center gap-2">
                    <a href="<?= url('devices/export?is_overdue=1') ?>" class="btn btn-sm btn-outline-secondary" title="Xuất CSV thiết bị mượn tạm quá hạn">
                        <i class="bi bi-file-earmark-excel me-1"></i> Xuất CSV
                    </a>
                    <span class="badge bg-danger"><?= count($overdueDevices) ?> thiết bị</span>
                </div>
            </div>
            <div class="card-body p-0">
                <?php if (empty($overdueDevices)): ?>
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-check2-circle fs-3 text-success d-block mb-1"></i>
                        Không có thiết bị mượn tạm nào bị quá hạn.
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>STT</th>
                                    <th>Người mượn</th>
                                    <th>Hạn trả</th>
                                    <th class="text-end">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($overdueDevices as $ov): ?>
                                <tr>
                                    <td>
                                        <a href="<?= url('devices/' . $ov['id']) ?>" class="fw-bold text-decoration-none">
                                            <?= (int)$ov['id'] ?>
                                        </a>
                                        <div class="small text-muted"><?= e($ov['model']) ?></div>
                                    </td>
                                    <td>
                                        <strong><?= e($ov['employee_name']) ?></strong>
                                        <div class="small text-muted"><?= e($ov['department_name']) ?></div>
                                    </td>
                                    <td>
                                        <span class="badge bg-danger"><?= formatDate($ov['expected_return_date']) ?></span>
                                    </td>
                                    <td class="text-end">
                                        <?php if (Auth::hasPermission('tickets.create')): ?>
                                        <a href="<?= url('tickets/create?type=revocation&device_id=' . (int)$ov['id']) ?>" class="btn btn-outline-danger btn-sm" title="Lập phiếu thu hồi cho thiết bị này">
                                            <i class="bi bi-box-arrow-in-left me-1"></i> Thu hồi
                                        </a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- THIẾT BỊ SẮP HẾT HẠN BẢO HÀNH (30 NGÀY TỚI) -->
<div class="card">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span class="text-warning-emphasis fw-bold"><i class="bi bi-shield-exclamation me-2 text-warning"></i>Thiết bị sắp hết hạn bảo hành (trong 30 ngày)</span>
        <div class="d-flex align-items-center gap-2">
            <a href="<?= url('devices/export?expiring_warranty=1') ?>" class="btn btn-sm btn-outline-secondary" title="Xuất CSV thiết bị sắp hết hạn bảo hành">
                <i class="bi bi-file-earmark-excel me-1"></i> Xuất CSV
            </a>
            <span class="badge bg-warning text-dark"><?= count($expiringDevices) ?> thiết bị</span>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>STT</th>
                    <th>Loại</th>
                    <th>Thương hiệu & Model</th>
                    <th>Số Serial</th>
                    <th>Ngày hết hạn BH</th>
                    <th>Số ngày còn lại</th>
                    <th>Trạng thái</th>
                    <th class="text-end">Chi tiết</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($expiringDevices)): ?>
                <tr>
                    <td colspan="8" class="text-center py-4 text-muted">
                        Không có thiết bị nào sắp hết hạn bảo hành trong 30 ngày tới.
                    </td>
                </tr>
                <?php else: ?>
                    <?php foreach ($expiringDevices as $ed): ?>
                    <tr>
                        <td>
                            <a href="<?= url('devices/' . $ed['id']) ?>" class="fw-bold text-decoration-none">
                                <?= (int)$ed['id'] ?>
                            </a>
                        </td>
                        <td><?= e($ed['type']) ?></td>
                        <td><strong><?= e($ed['brand']) ?> <?= e($ed['model']) ?></strong></td>
                        <td class="font-monospace"><?= e($ed['serial_number'] ?? '—') ?></td>
                        <td><span class="badge bg-warning text-dark"><?= formatDate($ed['warranty_expiry']) ?></span></td>
                        <td><strong class="text-danger">Còn <?= $ed['days_left'] ?> ngày</strong></td>
                        <td><?= renderStatusBadge($ed['status']) ?></td>
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">
                                <a href="<?= url('devices/' . $ed['id']) ?>" class="btn btn-outline-secondary" title="Xem chi tiết thiết bị">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <?php if (Auth::hasPermission('maintenance.create')): ?>
                                <a href="<?= url('maintenance/create?device_id=' . (int)$ed['id']) ?>" class="btn btn-outline-warning" title="Tạo phiếu bảo trì cho thiết bị này">
                                    <i class="bi bi-tools"></i>
                                </a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
