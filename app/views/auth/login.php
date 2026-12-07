<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - <?= APP_NAME ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --ink: #0f172a;
            --paper: #f2f5fa;
            --accent: #2563eb;
            --accent-dark: #1d4ed8;
            --warm: #d97706;
            --line: #e2e8f0;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Be Vietnam Pro', 'Segoe UI', system-ui, sans-serif;
            color: var(--ink);
            background: var(--paper);
            display: grid;
            grid-template-columns: 1.08fr 1fr;
        }

        /* ---------- LEFT: editorial panel ---------- */
        .login-brand {
            position: relative;
            overflow: hidden;
            padding: 42px 52px 38px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            color: #eff6ff;
            background:
                radial-gradient(760px 380px at 100% 0%, rgba(37, 99, 235, .5), transparent 65%),
                radial-gradient(520px 320px at 0% 100%, rgba(96, 165, 250, .22), transparent 60%),
                linear-gradient(150deg, #0d2342 0%, #0a1b33 55%, #081527 100%);
        }
        .login-brand::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255, 255, 255, .05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, .05) 1px, transparent 1px);
            background-size: 52px 52px;
            mask-image: radial-gradient(700px 500px at 20% 30%, #000 0%, transparent 78%);
            -webkit-mask-image: radial-gradient(700px 500px at 20% 30%, #000 0%, transparent 78%);
            pointer-events: none;
        }
        .brand-lockup {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .brand-lockup .plate {
            background: #fff;
            border-radius: 10px;
            padding: 7px 11px;
            display: inline-flex;
        }
        .brand-lockup .plate img { height: 26px; width: auto; display: block; }
        .brand-lockup span {
            font-size: .62rem;
            font-weight: 700;
            letter-spacing: .22em;
            text-transform: uppercase;
            color: #7d90ad;
        }
        .brand-copy { position: relative; z-index: 1; max-width: 30ch; }
        .brand-copy .kicker {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: .64rem;
            font-weight: 700;
            letter-spacing: .2em;
            text-transform: uppercase;
            color: #93c5fd;
            margin-bottom: 18px;
        }
        .brand-copy h1 {
            font-size: clamp(2.1rem, 3.4vw, 3rem);
            line-height: 1.08;
            font-weight: 800;
            letter-spacing: -.035em;
            margin: 0 0 16px;
            color: #f7faf7;
        }
        .brand-copy h1 em {
            font-style: normal;
            color: #93c5fd;
        }
        .brand-copy p {
            font-size: .88rem;
            line-height: 1.6;
            color: #b5c6dd;
            margin: 0 0 26px;
        }
        .brand-points {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            gap: 0;
            border-top: 1px solid rgba(255, 255, 255, .12);
        }
        .brand-points li {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 0;
            border-bottom: 1px solid rgba(255, 255, 255, .09);
            font-size: .82rem;
            color: #dbe7f6;
        }
        .brand-points li i {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, .08);
            color: #93c5fd;
            font-size: .85rem;
            flex-shrink: 0;
        }
        .brand-points li b { font-weight: 700; color: #fff; }

        /* ---------- RIGHT: login ledger ---------- */
        .login-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 48px 40px;
            background:
                radial-gradient(700px 400px at 100% 100%, rgba(37, 99, 235, .07), transparent 60%),
                var(--paper);
        }
        .login-card {
            width: 100%;
            max-width: 400px;
        }
        .login-card .topline {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-bottom: 16px;
            margin-bottom: 30px;
            border-bottom: 1px solid var(--line);
            font-size: .64rem;
            font-weight: 700;
            letter-spacing: .18em;
            text-transform: uppercase;
            color: #7c899b;
        }
        .login-card .topline .dot {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: var(--accent-dark);
        }
        .login-card .topline .dot::before {
            content: '';
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--accent);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, .14);
        }
        .login-card h2 {
            font-size: 1.7rem;
            font-weight: 800;
            letter-spacing: -.03em;
            margin: 0 0 6px;
        }
        .login-card .lead {
            font-size: .85rem;
            color: #64748b;
            margin: 0 0 26px;
        }
        .field { margin-bottom: 22px; }
        .field label {
            display: block;
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: #475569;
            margin-bottom: 7px;
        }
        .field-line {
            display: flex;
            align-items: center;
            gap: 10px;
            border-bottom: 1.5px solid var(--line);
            transition: border-color .18s ease;
        }
        .field-line:focus-within { border-color: var(--accent); }
        .field-line i {
            color: #94a3b8;
            font-size: .95rem;
            width: 20px;
            text-align: center;
        }
        .field-line:focus-within i { color: var(--accent); }
        .field-line input {
            flex: 1;
            border: 0;
            outline: 0;
            background: transparent;
            padding: 9px 0 11px;
            font-size: .95rem;
            font-family: inherit;
            color: var(--ink);
        }
        .field-line input::placeholder { color: #9aa7ba; }
        .field-line .reveal {
            border: 0;
            background: transparent;
            color: #94a3b8;
            padding: 4px;
            line-height: 1;
        }
        .field-line .reveal:hover { color: var(--accent); }
        .enter-btn {
            width: 100%;
            border: 0;
            border-radius: 11px;
            padding: .82rem 1rem;
            font-family: inherit;
            font-size: .86rem;
            font-weight: 700;
            letter-spacing: .02em;
            color: #eff6ff;
            background: var(--accent);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 14px 28px -18px rgba(37, 99, 235, .85);
            transition: background .18s ease, transform .18s ease, box-shadow .18s ease;
        }
        .enter-btn:hover {
            background: var(--accent-dark);
            transform: translateY(-1px);
            box-shadow: 0 18px 32px -18px rgba(29, 78, 216, .9);
        }
        .login-note {
            margin-top: 26px;
            padding-top: 16px;
            border-top: 1px solid var(--line);
            font-size: .72rem;
            color: #7c899b;
            display: flex;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
        }
        .login-note strong { color: #475569; }

        @media (max-width: 900px) {
            body { grid-template-columns: 1fr; }
            .login-brand {
                padding: 22px 24px;
                min-height: 0;
            }
            .brand-copy, .brand-points, .login-brand > div:last-child { display: none; }
            .login-panel { padding: 34px 22px 48px; }
            .login-card { max-width: 430px; }
        }
    </style>
</head>
<body>

<aside class="login-brand">
    <div class="brand-lockup">
        <span class="plate"><img src="<?= e(asset('img/everland-1668155348.png')) ?>" alt="Everland Group"></span>
        <span>Asset Desk</span>
    </div>

    <div class="brand-copy">
        <span class="kicker"><i class="bi bi-broadcast"></i>Hệ thống nội bộ Everland</span>
        <h1>Mọi thiết bị.<br><em>Một nơi</em> kiểm soát.</h1>
        <p>Từ lúc nhập kho đến khi bàn giao cho nhân viên, toàn bộ vòng đời tài sản CNTT được ghi nhận rõ ràng và liên tục.</p>
        <ul class="brand-points">
            <li><i class="bi bi-hdd-stack"></i><span><b>Hồ sơ thiết bị</b> đầy đủ cấu hình, bảo hành, tình trạng</span></li>
            <li><i class="bi bi-arrow-left-right"></i><span><b>Cấp phát &amp; thu hồi</b> chính xác đến từng nhân viên</span></li>
            <li><i class="bi bi-file-earmark-text"></i><span><b>Biên bản bàn giao</b> in sẵn theo mẫu Everland</span></li>
        </ul>
    </div>

    <div style="position:relative;z-index:1;font-size:.64rem;letter-spacing:.14em;text-transform:uppercase;color:#6f84a6;">
        &copy; <?= date('Y') ?> Everland Group
    </div>
</aside>

<main class="login-panel">
    <div class="login-card">
        <div class="topline">
            <span>Đăng nhập nội bộ</span>
            <span class="dot">Online</span>
        </div>

        <h2>Chào mừng trở lại</h2>
        <p class="lead">Sử dụng tài khoản được cấp để tiếp tục phiên làm việc.</p>

        <?php require __DIR__ . '/../layouts/alert.php'; ?>

        <form action="<?= url('login') ?>" method="POST">
            <?= csrf_field() ?>

            <div class="field">
                <label for="loginUsername">Tên đăng nhập</label>
                <div class="field-line">
                    <i class="bi bi-person"></i>
                    <input type="text" id="loginUsername" name="username" placeholder="Tên tài khoản của bạn" required autofocus autocomplete="username">
                </div>
            </div>

            <div class="field">
                <label for="loginPassword">Mật khẩu</label>
                <div class="field-line">
                    <i class="bi bi-lock"></i>
                    <input type="password" id="loginPassword" name="password" placeholder="••••••••" required autocomplete="current-password">
                    <button type="button" class="reveal" id="togglePassword" aria-label="Hiện/ẩn mật khẩu">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="enter-btn">
                <i class="bi bi-arrow-right-circle"></i> Vào hệ thống
            </button>
        </form>

        <div class="login-note">
            <span><strong>Bảo mật:</strong> phiên đăng nhập được mã hóa</span>
            <span><?= e(APP_VERSION) ?></span>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('togglePassword').addEventListener('click', function () {
    const input = document.getElementById('loginPassword');
    const icon = this.querySelector('i');
    const show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    icon.className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
});
</script>
</body>
</html>
