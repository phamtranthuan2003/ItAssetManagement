<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Quản lý thiết bị kho') ?> - <?= APP_NAME ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Custom Style -->
    <link rel="stylesheet" href="<?= asset('css/style.css?v=8') ?>">
</head>
<body>
<?php
$currentUser = Auth::user();
$userInitials = '';
if (!empty($currentUser['fullname'])) {
    foreach (preg_split('/\s+/', trim($currentUser['fullname'])) as $word) {
        if ($word !== '') {
            $userInitials .= mb_strtoupper(mb_substr($word, 0, 1));
        }
    }
    $userInitials = mb_substr($userInitials, 0, 2);
}
$userInitials = $userInitials ?: 'U';
$reqUri = $_SERVER['REQUEST_URI'] ?? '';
$isActive = static function (string $segment) use ($reqUri): string {
    return preg_match('#/' . preg_quote($segment, '#') . '(?:[/?]|$)#', $reqUri) ? 'active' : '';
};
$isTicketsPage = (bool)preg_match('#/tickets(?:[/?]|$)#', $reqUri);
$homeUrl = url(Auth::hasPermission('dashboard.view') ? 'dashboard' : Auth::landingPath());
?>

<!-- SIDEBAR -->
<aside class="app-sidebar" id="appSidebar" aria-label="Điều hướng chính">
    <div class="sidebar-brand">
        <a href="<?= $homeUrl ?>" class="sidebar-logo">
            <span class="brand-plate"><img src="<?= e(asset('img/everland-1668155348.png')) ?>" alt="Everland Group"></span>
            <span class="sidebar-logo-text">
                <strong>Asset Desk</strong>
                <small>Everland Group</small>
            </span>
        </a>
        <button type="button" class="sidebar-close" id="navClose" aria-label="Đóng menu"><i class="bi bi-x-lg"></i></button>
    </div>

    <nav class="sidebar-nav">
        <?php if (Auth::hasPermission('dashboard.view')): ?>
        <div class="nav-section">Tổng quan</div>
        <a class="side-link <?= $isActive('dashboard') ?>" href="<?= url('dashboard') ?>">
            <i class="bi bi-grid-1x2"></i><span>Tổng quan</span>
        </a>
        <?php endif; ?>

        <?php if (Auth::hasPermission('devices.view') || Auth::hasPermission('tickets.view') || Auth::hasPermission('maintenance.view')): ?>
        <div class="nav-section">Kho thiết bị</div>
        <?php if (Auth::hasPermission('devices.view')): ?>
        <a class="side-link <?= $isActive('devices') ?>" href="<?= url('devices') ?>">
            <i class="bi bi-hdd-stack"></i><span>Thiết bị</span>
        </a>
        <?php endif; ?>
        <?php if (Auth::hasPermission('tickets.view')): ?>
        <a class="side-link <?= $isTicketsPage ? 'active' : '' ?>" href="<?= url('tickets') ?>">
            <i class="bi bi-clipboard-check"></i><span>Phiếu cấp phát</span>
        </a>
        <?php endif; ?>
        <?php if (Auth::hasPermission('maintenance.view')): ?>
        <a class="side-link <?= $isActive('maintenance') ?>" href="<?= url('maintenance') ?>">
            <i class="bi bi-tools"></i><span>Bảo trì</span>
        </a>
        <?php endif; ?>
        <?php endif; ?>

        <?php if (Auth::hasPermission('departments.view') || Auth::hasPermission('employees.view')): ?>
        <div class="nav-section">Danh mục</div>
        <?php if (Auth::hasPermission('departments.view')): ?>
        <a class="side-link <?= $isActive('departments') ?>" href="<?= url('departments') ?>">
            <i class="bi bi-buildings"></i><span>Phòng ban</span>
        </a>
        <?php endif; ?>
        <?php if (Auth::hasPermission('employees.view')): ?>
        <a class="side-link <?= $isActive('employees') ?>" href="<?= url('employees') ?>">
            <i class="bi bi-people"></i><span>Nhân viên</span>
        </a>
        <?php endif; ?>
        <?php endif; ?>

        <?php if (Auth::hasPermission('reports.view')): ?>
        <div class="nav-section">Phân tích</div>
        <a class="side-link <?= $isActive('reports') ?>" href="<?= url('reports') ?>">
            <i class="bi bi-bar-chart-line"></i><span>Báo cáo</span>
        </a>
        <?php endif; ?>

        <?php if (Auth::hasPermission('users.manage') || Auth::hasPermission('roles.manage')): ?>
        <div class="nav-section">Quản trị</div>
        <?php if (Auth::hasPermission('users.manage')): ?>
        <a class="side-link <?= $isActive('users') ?>" href="<?= url('users') ?>">
            <i class="bi bi-person-gear"></i><span>Tài khoản</span>
        </a>
        <?php endif; ?>
        <?php if (Auth::hasPermission('roles.manage')): ?>
        <a class="side-link <?= $isActive('roles') ?>" href="<?= url('roles') ?>">
            <i class="bi bi-shield-check"></i><span>Vai trò &amp; quyền</span>
        </a>
        <?php endif; ?>
        <?php endif; ?>
    </nav>

    <div class="sidebar-foot">
        <div class="sidebar-user">
            <a href="<?= url('profile') ?>" class="sidebar-user-link">
                <span class="avatar"><?= e($userInitials) ?></span>
                <span class="sidebar-user-info">
                    <strong><?= e($currentUser['fullname'] ?? 'Người dùng') ?></strong>
                    <small><?= e($currentUser['role_name'] ?? $currentUser['role'] ?? '') ?></small>
                </span>
            </a>
            <a href="<?= url('logout') ?>" class="sidebar-logout" title="Đăng xuất" aria-label="Đăng xuất">
                <i class="bi bi-box-arrow-right"></i>
            </a>
        </div>
        <div class="sidebar-meta">
            <span>Hệ thống nội bộ</span>
            <span>v3.0</span>
        </div>
    </div>
