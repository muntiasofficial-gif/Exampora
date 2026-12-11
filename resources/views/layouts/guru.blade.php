<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title') | Exampora Guru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
            * {
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #f4f7fc;
            margin: 0;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: white;
            position: fixed;
            left: 0;
            top: 0;
            padding: 25px 18px;
            border-right: 1px solid #eee;
            overflow-y: hidden !important;
        }

        .brand {
            font-size: 25px;
            font-weight: 700;
            color: #198754;
            margin-bottom: 40px;
            padding-left: 20px;
        }

        .menu-title {
            font-size: 11px;
            color: #198754;
            margin: 20px 12px 10px;
            font-weight: 600;
        }

        .menu-link {
            display: block;
            padding: 12px;
            margin-bottom: 6px;
            color: #64748b;
            text-decoration: none;
            border-radius: 9px;
            font-size: 13px;
        }

        .menu-link.active {
            background: #198754;
            color: white;
        }

        .menu-link:hover {
            background: #d1e7dd;
            color: #157347;
        }

        .menu-logout:hover {
            background: #f8f7f7;
            color: #eb2525;
        }

        .menu-logout {
            display: block;
            padding: 12px;
            color: #64748b;
            border-radius: 9px;
            font-size: 13px;
            background: white;
        }

        .main-content {
            margin-left: 250px;
            padding: 30px;
            min-height: 100vh;
        }

        .guru-notification {
            position: fixed;
            top: 25px;
            right: 25px;
            z-index: 9999;
            min-width: 300px;
            max-width: 380px;
            background: #ffffff;
            border: 1px solid #d1fae5;
            border-left: 4px solid #16e34a;
            border-radius: 12px;
            padding: 15px 18px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
            display: flex;
            align-items: center;
            gap: 12px;
            animation: notificationSlide 0.35s ease;
        }

        .guru-notification .notification-icon {
            color: #16a34a;
            font-size: 22px;
        }

        .guru-notification .notification-message {
            flex: 1;
            font-size: 13px;
            font-weight: 500;
            color: #334155;
        }

        .guru-notification .notification-close {
            border: none;
            background: transparent;
            color: #94a3b8;
            font-size: 17px;
            cursor: pointer;
        }

        @keyframes .notificationSlide {
            from {
                opacity: 0;
                transform: translateY(-12px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media(max-width: 576px) {
            .guru-notification {
                top: 15px;
                right: 15px;
                left: 15px;
                min-width: auto;
                max-width: none;
            }
        }

        @media(max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main-content {
                margin-left: 0;
                padding: 15px;
            }
        }

         .btn-primary {
            background-color: #198754;
            border-color: #198754;
        }

        .btn-primary:hover, .btn-primary:focus {
            background-color: #157347;
            border-color: #146c43;
        }

        .btn-outline-primary {
            color: #198754;
            border-color: #198754;
        }

        .btn-outline-primary:hover {
            background-color: #198754;
            border-color: #198754;
            color: white;
        }

        a {
            --bs-link-color: #198754;
            --bs-link-hover-color: #157347;
        }

        .form-control:focus, .form-select:focus {
            border-color: #75b798;
            box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.15);
        }

        .badge.bg-primary {
            background-color: #198754 !important;
        }
</style>
@yield('styles')
</head>
<body>
    <aside class="sidebar">
        <div class="brand">
            <i class="bi bi-mortarboard-fill"></i> Exampora
        </div>
        <div class="menu-title">- MAIN MENU -</div>

        <a href="{{ route('guru.dashboard') }}" class="menu-link {{ request()->routeIs('guru.dashboard') ? 'active' : '' }}">
            <i class="bi bi-house-door-fill me-2"></i>Dashboard</a>
        <a href="{{ route('guru.ujian.index') }}" class="menu-link {{ request()->routeIs('guru.ujian.*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-text me-2"></i>Ujian Saya</a>

        <div class="menu-title">- ACCOUNT -</div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="menu-logout border-0 w-100 text-start">
                <i class="bi bi-box-arrow-left me-2"></i>Logout
            </button>
        </form>
    </aside>
    <main class="main-content">
        @yield('content')
    </main>
    @if (session('success'))
        <div class="guru-notification" id="guruNotification">
            <i class="bi bi-check-circle-fill notification-icon"></i>
            <div class="notification-message">{{ session('success') }}</div>
            <button type="button" class="notification-close"
                onclick="closeGuruNotification()">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    @endif
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function closeGuruNotification() {
            const notification = document.getElementById('guruNotification');
            if (notification) {
                notification.style.transition = 'opacity 0.3s ease';
                notification.style.opacity = '0';
                setTimeout(() => {
                    notification.remove();
                }, 300);
            }
        }
        document.addEventListener('DOMContentLoaded', function() {
            const notification = document.getElementById('guruNotification');
            if (notification) {
                setTimeout(() => {
                    closeGuruNotification();
                }, 3000);
            }
        });
    </script>
    @yield('scripts')
</body>
</html>