
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') - JobFinder</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    <style>
        :root {
            --sidebar-width: 255px;

            /* Royal Blue & Lavender */
            --royal-navy: #20245B;
            --royal-blue: #3547A5;
            --periwinkle: #6476D9;
            --lavender: #A9B2EF;
            --soft-lavender: #F0F0FB;
            --soft-white: #F7F7FC;

            --page-bg: #F4F3FA;
            --text-dark: #25294A;
            --text-muted: #737895;
            --border-color: #E7E8F2;

            --primary-gradient: linear-gradient(
                115deg,
                #20245B 0%,
                #3547A5 55%,
                #6476D9 100%
            );

            --soft-gradient: linear-gradient(
                120deg,
                #F4F3FA 0%,
                #ECEBFA 55%,
                #E3E5FA 100%
            );
        }

        * {
            box-sizing: border-box;
        }

        body {
            background: var(--page-bg);
            color: var(--text-dark);
            font-family: "Segoe UI", Arial, sans-serif;
            margin: 0;
        }

        /* SIDEBAR */

        .admin-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--royal-navy);
            color: white;
            z-index: 1030;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            box-shadow: 5px 0 25px rgba(32, 36, 91, .10);
        }

        .sidebar-brand {
            padding: 25px 22px;
            border-bottom: 1px solid rgba(255,255,255,.12);
            background: linear-gradient(
                135deg,
                rgba(100,118,217,.18),
                transparent
            );
        }

        .sidebar-brand h4 {
            font-weight: 700;
            margin: 0;
            letter-spacing: .3px;
        }

        .sidebar-brand small {
            color: #C6CBF4;
        }

        .sidebar-menu {
            padding: 22px 14px;
            flex: 1;
        }

        .sidebar-label {
            color: #A8ADD0;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            padding: 12px 12px 8px;
            text-transform: uppercase;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            color: #D5D8EE;
            text-decoration: none;
            border-radius: 9px;
            margin-bottom: 5px;
            transition: all .22s ease;
            font-size: 14px;
        }

        .sidebar-link:hover {
            background: rgba(169,178,239,.13);
            color: white;
            transform: translateX(3px);
        }

        .sidebar-link.active {
            background: linear-gradient(
                110deg,
                #3547A5,
                #6476D9
            );
            color: white;
            box-shadow: 0 5px 15px rgba(100,118,217,.25);
        }

        .sidebar-link i {
            font-size: 17px;
        }

        .sidebar-footer {
            padding: 16px;
            border-top: 1px solid rgba(255,255,255,.12);
            background: rgba(0,0,0,.08);
        }

        /* MAIN CONTENT */

        .admin-main {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }

        .admin-topbar {
            height: 72px;
            background: rgba(255,255,255,.96);
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            box-shadow: 0 2px 10px rgba(32,36,91,.025);
        }

        .admin-content {
            padding: 30px;
        }

        .page-heading {
            font-weight: 750;
            color: var(--royal-navy);
            margin-bottom: 5px;
            letter-spacing: -.4px;
        }

        .page-subtitle {
            color: var(--text-muted);
            font-size: 14px;
        }

        /* STATISTICS */

        .stat-card {
            background: white;
            border: 1px solid var(--border-color);
            border-radius: 15px;
            padding: 22px;
            height: 100%;
            box-shadow: 0 3px 12px rgba(32,36,91,.035);
            transition: all .25s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 9px 22px rgba(53,71,165,.10);
            border-color: #D9DDF5;
        }

        .stat-card::after {
            content: "";
            position: absolute;
            width: 85px;
            height: 85px;
            right: -35px;
            bottom: -40px;
            border-radius: 50%;
            background: var(--soft-gradient);
            opacity: .8;
        }

        .stat-icon {
            width: 46px;
            height: 46px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: var(--soft-gradient);
            color: var(--royal-blue);
            font-size: 22px;
        }

        .stat-number {
            font-size: 28px;
            font-weight: 750;
            color: var(--royal-navy);
            margin-top: 14px;
            position: relative;
            z-index: 1;
        }

        /* CONTENT CARDS */

        .content-card {
            background: white;
            border: 1px solid var(--border-color);
            border-radius: 15px;
            box-shadow: 0 3px 12px rgba(32,36,91,.035);
            overflow: hidden;
        }

        .content-card-header {
            padding: 20px 22px;
            border-bottom: 1px solid var(--border-color);
        }

        .content-card-body {
            padding: 22px;
        }

        /* TABLE */

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background: #F6F6FC;
            color: #555B7C;
            font-size: 13px;
            font-weight: 650;
            white-space: nowrap;
            padding: 14px;
            border-bottom: 1px solid var(--border-color);
        }

        .table tbody td {
            padding: 14px;
            vertical-align: middle;
            font-size: 14px;
            color: #414665;
            border-color: #EEEEF5;
        }

        .table tbody tr:hover td {
            background: #FAFAFE;
        }

        /* BUTTONS */

        .btn-primary {
            background: var(--primary-gradient);
            border: none;
            color: white;
            box-shadow: 0 3px 9px rgba(53,71,165,.16);
            transition: all .2s ease;
        }

        .btn-primary:hover,
        .btn-primary:focus {
            background: linear-gradient(
                115deg,
                #191D50,
                #2D3D92,
                #5366C9
            );
            color: white;
            transform: translateY(-1px);
            box-shadow: 0 5px 13px rgba(53,71,165,.22);
        }

        .btn-outline-primary {
            color: var(--royal-blue);
            border-color: #A9B2EF;
        }

        .btn-outline-primary:hover {
            background: var(--primary-gradient);
            border-color: transparent;
            color: white;
        }

        .btn-light {
            border-color: var(--border-color);
            color: var(--royal-navy);
        }

        /* FORM ELEMENTS */

        .form-control:focus,
        .form-select:focus {
            border-color: var(--periwinkle);
            box-shadow: 0 0 0 .2rem rgba(100,118,217,.14);
        }

        /* PAGINATION */

        .pagination .page-link {
            color: var(--royal-blue);
            border-color: var(--border-color);
        }

        .pagination .page-item.active .page-link {
            background: var(--primary-gradient);
            border-color: transparent;
            color: white;
        }

        /* GENERAL ACCENTS */

        a {
            transition: color .2s ease;
        }

        .text-primary {
            color: var(--royal-blue) !important;
        }

        .bg-primary {
            background: var(--primary-gradient) !important;
        }

        /* MOBILE */

        .mobile-menu-button {
            display: none;
        }

        @media (max-width: 768px) {
            .admin-sidebar {
                transform: translateX(-100%);
                transition: transform .25s ease;
            }

            .admin-sidebar.show {
                transform: translateX(0);
            }

            .admin-main {
                margin-left: 0;
            }

            .admin-content {
                padding: 18px;
            }

            .admin-topbar {
                padding: 0 18px;
            }

            .mobile-menu-button {
                display: inline-block;
            }
        }

        /* PERBAIKAN MODAL LOWONGAN */

        #addJobModal .modal-dialog,
        [id^="editJob"].modal .modal-dialog {
            max-height: calc(100vh - 40px);
        }

        #addJobModal .modal-content,
        [id^="editJob"].modal .modal-content {
            display: flex;
            flex-direction: column;
            max-height: calc(100vh - 40px);
        }

        #addJobModal form,
        [id^="editJob"].modal form {
            display: flex;
            flex-direction: column;
            min-height: 0;
        }

        #addJobModal .modal-body,
        [id^="editJob"].modal .modal-body {
            overflow-y: auto;
        }

        #addJobModal .modal-footer,
        [id^="editJob"].modal .modal-footer {
            display: flex !important;
            flex-shrink: 0;
            background: #fff;
            border-top: 1px solid #dee2e6;
            position: relative;
            z-index: 2;
        }
    </style>

    @stack('styles')
