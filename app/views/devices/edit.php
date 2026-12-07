<?php
$currentType = trim((string)$device['type']);
$selectedType = '';
foreach (['PC', 'Màn hình', 'Laptop', 'Khác'] as $canonicalType) {
    if (mb_strtolower($canonicalType) === mb_strtolower($currentType)) {
        $selectedType = $canonicalType;
        break;
    }
}
if ($selectedType === '' && Device::isPcType($currentType)) {
    $selectedType = 'PC';
}
if ($selectedType === '' && Device::isMonitorType($currentType)) {
    $selectedType = 'Màn hình';
}
$isLegacyType = $selectedType === '' && $currentType !== '';
?>
<div class="page-head">
    <div>
        <h4 class="fw-bold mb-1"><i class="bi bi-pencil-square me-2 text-primary"></i>Chỉnh sửa thiết bị #<?= (int)$device['id'] ?></h4>
        <div class="subtitle"><?= e($device['type']) ?> &bull; <?= e($device['brand']) ?> <?= e($device['model']) ?></div>
    </div>
    <a href="<?= url('devices/' . $device['id'] . '?' . http_build_query(['return_to' => $returnTo])) ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Về chi tiết thiết bị
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-pencil-square me-2 text-primary"></i>Thông tin thiết bị #<?= (int)$device['id'] ?>
            </div>
            <div class="card-body p-4">
                <form action="<?= url('devices/' . $device['id'] . '/update') ?>" method="POST">
                    <?= csrf_field() ?>
                    <input type="hidden" name="return_to" value="<?= e($returnTo) ?>">

                    <!-- 1. THÔNG TIN CHUNG -->
                    <h6 class="text-primary fw-bold text-uppercase mb-3 pb-2 border-bottom">
                        <i class="bi bi-info-circle me-1"></i> 1. Thông tin chung
                    </h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">STT</label>
                            <input type="text" class="form-control" value="<?= (int)$device['id'] ?>" readonly>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Loại thiết bị <span class="text-danger">*</span></label>
                            <select name="type" id="deviceTypeSelect" class="form-select" required>
                                <option value="" disabled <?= $selectedType === '' && !$isLegacyType ? 'selected' : '' ?>>-- Chọn loại thiết bị --</option>
                                <?php if ($isLegacyType): ?>
                                <option value="<?= e($currentType) ?>" selected><?= e($currentType) ?> (giữ nguyên)</option>
                                <?php endif; ?>
                                <option value="PC" <?= $selectedType === 'PC' ? 'selected' : '' ?>>PC</option>
                                <option value="Màn hình" <?= $selectedType === 'Màn hình' ? 'selected' : '' ?>>Màn hình</option>
                                <option value="Laptop" <?= $selectedType === 'Laptop' ? 'selected' : '' ?>>Laptop</option>
                                <option value="Khác" <?= $selectedType === 'Khác' ? 'selected' : '' ?>>Khác</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Hãng sản xuất</label>
                            <input type="text" name="brand" class="form-control" value="<?= e($device['brand']) ?>">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tên / Model</label>
                            <input type="text" name="model" class="form-control" value="<?= e($device['model']) ?>">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Số Serial Number</label>
                            <input type="text" name="serial_number" class="form-control" value="<?= e($device['serial_number'] ?? '') ?>">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Ngày nhập kho</label>
                            <input type="date" name="import_date" class="form-control" value="<?= e($device['import_date']) ?>">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Hạn bảo hành</label>
                            <input type="date" name="warranty_expiry" class="form-control" value="<?= e($device['warranty_expiry'] ?? '') ?>">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Tình trạng máy <span class="text-danger">*</span></label>
                            <select name="condition_state" class="form-select">
                                <option value="new" <?= $device['condition_state'] === 'new' ? 'selected' : '' ?>>Mới 100%</option>
                                <option value="used" <?= $device['condition_state'] === 'used' ? 'selected' : '' ?>>Đang dùng tốt</option>
                                <option value="broken" <?= $device['condition_state'] === 'broken' ? 'selected' : '' ?>>Hỏng hóc</option>
                                <option value="under_warranty" <?= $device['condition_state'] === 'under_warranty' ? 'selected' : '' ?>>Đang bảo hành</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Trạng thái kho <span class="text-danger">*</span></label>
                            <select name="status" class="form-select">
                                <option value="in_stock" <?= $device['status'] === 'in_stock' ? 'selected' : '' ?>>Trong kho</option>
                                <option value="allocated" <?= $device['status'] === 'allocated' ? 'selected' : '' ?>>Đang cấp phát</option>
                                <option value="maintenance" <?= $device['status'] === 'maintenance' ? 'selected' : '' ?>>Bảo trì</option>
                                <option value="liquidated" <?= $device['status'] === 'liquidated' ? 'selected' : '' ?>>Thanh lý</option>
                            </select>
                        </div>
                    </div>

                    <!-- 2. CẤU HÌNH PHẦN CỨNG CHI TIẾT -->
                    <h6 class="text-primary fw-bold text-uppercase mb-3 pb-2 border-bottom">
                        <i class="bi bi-cpu me-1"></i> 2. Thông số kỹ thuật (không bắt buộc)
                    </h6>
                    <div class="alert alert-info py-2 small d-none" id="monitorHint">
                        <i class="bi bi-display me-1"></i>
                        Đang là <strong>màn hình độc lập</strong>. Chỉ cần hãng, model và kích thước; màn hình được cấp phát hoặc thu hồi riêng.
                    </div>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6" data-spec-hardware>
                            <label class="form-label fw-semibold">Bộ vi xử lý (CPU)</label>
                            <input type="text" name="cpu" class="form-control" value="<?= e($device['cpu'] ?? '') ?>">
                        </div>

                        <div class="col-md-6" id="fieldMainboard" data-spec-hardware>
                            <label class="form-label fw-semibold">Mainboard (Bo mạch chủ)</label>
                            <input type="text" name="mainboard" class="form-control" value="<?= e($device['mainboard'] ?? '') ?>">
                        </div>

                        <div class="col-md-3" data-spec-hardware>
                            <label class="form-label fw-semibold">Dung lượng RAM (GB)</label>
                            <input type="number" name="ram_gb" class="form-control" value="<?= e($device['ram_gb'] ?? '') ?>" min="1" max="512">
                        </div>

                        <div class="col-md-3" data-spec-hardware>
                            <label class="form-label fw-semibold">Loại RAM & Bus</label>
                            <input type="text" name="ram_type" class="form-control" value="<?= e($device['ram_type'] ?? '') ?>">
                        </div>

                        <div class="col-md-3" data-spec-hardware>
                            <label class="form-label fw-semibold">Ổ cứng SSD</label>
                            <input type="text" name="ssd_capacity" class="form-control" value="<?= e($device['ssd_capacity'] ?? '') ?>">
                        </div>

                        <div class="col-md-3" data-spec-hardware>
                            <label class="form-label fw-semibold">Ổ cứng HDD phụ</label>
                            <input type="text" name="hdd_capacity" class="form-control" value="<?= e($device['hdd_capacity'] ?? '') ?>">
                        </div>

                        <div class="col-md-6" data-spec-hardware>
                            <label class="form-label fw-semibold">Card đồ họa (GPU)</label>
                            <input type="text" name="gpu" class="form-control" value="<?= e($device['gpu'] ?? '') ?>">
                        </div>

                        <div class="col-md-6" data-spec-hardware>
                            <label class="form-label fw-semibold">Ghi chú cấu hình khác</label>
                            <input type="text" name="spec_notes" class="form-control" value="<?= e($device['spec_notes'] ?? '') ?>">
                        </div>
                    </div>

                    <!-- 3. GHI CHÚ BỔ SUNG -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Ghi chú bổ sung</label>
                        <textarea name="notes" class="form-control" rows="2"><?= e($device['notes'] ?? '') ?></textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2 border-top pt-3">
                        <a href="<?= url('devices/' . $device['id']) ?>" class="btn btn-secondary px-4">Hủy</a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check-lg me-1"></i> Cập nhật thay đổi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
