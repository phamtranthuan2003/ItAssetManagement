<div class="page-head">
    <div>
        <h4 class="fw-bold mb-1"><i class="bi bi-people me-2 text-primary"></i>Quản lý Tài khoản hệ thống</h4>
        <div class="subtitle">Tạo tài khoản và gán vai trò đã cấu hình trong phần quản lý vai trò.</div>
    </div>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createUserModal">
        <i class="bi bi-person-plus me-1"></i> Tạo tài khoản mới
    </button>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 50px;">ID</th>
                    <th>Tên đăng nhập</th>
                    <th>Họ và tên</th>
                    <th>Email</th>
                    <th>Vai trò / Quyền hạn</th>
                    <th>Trạng thái</th>
                    <th>Ngày tạo</th>
                    <th class="text-end" style="width: 150px;">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                <tr>
                    <td><?= $u['id'] ?></td>
                    <td><strong class="font-monospace text-primary">@<?= e($u['username']) ?></strong></td>
                    <td><strong><?= e($u['fullname']) ?></strong></td>
                    <td><?= e($u['email'] ?? '—') ?></td>
                    <td>
                        <span class="badge <?= (int)$u['id'] === 6 ? 'bg-danger' : ($u['role'] === 'admin' ? 'bg-danger' : 'bg-primary') ?>">
                            <?= (int)$u['id'] === 6 ? 'Super Admin' : e($u['role_name'] ?? $u['role']) ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($u['status'] == 1): ?>
                            <span class="badge bg-success">Hoạt động</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">Bị khóa</span>
                        <?php endif; ?>
                    </td>
                    <td><small class="text-muted"><?= formatDate($u['created_at']) ?></small></td>
                    <td class="text-end">
                        <div class="btn-group btn-group-sm">
                            <?php if ((int)$u['id'] !== 6 || Auth::id() === 6): ?>
                            <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editUserModal<?= $u['id'] ?>" title="Sửa">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <?php else: ?>
                            <span class="btn btn-outline-secondary disabled" title="Chỉ Super Admin mới được quản lý tài khoản này">
                                <i class="bi bi-shield-lock"></i>
                            </span>
                            <?php endif; ?>

                            <?php if ((int)$u['id'] !== Auth::id() && (int)$u['id'] !== 6): ?>
                                <?php if ($u['status'] == 1): ?>
                                <button type="button" class="btn btn-outline-warning" data-bs-toggle="modal" data-bs-target="#lockUserModal<?= $u['id'] ?>" title="Khóa tài khoản">
                                    <i class="bi bi-lock"></i>
                                </button>
                                <?php else: ?>
                                <button type="button" class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#unlockUserModal<?= $u['id'] ?>" title="Mở khóa tài khoản">
                                    <i class="bi bi-unlock"></i>
                                </button>
                                <?php endif; ?>
                                <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteUserModal<?= $u['id'] ?>" title="Xóa vĩnh viễn">
                                    <i class="bi bi-trash"></i>
                                </button>
                            <?php endif; ?>
                        </div>

                        <!-- Modal Chỉnh sửa -->
                        <?php if ((int)$u['id'] !== 6 || Auth::id() === 6): ?>
                        <div class="modal fade text-start" id="editUserModal<?= $u['id'] ?>" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <form action="<?= url('users/' . $u['id'] . '/update') ?>" method="POST">
                                        <?= csrf_field() ?>
                                        <div class="modal-header">
                                            <h5 class="modal-title">Cập nhật tài khoản [<?= e($u['username']) ?>]</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Họ và tên <span class="text-danger">*</span></label>
                                                <input type="text" name="fullname" class="form-control" value="<?= e($u['fullname']) ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Email</label>
                                                <input type="email" name="email" class="form-control" value="<?= e($u['email'] ?? '') ?>">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Vai trò phân quyền</label>
                                                <?php if ((int)$u['id'] === 6 || (int)$u['id'] === Auth::id() || ($u['role'] === 'admin' && Auth::id() !== 6)): ?>
                                                <input class="form-control" value="<?= (int)$u['id'] === 6 ? 'Super Admin' : e($u['role_name'] ?? $u['role']) ?>" readonly>
                                                <?php else: ?>
                                                <select name="role" class="form-select">
                                                    <?php foreach ($roles as $role): ?>
                                                    <option value="<?= e($role['code']) ?>" <?= $u['role'] === $role['code'] ? 'selected' : '' ?>><?= e($role['name']) ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <?php endif; ?>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Trạng thái tài khoản</label>
                                                <?php if ((int)$u['id'] === 6): ?>
                                                <input class="form-control" value="Super Admin - luôn hoạt động" readonly>
                                                <?php else: ?>
                                                <select name="status" class="form-select">
                                                    <option value="1" <?= $u['status'] == 1 ? 'selected' : '' ?>>Kích hoạt hoạt động</option>
                                                    <option value="0" <?= $u['status'] == 0 ? 'selected' : '' ?>>Khóa tài khoản</option>
                                                </select>
                                                <?php endif; ?>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Đặt lại mật khẩu mới (Nếu cần)</label>
                                                <input type="password" name="password" class="form-control" placeholder="Để trống nếu không đổi mật khẩu">
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                                            <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <?php if ((int)$u['id'] !== Auth::id() && (int)$u['id'] !== 6): ?>
                        <!-- Modal Khóa tài khoản -->
                        <?php if ($u['status'] == 1): ?>
                        <div class="modal fade text-start" id="lockUserModal<?= $u['id'] ?>" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <form action="<?= url('users/' . $u['id'] . '/toggle-status') ?>" method="POST">
                                        <?= csrf_field() ?>
                                        <div class="modal-header">
                                            <h5 class="modal-title text-warning-emphasis"><i class="bi bi-lock me-2"></i>Khóa tài khoản</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            Khóa tài khoản <strong><?= e($u['username']) ?></strong> (<?= e($u['fullname']) ?>)?
                                            Người dùng sẽ không thể đăng nhập, nhưng dữ liệu và lịch sử thao tác vẫn được giữ nguyên. Bạn có thể mở khóa lại sau.
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                                            <button type="submit" class="btn btn-warning">Khóa tài khoản</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php else: ?>
                        <!-- Modal Mở khóa tài khoản -->
                        <div class="modal fade text-start" id="unlockUserModal<?= $u['id'] ?>" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <form action="<?= url('users/' . $u['id'] . '/toggle-status') ?>" method="POST">
                                        <?= csrf_field() ?>
                                        <div class="modal-header">
                                            <h5 class="modal-title text-success"><i class="bi bi-unlock me-2"></i>Mở khóa tài khoản</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            Mở khóa tài khoản <strong><?= e($u['username']) ?></strong> (<?= e($u['fullname']) ?>)?
                                            Người dùng sẽ có thể đăng nhập lại bình thường.
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                                            <button type="submit" class="btn btn-success">Mở khóa</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- Modal Xóa vĩnh viễn -->
                        <div class="modal fade text-start" id="deleteUserModal<?= $u['id'] ?>" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <form action="<?= url('users/' . $u['id'] . '/delete') ?>" method="POST">
                                        <?= csrf_field() ?>
                                        <div class="modal-header">
                                            <h5 class="modal-title text-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i>Xóa vĩnh viễn tài khoản</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p class="mb-2">
                                                Bạn có chắc chắn muốn <strong>xóa vĩnh viễn</strong> tài khoản
                                                <strong><?= e($u['username']) ?></strong> (<?= e($u['fullname']) ?>)?
                                            </p>
                                            <div class="alert alert-danger py-2 mb-2 small">
                                                <i class="bi bi-info-circle me-1"></i>Hành động này không thể hoàn tác.
                                                Phiếu và lịch sử thao tác đã tạo vẫn được giữ lại, phần người thực hiện sẽ hiển thị "Tài khoản đã xóa".
                                            </div>
                                            <div class="small text-muted">
                                                Nếu chỉ muốn tạm ngưng sử dụng, hãy chọn nút <i class="bi bi-lock"></i> Khóa tài khoản thay vì xóa.
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                                            <button type="submit" class="btn btn-danger">Xóa vĩnh viễn</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Thêm người dùng mới -->
<div class="modal fade" id="createUserModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="<?= url('users/store') ?>" method="POST">
                <?= csrf_field() ?>
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-person-plus me-2 text-primary"></i>Tạo tài khoản mới</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tên đăng nhập <span class="text-danger">*</span></label>
                        <input type="text" name="username" class="form-control" placeholder="VD: nam.th, thukho2..." required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Mật khẩu <span class="text-danger">*</span></label>
                        <input type="password" name="password" class="form-control" placeholder="Tối thiểu 6 ký tự" minlength="6" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Họ và tên <span class="text-danger">*</span></label>
                        <input type="text" name="fullname" class="form-control" placeholder="Họ và tên nhân viên" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="email@company.com">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Vai trò phân quyền</label>
                        <select name="role" class="form-select">
                            <?php foreach ($roles as $role): ?>
                            <option value="<?= e($role['code']) ?>" <?= $role['code'] === 'warehouse' ? 'selected' : '' ?>><?= e($role['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Trạng thái</label>
                        <select name="status" class="form-select">
                            <option value="1" selected>Kích hoạt hoạt động</option>
                            <option value="0">Khóa tài khoản</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary">Tạo tài khoản</button>
                </div>
            </form>
        </div>
    </div>
</div>
