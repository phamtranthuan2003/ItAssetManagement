<div class="page-head">
    <div>
        <h4 class="fw-bold mb-1"><i class="bi bi-plus-circle me-2 text-primary"></i>Nhập thiết bị mới</h4>
        <div class="subtitle">Khai báo cấu hình và đưa thiết bị vào kho để sẵn sàng cấp phát.</div>
    </div>
    <a href="<?= url('devices') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Danh sách thiết bị
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-info-circle me-2 text-primary"></i>Thông tin thiết bị mới
            </div>
            <div class="card-body p-4">
                <form action="<?= url('devices/store') ?>" method="POST">
                    <?= csrf_field() ?>

                    <!-- 1. THÔNG TIN CHUNG -->
                    <h6 class="text-primary fw-bold text-uppercase mb-3 pb-2 border-bottom">
                        <i class="bi bi-info-circle me-1"></i> 1. Thông tin chung
                    </h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">STT</label>
                            <input type="text" class="form-control fw-semibold" value="<?= (int)$nextDeviceId ?>" readonly>
                            <div class="form-text small">STT được cấp tự động khi lưu; thiết bị mới đứng đầu danh sách.</div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Loại thiết bị <span class="text-danger">*</span></label>
                            <select name="type" id="deviceTypeSelect" class="form-select" required autofocus>
                                <option value="" disabled selected>-- Chọn loại thiết bị --</option>
                                <option value="PC">PC</option>
                                <option value="Màn hình">Màn hình</option>
                                <option value="Laptop">Laptop</option>
                                <option value="Khác">Khác</option>
                            </select>
                            <div class="form-text small">Màn hình nhập như một thiết bị độc lập để có thể cấp phát, thu hồi và thay thế riêng.</div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Hãng sản xuất</label>
                            <input type="text" name="brand" class="form-control" placeholder="Không bắt buộc">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tên / Model</label>
                            <input type="text" name="model" class="form-control" placeholder="Không bắt buộc">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Số Serial Number</label>
                            <input type="text" name="serial_number" class="form-control" placeholder="Số Serial in trên thân máy hoặc đáy máy">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Ngày nhập kho</label>
                            <input type="date" name="import_date" class="form-control" value="<?= date('Y-m-d') ?>">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Ngày hết hạn bảo hành</label>
                            <input type="date" name="warranty_expiry" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Tình trạng nhập <span class="text-danger">*</span></label>
                            <select name="condition_state" class="form-select">
                                <option value="new" selected>Mới 100% nguyên seal</option>
                                <option value="used">Đã qua sử dụng (Tốt)</option>
                                <option value="broken">Hỏng hóc / Cần kiểm tra</option>
                                <option value="under_warranty">Đang trong thời hạn bảo hành</option>
                            </select>
                        </div>
                    </div>

                    <!-- 2. CẤU HÌNH PHẦN CỨNG CHI TIẾT -->
                    <h6 class="text-primary fw-bold text-uppercase mb-3 pb-2 border-bottom" id="specSectionTitle">
                        <i class="bi bi-cpu me-1"></i> 2. Thông số kỹ thuật (không bắt buộc)
                    </h6>
                    <div class="alert alert-info py-2 small d-none" id="monitorHint">
                        <i class="bi bi-display me-1"></i>
                        Đang nhập <strong>màn hình độc lập</strong>. Chỉ cần hãng, model và kích thước; màn hình sẽ có thể được cấp phát hoặc thu hồi riêng.
                    </div>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6" data-spec-hardware>
                            <label class="form-label fw-semibold">Bộ vi xử lý (CPU)</label>
                            <input type="text" name="cpu" class="form-control" placeholder="Không bắt buộc">
                        </div>

                        <div class="col-md-6" data-spec-hardware>
                            <label class="form-label fw-semibold">Mainboard (Bo mạch chủ)</label>
                            <input type="text" name="mainboard" class="form-control" placeholder="VD: ASUS B660M, MSI B550M, Dell Proprietary...">
                        </div>

                        <div class="col-md-6" id="fieldScreenSize">
                            <label class="form-label fw-semibold" id="screenSizeLabel">Màn hình tích hợp (nếu có)</label>
                            <input type="text" name="screen_size" class="form-control" placeholder="VD: 14 inch Full HD IPS 300 nits">
                        </div>

                        <div class="col-12" data-monitor-spec>
                            <div class="form-check">
                                <input type="checkbox" name="has_monitors" id="hasMonitors" class="form-check-input" value="1">
                                <label class="form-check-label fw-semibold" for="hasMonitors">Có kèm màn hình rời</label>
                            </div>
                            <div class="form-text">Thông tin bên dưới chỉ mô tả cấu hình. Muốn cấp phát và theo dõi riêng, hãy nhập màn hình thành thiết bị loại “Màn hình”.</div>
                        </div>
                        <div class="col-12 d-none" id="monitorFields" data-monitor-spec>
                            <div id="monitorList" class="d-flex flex-column gap-3"></div>
                            <button type="button" class="btn btn-outline-primary btn-sm mt-3" id="addMonitor">
                                <i class="bi bi-plus-lg me-1"></i> Thêm màn hình
                            </button>
                            <template id="monitorTemplate">
                                <div class="monitor-row border rounded p-3">
                                    <div class="row g-3 align-items-end">
                                        <div class="col-md-4">
                                            <label class="form-label fw-semibold">Hãng màn hình <span class="text-danger">*</span></label>
                                            <input type="text" data-field="brand" class="form-control" placeholder="VD: Dell, LG, Samsung">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-semibold">Model màn hình</label>
                                            <input type="text" data-field="model" class="form-control" placeholder="Không bắt buộc">
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label fw-semibold">Kích thước (inch) <span class="text-danger">*</span></label>
                                            <input type="number" data-field="size" class="form-control" min="1" max="100" step="0.1" placeholder="VD: 24">
                                        </div>
                                        <div class="col-md-1">
                                            <button type="button" class="btn btn-outline-danger w-100 remove-monitor" aria-label="Xóa màn hình">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <div class="col-md-3" data-spec-hardware>
                            <label class="form-label fw-semibold">Dung lượng RAM (GB)</label>
                            <input type="number" name="ram_gb" class="form-control" min="1" max="512">
                        </div>

                        <div class="col-md-3" data-spec-hardware>
                            <label class="form-label fw-semibold">Loại RAM & Bus</label>
                            <input type="text" name="ram_type" class="form-control" placeholder="VD: DDR4 3200MHz, DDR5 5600MHz">
                        </div>

                        <div class="col-md-3" data-spec-hardware>
                            <label class="form-label fw-semibold">Ổ cứng SSD</label>
                            <input type="text" name="ssd_capacity" class="form-control" placeholder="VD: 256GB NVMe, 512GB PCIe Gen 4">
                        </div>

                        <div class="col-md-3" data-spec-hardware>
                            <label class="form-label fw-semibold">Ổ cứng HDD phụ (nếu có)</label>
                            <input type="text" name="hdd_capacity" class="form-control" placeholder="VD: 1TB 7200RPM hoặc để trống">
                        </div>

                        <div class="col-md-6" data-spec-hardware>
                            <label class="form-label fw-semibold">Card đồ họa (GPU)</label>
                            <input type="text" name="gpu" class="form-control" placeholder="VD: NVIDIA RTX 3060 12GB hoặc Intel Iris Xe Onboard">
                        </div>

                        <div class="col-md-6" data-spec-hardware>
                            <label class="form-label fw-semibold">Ghi chú cấu hình khác</label>
                            <input type="text" name="spec_notes" class="form-control" placeholder="Bàn phím LED, bảo mật vân tay, nguồn máy, vỏ case...">
                        </div>
                    </div>

                    <!-- 3. GHI CHÚ NHẬP KHO -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Ghi chú nhập kho bổ sung</label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="Ghi chú về nguồn gốc nhập, nhà cung cấp, phụ kiện ban đầu..."></textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2 border-top pt-3">
                        <a href="<?= url('devices') ?>" class="btn btn-secondary px-4">Hủy</a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-save me-1"></i> Lưu thiết bị vào kho
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const hasMonitors = document.getElementById('hasMonitors');
        const monitorFields = document.getElementById('monitorFields');
        const monitorList = document.getElementById('monitorList');
        const monitorTemplate = document.getElementById('monitorTemplate');

        function addMonitor(values = {}) {
            const row = monitorTemplate.content.firstElementChild.cloneNode(true);
            const index = monitorList.children.length;
            row.querySelectorAll('[data-field]').forEach((input) => {
                const field = input.dataset.field;
                input.name = `monitors[${index}][${field}]`;
                input.value = values[field] || '';
            });
            row.querySelector('.remove-monitor').addEventListener('click', () => {
                row.remove();
                if (monitorList.children.length === 0) {
                    hasMonitors.checked = false;
                    toggleMonitorFields();
                } else {
                    renumberMonitors();
                }
            });
            monitorList.appendChild(row);
            toggleMonitorFields();
        }

        function renumberMonitors() {
            monitorList.querySelectorAll('.monitor-row').forEach((row, index) => {
                row.querySelectorAll('[data-field]').forEach((input) => {
                    input.name = `monitors[${index}][${input.dataset.field}]`;
                });
            });
        }

        function toggleMonitorFields() {
            const enabled = hasMonitors.checked;
            monitorFields.classList.toggle('d-none', !enabled);
            monitorList.querySelectorAll('[data-field]').forEach((input) => {
                input.disabled = !enabled;
                input.required = enabled && (input.dataset.field === 'brand' || input.dataset.field === 'size');
            });
            if (enabled && monitorList.children.length === 0) {
                addMonitor();
            }
        }

        hasMonitors.addEventListener('change', toggleMonitorFields);
        document.getElementById('addMonitor').addEventListener('click', () => addMonitor());
        toggleMonitorFields();
    </script>
</div>
