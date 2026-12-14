
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Perpustakaan Digital') | LibrarySpace</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --navy: #172b4d;
            --navy-light: #213b63;
            --blue: #4776e6;
            --cyan: #36b9c5;
            --bg: #f4f7fb;
            --text: #26344a;
            --muted: #8491a5;
            --border: #e9eef5;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
            font-family: "Segoe UI", Arial, sans-serif;
        }

        .sidebar {
            width: 260px;
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: linear-gradient(180deg, var(--navy), #101e36);
            padding: 26px 18px;
            color: white;
            z-index: 1000;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 10px 30px;
            color: white;
            text-decoration: none;
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, #4776e6, #36b9c5);
            border-radius: 13px;
            font-size: 22px;
        }

        .brand-name {
            font-size: 17px;
            font-weight: 700;
            line-height: 1.2;
        }

        .brand-subtitle {
            font-size: 10px;
            color: #aebbd0;
            letter-spacing: 1.5px;
            margin-top: 4px;
        }

        .menu-label {
            color: #8495b0;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            padding: 10px 12px;
            margin-bottom: 8px;
        }

        .side-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 14px;
            margin-bottom: 7px;
            color: #c4cee0;
            text-decoration: none;
            border-radius: 11px;
            font-size: 14px;
            transition: .2s;
        }

        .side-link i {
            font-size: 18px;
        }

        .side-link:hover,
        .side-link.active {
            color: white;
            background: linear-gradient(90deg, #4776e6, #365fbd);
        }

        .sidebar-bottom {
            position: absolute;
            bottom: 22px;
            left: 18px;
            right: 18px;
        }

        .sidebar-user {
            border-top: 1px solid rgba(255,255,255,.12);
            padding: 18px 8px 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #36b9c5;
            display: grid;
            place-items: center;
            color: white;
            font-weight: 700;
        }

        .main-content {
            margin-left: 260px;
            min-height: 100vh;
        }

        .topbar {
            background: white;
            height: 76px;
            padding: 0 35px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--border);
        }

        .page-content {
            padding: 35px;
        }

        .page-heading {
            font-size: 25px;
            font-weight: 750;
            color: var(--navy);
            margin-bottom: 7px;
        }

        .page-description {
            color: var(--muted);
            font-size: 14px;
        }

        .modern-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 17px;
            box-shadow: 0 5px 20px rgba(28, 50, 85, .04);
        }

        .menu-card {
            display: block;
            height: 100%;
            padding: 24px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 17px;
            color: var(--text);
            text-decoration: none;
            transition: .25s;
        }

        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 28px rgba(28, 50, 85, .10);
            border-color: #cbdafa;
            color: var(--text);
        }

        .menu-icon {
            width: 52px;
            height: 52px;
            display: grid;
            place-items: center;
            border-radius: 15px;
            font-size: 23px;
            margin-bottom: 18px;
        }

        .icon-blue { background: #eaf0ff; color: #4776e6; }
        .icon-cyan { background: #e4f8f8; color: #229eaa; }
        .icon-purple { background: #f1eaff; color: #8b5bd6; }
        .icon-orange { background: #fff1e4; color: #e58b38; }

        .btn-primary {
            background: var(--blue);
            border-color: var(--blue);
        }

        .btn-primary:hover {
            background: #365fc2;
            border-color: #365fc2;
        }

        .table thead th {
            background: #f4f7fb;
            color: #65748b;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .5px;
            padding: 15px;
            border-bottom: 0;
        }

        .table tbody td {
            padding: 15px;
            border-color: #edf1f6;
            font-size: 14px;
        }

        .form-control, .form-select {
            border: 1px solid #dfe6ef;
            border-radius: 9px;
            padding: 11px 13px;
        }

        .form-control:focus, .form-select:focus {
            border-color: #7d9ce9;
            box-shadow: 0 0 0 .2rem rgba(71,118,230,.12);
        }

        .btn {
            border-radius: 9px;
            padding: 9px 15px;
            font-weight: 600;
        }

        @media (max-width: 900px) {
            .sidebar {
                width: 220px;
            }

            .main-content {
                margin-left: 220px;
            }

            .page-content {
                padding: 24px;
            }
        }

        @media (max-width: 650px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
                padding: 15px;
            }

            .brand {
                padding-bottom: 15px;
            }

            .sidebar-bottom {
                position: static;
                margin-top: 15px;
            }

            .main-content {
                margin-left: 0;
            }

            .topbar {
                height: 62px;
                padding: 0 18px;
            }

            .page-content {
                padding: 20px 15px;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">
    <a href="{{ route('dashboard') }}" class="brand">
        <div class="brand-icon"><i class="bi bi-book-half"></i></div>
        <div>
            <div class="brand-name">LibrarySpace</div>
            <div class="brand-subtitle">MANAGEMENT SYSTEM</div>
        </div>
    </a>

    <div class="menu-label">MENU UTAMA</div>

    <a href="{{ route('dashboard') }}"
       class="side-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <i class="bi bi-grid-1x2-fill"></i> Dashboard
    </a>

    <a href="{{ route('books.index') }}"
       class="side-link {{ request()->routeIs('books.*') ? 'active' : '' }}">
        <i class="bi bi-book"></i> Data Buku
    </a>

    <a href="{{ route('categories.index') }}"
       class="side-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
        <i class="bi bi-tags"></i> Kategori
    </a>

    <a href="{{ route('members.index') }}"
       class="side-link {{ request()->routeIs('members.*') ? 'active' : '' }}">
        <i class="bi bi-people"></i> Anggota
    </a>

    <a href="{{ route('borrowings.index') }}"
       class="side-link {{ request()->routeIs('borrowings.*') ? 'active' : '' }}">
        <i class="bi bi-arrow-left-right"></i> Peminjaman
    </a>

    <div class="sidebar-bottom">
        <div class="sidebar-user">
            <div class="avatar">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <div>
                <div class="fw-semibold">{{ Auth::user()->name }}</div>
                <small class="text-white-50">Administrator</small>
            </div>
        </div>
    </div>
</aside>

<main class="main-content">
    <header class="topbar">
        <div>
            <span class="fw-semibold">Sistem Informasi Perpustakaan</span>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-danger btn-sm">
                <i class="bi bi-box-arrow-right me-1"></i> Logout
            </button>
        </form>
    </header>

    <section class="page-content">
        @yield('content')
    </section>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
