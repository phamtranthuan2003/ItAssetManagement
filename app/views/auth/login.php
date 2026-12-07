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
            --navy: #061529;
            --blue: #2563eb;
            --blue-dark: #1d4ed8;
            --ink: #0f172a;
            --muted: #64748b;
            --line: #e3eaf4;
            --field: #f4f7fb;
        }
        * { box-sizing: border-box; }
        html, body { height: 100%; }
        body {
            margin: 0;
            font-family: 'Be Vietnam Pro', 'Segoe UI', system-ui, sans-serif;
            color: var(--ink);
            background: #ffffff;
            overflow-x: hidden;
        }

        .shell {
            min-height: 100vh;
            display: grid;
            grid-template-columns: minmax(0, 1.18fr) minmax(420px, .82fr);
        }

        /* ================= LEFT: HERO ================= */
        .hero {
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 40px;
            padding: 44px 58px 34px;
            color: #e9f1fb;
            background:
                radial-gradient(1000px 680px at 8% -12%, rgba(37, 99, 235, .4), transparent 60%),
                radial-gradient(760px 540px at 96% 10%, rgba(14, 165, 233, .22), transparent 58%),
                radial-gradient(900px 700px at 40% 118%, rgba(79, 70, 229, .26), transparent 62%),
                linear-gradient(165deg, #081d38 0%, #061529 55%, #04101f 100%);
        }
        .hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(148, 163, 184, .07) 1px, transparent 1px),
                linear-gradient(90deg, rgba(148, 163, 184, .07) 1px, transparent 1px);
            background-size: 58px 58px;
            mask-image: radial-gradient(860px 640px at 30% 30%, #000 0%, transparent 80%);
            -webkit-mask-image: radial-gradient(860px 640px at 30% 30%, #000 0%, transparent 80%);
            pointer-events: none;
        }
        .hero-orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: .5;
            pointer-events: none;
            animation: drift 22s ease-in-out infinite alternate;
        }
        .hero-orb.a { width: 460px; height: 460px; top: -170px; left: -140px; background: rgba(37, 99, 235, .55); }
        .hero-orb.b { width: 380px; height: 380px; bottom: -160px; right: -80px; background: rgba(56, 189, 248, .3); animation-delay: -9s; }
        @keyframes drift {
            from { transform: translate3d(0, 0, 0) scale(1); }
            to   { transform: translate3d(30px, -24px, 0) scale(1.08); }
        }

        .brand {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: 13px;
        }
        .brand .plate {
            background: #fff;
            border-radius: 10px;
            padding: 7px 11px;
            display: inline-flex;
            box-shadow: 0 12px 28px -16px rgba(2, 8, 23, .9);
        }
        .brand .plate img { height: 25px; width: auto; display: block; }
        .brand .brand-text { display: flex; flex-direction: column; line-height: 1.25; }
        .brand strong {
            font-size: .95rem;
            font-weight: 800;
            color: #f8fafc;
            letter-spacing: -.01em;
        }
        .brand small {
            font-size: .6rem;
            font-weight: 600;
            letter-spacing: .22em;
            text-transform: uppercase;
            color: #7d93b3;
        }

        .hero-main {
            position: relative;
            z-index: 1;
            max-width: 640px;
        }
        .kicker {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 13px;
            border-radius: 999px;
            border: 1px solid rgba(148, 163, 184, .22);
            background: rgba(15, 32, 56, .5);
            font-size: .64rem;
            font-weight: 700;
            letter-spacing: .16em;
            text-transform: uppercase;
            color: #93c5fd;
            margin-bottom: 20px;
        }
        .hero h1 {
            margin: 0 0 16px;
            font-size: clamp(2.2rem, 3.1vw, 3.35rem);
            line-height: 1.06;
            font-weight: 800;
            letter-spacing: -.035em;
            color: #f8fafc;
        }
        .hero h1 em {
            font-style: normal;
            background: linear-gradient(100deg, #7dd3fc, #60a5fa 55%, #a5b4fc);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .hero .sub {
            margin: 0 0 28px;
            max-width: 52ch;
            font-size: .88rem;
            line-height: 1.65;
            color: #b3c4db;
        }

        .bento {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }
        .bento-tile {
            display: flex;
            flex-direction: column;
            gap: 10px;
            padding: 16px 17px;
            border-radius: 16px;
            border: 1px solid rgba(148, 163, 184, .16);
            background: linear-gradient(160deg, rgba(148, 163, 184, .1), rgba(148, 163, 184, .03));
            backdrop-filter: blur(6px);
            transition: border-color .18s ease, transform .18s ease;
        }
        .bento-tile:hover {
            border-color: rgba(96, 165, 250, .35);
            transform: translateY(-2px);
        }
        .bento-tile i {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: .95rem;
            color: #bfdbfe;
            background: rgba(37, 99, 235, .3);
            border: 1px solid rgba(96, 165, 250, .25);
        }
        .bento-tile strong {
            font-size: .82rem;
            font-weight: 700;
            color: #eef4fc;
        }
        .bento-tile span {
            font-size: .73rem;
            line-height: 1.45;
            color: #8fa4c0;
        }

        .hero-foot {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;
            font-size: .64rem;
            letter-spacing: .13em;
            text-transform: uppercase;
            color: #63799c;
        }
        .hero-foot .status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            letter-spacing: .06em;
            color: #8fa8c9;
        }
        .hero-foot .status::before {
            content: '';
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #34d399;
            box-shadow: 0 0 0 0 rgba(52, 211, 153, .5);
            animation: pulse 2.4s ease-out infinite;
        }
        @keyframes pulse {
            0%   { box-shadow: 0 0 0 0 rgba(52, 211, 153, .5); }
            70%  { box-shadow: 0 0 0 7px rgba(52, 211, 153, 0); }
            100% { box-shadow: 0 0 0 0 rgba(52, 211, 153, 0); }
        }

        /* ================= RIGHT: FORM PANEL ================= */
        .panel {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 56px 40px;
            background:
                radial-gradient(560px 420px at 100% 0%, rgba(37, 99, 235, .06), transparent 60%),
                linear-gradient(180deg, #ffffff 0%, #f6f9fe 100%);
        }
        .panel::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 1px;
            background: linear-gradient(180deg, transparent, rgba(37, 99, 235, .32), transparent);
        }
        .panel-inner {
            width: 100%;
            max-width: 392px;
            animation: rise .55s cubic-bezier(.2, .7, .2, 1) both;
        }
        .panel-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: .63rem;
            font-weight: 700;
            letter-spacing: .18em;
            text-transform: uppercase;
            color: #7c899b;
            margin-bottom: 18px;
        }
        .panel-eyebrow::before {
            content: '';
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--blue);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, .13);
        }
        .panel h2 {
            margin: 0 0 8px;
            font-size: 1.85rem;
            font-weight: 800;
            letter-spacing: -.03em;
        }
        .panel .lead {
            margin: 0 0 26px;
            font-size: .86rem;
            line-height: 1.6;
            color: var(--muted);
        }

        .field { margin-bottom: 16px; }
        .field label {
            display: block;
            font-size: .68rem;
            font-weight: 700;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: #475569;
            margin-bottom: 7px;
        }
        .control {
            display: flex;
            align-items: center;
            gap: 10px;
            height: 48px;
            padding: 0 14px;
            border-radius: 13px;
            background: var(--field);
            border: 1.5px solid transparent;
            box-shadow: inset 0 0 0 1px var(--line);
            transition: background .16s ease, border-color .16s ease, box-shadow .16s ease;
        }
        .control:focus-within {
            background: #ffffff;
            border-color: var(--blue);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, .14);
        }
        .control > i {
            color: #8fa1b8;
            font-size: .95rem;
            flex-shrink: 0;
            transition: color .16s ease;
        }
        .control:focus-within > i { color: var(--blue); }
        .control input {
            flex: 1;
            min-width: 0;
            border: 0;
            outline: 0;
            background: transparent;
            font-family: inherit;
            font-size: .92rem;
            color: var(--ink);
            padding: 0;
        }
        .control input::placeholder { color: #9aa7ba; }
        .control .reveal {
            border: 0;
            background: transparent;
            color: #8fa1b8;
            padding: 2px;
            line-height: 1;
            border-radius: 6px;
        }
        .control .reveal:hover { color: var(--blue); }

        .enter-btn {
            width: 100%;
            height: 50px;
            margin-top: 8px;
            border: 0;
            border-radius: 13px;
            font-family: inherit;
            font-size: .9rem;
            font-weight: 700;
            letter-spacing: .01em;
            color: #ffffff;
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 60%, #4338ca 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            box-shadow: 0 20px 34px -20px rgba(37, 99, 235, .9);
            transition: transform .16s ease, box-shadow .16s ease, filter .16s ease;
        }
        .enter-btn:hover {
            transform: translateY(-1px);
            filter: brightness(1.05);
            box-shadow: 0 24px 40px -20px rgba(29, 78, 216, .95);
        }
        .enter-btn:active { transform: translateY(0); }

        .panel-note {
            margin-top: 22px;
            padding-top: 16px;
            border-top: 1px solid var(--line);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
            font-size: .7rem;
            color: #7c899b;
        }
        .panel-note span {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .panel-note i { color: #0ea5e9; }

        .panel-foot {
            position: absolute;
            left: 40px;
            right: 40px;
            bottom: 22px;
            text-align: center;
            font-size: .69rem;
            color: #94a3b8;
        }

        @keyframes rise {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        @media (max-height: 820px) and (min-width: 992px) {
            .hero { padding: 32px 46px 26px; gap: 26px; }
            .hero h1 { font-size: clamp(1.9rem, 2.6vw, 2.6rem); }
            .hero .sub { margin-bottom: 20px; }
            .bento-tile { padding: 12px 14px; gap: 7px; }
            .panel { padding: 38px 36px; }
        }

        @media (max-width: 991px) {
            .shell { grid-template-columns: 1fr; }
            .hero {
                min-height: 300px;
                padding: 22px 22px 54px;
                gap: 0;
                border-radius: 0 0 26px 26px;
            }
            .hero-main { margin-top: 34px; }
            .hero h1 { font-size: 1.85rem; margin-bottom: 10px; }
            .hero .sub { margin-bottom: 0; font-size: .82rem; }
            .bento, .hero-foot { display: none; }
            .kicker { margin-bottom: 14px; }
            .panel {
                margin-top: -30px;
                border-radius: 26px 26px 0 0;
                padding: 44px 22px 40px;
                flex-direction: column;
                justify-content: flex-start;
                align-items: center;
            }
            .panel::before { display: none; }
            .panel-inner { max-width: 440px; margin: 0 auto; }
            .panel-foot {
                position: static;
                margin-top: 26px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .hero-orb, .hero-foot .status::before, .panel-inner { animation: none; }
        }
    </style>
</head>
<body>

<div class="shell">

    <aside class="hero">
        <span class="hero-orb a" aria-hidden="true"></span>
        <span class="hero-orb b" aria-hidden="true"></span>

        <div class="brand">
            <span class="plate"><img src="<?= e(asset('img/everland-1668155348.png')) ?>" alt="Everland Group"></span>
            <span class="brand-text">
                <strong>Asset Desk</strong>
                <small>Everland Group</small>
            </span>
        </div>

        <div class="hero-main">
            <span class="kicker"><i class="bi bi-broadcast"></i>Hệ thống quản lý tài sản CNTT</span>
            <h1>Toàn bộ thiết bị,<br><em>một nơi</em> kiểm soát.</h1>
            <p class="sub">Từ nhập kho, bàn giao đến bảo trì và thanh lý — Asset Desk ghi nhận liên tục vòng đời tài sản CNTT của Everland Group.</p>

            <div class="bento">
                <div class="bento-tile">
                    <i class="bi bi-hdd-stack"></i>
                    <strong>Kho thiết bị</strong>
                    <span>Cấu hình, bảo hành và tình trạng từng máy</span>
                </div>
                <div class="bento-tile">
                    <i class="bi bi-arrow-left-right"></i>
                    <strong>Cấp phát &amp; thu hồi</strong>
                    <span>Phiếu bàn giao chính xác đến từng nhân viên</span>
                </div>
                <div class="bento-tile">
                    <i class="bi bi-tools"></i>
                    <strong>Bảo trì</strong>
                    <span>Lịch sử sửa chữa, nâng cấp và chi phí</span>
                </div>
                <div class="bento-tile">
                    <i class="bi bi-bar-chart-line"></i>
                    <strong>Báo cáo</strong>
                    <span>Thống kê thiết bị theo phòng ban, thời gian</span>
                </div>
            </div>
        </div>

        <div class="hero-foot">
            <span>&copy; <?= date('Y') ?> Everland Group · Asset Desk</span>
            <span class="status">Hệ thống nội bộ đang hoạt động</span>
        </div>
    </aside>

    <main class="panel">
        <div class="panel-inner">
            <div class="panel-eyebrow">Cổng đăng nhập nội bộ</div>
            <h2>Đăng nhập</h2>
            <p class="lead">Sử dụng tài khoản được cấp để tiếp tục phiên làm việc.</p>

            <?php require __DIR__ . '/../layouts/alert.php'; ?>

            <form action="<?= url('login') ?>" method="POST">
                <?= csrf_field() ?>

                <div class="field">
                    <label for="loginUsername">Tên đăng nhập</label>
                    <div class="control">
                        <i class="bi bi-person"></i>
                        <input type="text" id="loginUsername" name="username" placeholder="Tên tài khoản của bạn" required autofocus autocomplete="username">
                    </div>
                </div>

                <div class="field">
                    <label for="loginPassword">Mật khẩu</label>
                    <div class="control">
                        <i class="bi bi-lock"></i>
                        <input type="password" id="loginPassword" name="password" placeholder="••••••••" required autocomplete="current-password">
                        <button type="button" class="reveal" id="togglePassword" aria-label="Hiện/ẩn mật khẩu">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="enter-btn">
                    Vào hệ thống <i class="bi bi-arrow-right"></i>
                </button>
            </form>

            <div class="panel-note">
                <span><i class="bi bi-shield-check"></i> Phiên đăng nhập bảo mật</span>
                <span><?= e(APP_VERSION) ?></span>
            </div>
        </div>

        <div class="panel-foot">Cần hỗ trợ? Liên hệ phòng CNTT nội bộ.</div>
    </main>

</div>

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