</head>

<body>

    <aside class="admin-sidebar" id="adminSidebar">

        <div class="sidebar-brand">
            <h4>
                <i class="bi bi-briefcase-fill me-2"></i>JobFinder
            </h4>
            <small>Administrator Panel</small>
        </div>

        <div class="sidebar-menu">

            <div class="sidebar-label">Menu Utama</div>

            <a href="{{ route('admin.dashboard') }}"
               class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i>
                Dashboard
            </a>

            <div class="sidebar-label">Manajemen Data</div>

            <a href="{{ route('admin.categories.index') }}"
               class="sidebar-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <i class="bi bi-tags-fill"></i>
                Kategori
            </a>

            <a href="{{ route('admin.companies.index') }}"
               class="sidebar-link {{ request()->routeIs('admin.companies.*') ? 'active' : '' }}">
                <i class="bi bi-building"></i>
                Perusahaan
            </a>

            <a href="{{ route('admin.jobs.index') }}"
               class="sidebar-link {{ request()->routeIs('admin.jobs.*') ? 'active' : '' }}">
                <i class="bi bi-briefcase-fill"></i>
                Lowongan Kerja
            </a>

            <a href="{{ route('admin.applications.index') }}"
               class="sidebar-link {{ request()->routeIs('admin.applications.*') ? 'active' : '' }}">
                <i class="bi bi-envelope-fill"></i>
                Lamaran Masuk
            </a>

        </div>

        <div class="sidebar-footer">
            <div class="small text-white mb-2">
                <i class="bi bi-person-circle me-2"></i>
                {{ auth()->user()->name }}
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                        class="btn btn-outline-light btn-sm w-100">
                    <i class="bi bi-box-arrow-right me-2"></i>
                    Keluar
                </button>
            </form>
        </div>

    </aside>

    <main class="admin-main">

        <header class="admin-topbar">

            <div class="d-flex align-items-center gap-3">

                <button class="btn btn-light mobile-menu-button"
                        type="button"
                        aria-label="Buka menu"
                        onclick="document.getElementById('adminSidebar').classList.toggle('show')">
                    <i class="bi bi-list fs-5"></i>
                </button>

                <span class="fw-semibold">
                    @yield('topbar-title', 'Admin Panel')
                </span>

            </div>

            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-person-circle fs-5 text-primary"></i>
                <span class="small fw-semibold">
                    {{ auth()->user()->name }}
                </span>
            </div>

        </header>

        <div class="admin-content">
            @yield('content')
        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>
</html>
