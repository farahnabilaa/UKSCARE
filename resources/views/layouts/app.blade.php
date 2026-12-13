<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'UKSCARE')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
          rel="stylesheet">

    <style>
        :root {
            --primary: #B91F24;
            --primary-dark: #94171B;
            --bg: #F5F6F8;
            --text: #202124;
            --muted: #858B95;
        }

        body {
            background: var(--bg);
            font-family: Arial, sans-serif;
            color: var(--text);
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: white;
            border-right: 1px solid #eee;
            padding: 24px 18px;
        }

        .brand {
            font-size: 23px;
            font-weight: bold;
            color: var(--primary);
            margin-bottom: 35px;
        }

        .menu-title {
            color: #aaa;
            font-size: 12px;
            margin-bottom: 12px;
        }

        .sidebar a {
            text-decoration: none;
            display: block;
            padding: 12px;
            margin-bottom: 7px;
            border-radius: 9px;
            color: #555;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #FCEBEC;
            color: var(--primary);
        }

        .main {
            margin-left: 250px;
            padding: 28px;
        }

        .topbar {
            background: white;
            padding: 17px 22px;
            border-radius: 12px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .stat-card {
            background: white;
            border-radius: 13px;
            padding: 23px;
            border: 1px solid #eee;
            height: 100%;
        }

        .stat-card h3 {
            font-size: 28px;
            margin-top: 12px;
            font-weight: bold;
        }

        .stat-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: #FCEBEC;
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .content-card {
            background: white;
            padding: 23px;
            border-radius: 13px;
            border: 1px solid #eee;
        }

        .btn-primary {
            background: var(--primary);
            border-color: var(--primary);
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            border-color: var(--primary-dark);
        }

        .table th {
            background: #FAF7F7;
            font-size: 13px;
        }

        .table td {
            vertical-align: middle;
        }

        @media(max-width: 768px) {
            .sidebar {
                width: 75px;
                padding: 10px;
            }

            .sidebar .menu-text,
            .sidebar .brand-text,
            .menu-title {
                display: none;
            }

            .main {
                margin-left: 75px;
                padding: 12px;
            }
        }
    </style>
</head>

<body>

<div class="sidebar">

    <div class="brand">
        <i class="bi bi-heart-pulse"></i>
        <span class="brand-text">UKSCARE</span>
    </div>

    <div class="menu-title">MENU UTAMA</div>

    <a href="{{ route('dashboard') }}">
        <i class="bi bi-grid"></i>
        <span class="menu-text">Dashboard</span>
    </a>

    <a href="{{ route('siswa.index') }}">
        <i class="bi bi-people"></i>
        <span class="menu-text">Data Siswa</span>
    </a>

    <a href="{{ route('obat.index') }}">
        <i class="bi bi-capsule"></i>
        <span class="menu-text">Data Obat</span>
    </a>

    <a href="{{ route('kunjungan.index') }}">
        <i class="bi bi-clipboard2-pulse"></i>
        <span class="menu-text">Kunjungan</span>
    </a>

    <hr>

    <form action="{{ route('logout') }}" method="POST"
            onsubmit="return confirm('Apakah kamu yakin ingin logout?')">
        @csrf

        <button type="submit" class="btn btn-outline-danger w-100">
            <i class="bi bi-box-arrow-right"></i> Logout
        </button>
    </form>

</div>

<div class="main">

    <div class="topbar">
        <div>
            <strong>@yield('page-title', 'Dashboard')</strong>
        </div>

        <div>
            <i class="bi bi-person-circle"></i>
            {{ auth()->user()->name }}
            <span class="badge bg-danger">
                {{ auth()->user()->role }}
            </span>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>