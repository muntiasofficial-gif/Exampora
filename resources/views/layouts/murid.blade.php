<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title') | Exampora Murid</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
    * {
        font-family: 'Poppins', sans-serif;
    }

    body {
        margin: 0;
        background: #f4f7fc;
        color: #334155;
    }

    a {
        text-decoration: none;
    }

    .app-sidebar {
        width: 250px;
        height: 100vh;
        position: fixed;
        top: 0;
        left: 0;
        background: #fff;
        padding: 25px 18px;
        box-shadow: 4px 0 20px rgba(0, 0, 0, 0.04);
        z-index: 1000;
    }

    .sidebar-brand {
        font-size: 23px;
        font-weight: 800;
        color: #198754;
        margin-bottom: 40px;
        padding-left: 12px;
    }

    .sidebar-link {
        color: #64748b;
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 15px;
        margin-bottom: 8px;
        border-radius: 10px;
        transition: 0.2s;
    }

    .sidebar-link:hover {
        background: #d1e7dd;
        color: #157347;
    }

    .sidebar-link.active {
        background: #198754;
        color: #ffffff;
    }

    .main-content {
        margin-left: 250px;
        padding: 30px;
        min-height: 100vh;
    }

    .topbar {
        background: #fff;
        padding: 18px 25px;
        border-radius: 14px;
        margin-bottom: 25px;
        box-shadow: 0 3px 15px rgba(0, 0, 0, 0.03);
    }

    .murid-notification {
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
            animation: muridNotifIn 0.35s ease;
        }


    @keyframes muridNotifIn {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @media(max-width: 576px) {
            .murid-notification {
                top: 15px;
                right: 15px;
                left: 15px;
                min-width: auto;
                max-width: none;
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
</head>
<body>
    <aside class="app-sidebar">
        <div class="sidebar-brand">
            <i class="bi bi-mortarboard-fill"></i> Exampora
        </div>
        <a href="{{ route('murid.dashboard') }}" class="sidebar-link {{ request()->routeIs('murid.dashboard') ? 'active' : '' }}">
            <i class="bi bi-house-door-fill "></i> Dashboard
        </a>
        <a href="{{ route('murid.ujian.index') }}" class="sidebar-link {{ request()->routeIs('murid.ujian.*') ? 'active' : '' }}">
            <i class="bi bi-journal-text"></i>
            <span>Daftar Ujian</span>
        </a>
        <hr class="my-4">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="sidebar-link border-0 bg-transparent w-100 text-start">
                <i class="bi bi-box-arrow-left"></i> Logout
            </button>
        </form>
    </aside>
    <main class="main-content">
        {{-- <div class="topbar d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0">Dashboard Murid</h5>
            <span class="fw-semibold">{{ auth()->user()->name }}</span>
        </div> --}}
        @if (session('success'))
        <div class="murid-notification" id="muridNotification">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-check-circle-fill text-success fs-5"></i>
                <span class="fw-semibold">{{ session('success') }}</span>
            </div>            
            <button type="button" class="btn-close"
                onclick="document.getElementById('muridNotification').remove()">
            </button>                        
        </div>
        @endif
        @yield('content')
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const notification = document.getElementById('muridNotification');
        if(notification) {
            setTimeout(function() {
                notification.style.transition = 'opacity 0.4s ease';
                notification.style.opacity = '0';
            setTimeout(function() {
                notification.remove();
                }, 400);
            }, 3000);
            }
        });
    </script>
</body>
</html>