</aside>
<div class="nav-scrim" id="navScrim"></div>

<!-- MAIN -->
<div class="app-main">
    <header class="topbar">
        <button type="button" class="nav-toggle" id="navToggle" aria-label="Mở menu điều hướng" aria-expanded="false">
            <i class="bi bi-list"></i>
        </button>

        <div class="topbar-title">
            <span class="topbar-crumb">Asset Desk</span>
            <h1><?= e($pageTitle ?? 'Quản lý thiết bị kho') ?></h1>
        </div>

        <div class="topbar-actions">
            <span class="date-chip d-none d-md-inline-flex">
                <i class="bi bi-calendar3"></i><?= date('d/m/Y') ?>
            </span>
            <a href="<?= url('logout') ?>" class="topbar-icon d-lg-none" aria-label="Đăng xuất" title="Đăng xuất">
                <i class="bi bi-box-arrow-right"></i>
            </a>
            <div class="dropdown">
                <button class="user-chip dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="avatar"><?= e($userInitials) ?></span>
                    <span class="user-info d-none d-md-flex">
                        <strong><?= e($currentUser['fullname'] ?? 'Người dùng') ?></strong>
                        <small><?= e($currentUser['role_name'] ?? $currentUser['role'] ?? '') ?></small>
                    </span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li class="dropdown-header"><?= e($currentUser['username'] ?? '') ?></li>
                    <li><a class="dropdown-item" href="<?= url('profile') ?>"><i class="bi bi-person me-2"></i>Hồ sơ &amp; đổi mật khẩu</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="<?= url('logout') ?>"><i class="bi bi-box-arrow-right me-2"></i>Đăng xuất</a></li>
                </ul>
            </div>
        </div>
    </header>

    <main class="content-body">
        <div class="content-inner">
            <?php require __DIR__ . '/alert.php'; ?>
            <?= $content ?>
        </div>
    </main>

    <footer class="page-footer">
        <div class="footer-inner">
            <span>&copy; <?= date('Y') ?> <?= APP_NAME ?></span>
            <span class="footer-meta">Hệ thống quản lý tài sản CNTT &bull; v3.0</span>
        </div>
    </footer>
</div>

<!-- Bootstrap 5 Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- Main Custom JS -->
<script src="<?= asset('js/main.js?v=11') ?>"></script>
<script src="<?= asset('js/employee-department-select.js?v=5') ?>"></script>
<script src="<?= asset('js/filter-controls.js?v=4') ?>"></script>
</body>
</html>
