<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | Exampora Admin</title>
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
            overflow-y: scroll;
        }

        .brand {
            font-size: 25px;
            font-weight: 700;
            color: #2563eb;
            margin-bottom: 40px;
            padding-left: 35px;
        }

        .menu-title {
            font-size: 11px;
            color: #2563eb;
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
            background: #2563eb;
            color: white;
        }

        .menu-link:hover {
            background: #eff6ff;
            color: #2563eb;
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

        .topbar {
            background: white;
            padding: 18px 25px;
            border-radius: 12px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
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
    </style>
    @yield('styles')
</head>
<body>
    <aside class="sidebar">
        <div class="brand">Exampora</div>
        <div class="menu-title">- MAIN MENU -</div>
        <a href="{{ route('admin.dashboard') }}"
           class="menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            Dashboard
        </a>
        <a href="{{ route('admin.guru.index') }}"
           class="menu-link {{ request()->routeIs('admin.guru.*') ? 'active' : '' }}">
            Manajemen Guru
        </a>
        <a href="{{ route('admin.murid.index') }}" 
           class="menu-link {{ request()->routeIs('admin.murid.*') ? 'active' : '' }}">Manajemen Murid</a>
        <a href="{{ route('admin.kelas.index') }}" 
           class="menu-link {{ request()->routeIs('admin.kelas.*') ? 'active' : '' }}">Data Kelas</a>
        <a href="{{ route('admin.mapel.index') }}" 
            class="menu-link {{ request()->routeIs('admin.mapel.*') ? 'active' : '' }}">Mata Pelajaran</a>
        <a href="{{ route('admin.ujian.index') }}" 
            class="menu-link {{ request()->routeIs('admin.ujian.*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-text me-2"></i>Data Ujian</a>
        <div class="menu-title">- AKADEMIK -</div>
        <a href="#" class="menu-link">Data Ujian</a>
        <a href="#" class="menu-link">Hasil Ujian</a>
        <div class="menu-title">- ACCOUNT -</div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit"
                    class="menu-logout border-0 w-100 text-start">
                Logout
            </button>
        </form>
    </aside>
    <main class="main-content">
        {{-- <div class="topbar">
            <div>
                <h5 class="fw-bold mb-1">@yield('page-title')</h5>
                <small class="text-secondary">
                    @yield('page-subtitle')
                </small>
            </div>
            <div class="text-end">
                <div class="fw-semibold">
                    {{ Auth::user()->name }}
                </div>
                {{-- <small class="text-secondary">Administrator</small> --}}
            {{-- </div>
        </div> --}} 
        @yield('content')
    </main>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>
    @yield('scripts')
</body>
</html>