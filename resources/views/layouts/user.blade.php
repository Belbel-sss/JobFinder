
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'JobFinder')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1e40af;
            --page-bg: #f5f7fb;
            --text-dark: #1e293b;
        }

        body {
            background: var(--page-bg);
            color: var(--text-dark);
            font-family: "Segoe UI", Arial, sans-serif;
        }

        .user-navbar {
            background: #fff;
            border-bottom: 1px solid #e8edf5;
            padding: 15px 0;
        }

        .navbar-brand {
            color: var(--primary) !important;
            font-size: 23px;
            font-weight: 800;
        }

        .user-nav-link {
            color: #64748b;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            padding: 9px 13px;
            border-radius: 7px;
        }

        .user-nav-link:hover,
        .user-nav-link.active {
            color: var(--primary);
            background: #eff6ff;
        }

        .dashboard-content {
            padding-top: 35px;
            padding-bottom: 50px;
        }

        .welcome-card {
            background: linear-gradient(120deg, #1e40af, #3b82f6);
            color: white;
            border-radius: 16px;
            padding: 35px;
            position: relative;
            overflow: hidden;
        }

        .welcome-card h2 {
            font-weight: 750;
        }

        .welcome-icon {
            font-size: 95px;
            opacity: .16;
        }

        .user-stat-card,
        .job-card {
            background: white;
            border: 1px solid #e8edf5;
            border-radius: 12px;
            padding: 22px;
            height: 100%;
            box-shadow: 0 2px 8px rgba(15,23,42,.03);
        }

        .stat-icon {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: #eff6ff;
            color: var(--primary);
            font-size: 21px;
        }

        .stat-number {
            font-size: 27px;
            font-weight: 750;
            margin-top: 15px;
            color: #172554;
        }

        .section-title {
            font-size: 20px;
            font-weight: 750;
            color: #172554;
        }

        .job-card {
            transition: .2s;
        }

        .job-card:hover {
            border-color: #bfdbfe;
            transform: translateY(-2px);
        }

        .job-company {
            color: #64748b;
            font-size: 14px;
        }

        .job-meta {
            color: #64748b;
            font-size: 13px;
        }

        .user-footer {
            background: white;
            border-top: 1px solid #e8edf5;
            padding: 20px 0;
            color: #64748b;
            font-size: 13px;
        }

        @media (max-width: 768px) {
            .welcome-card {
                padding: 25px;
            }

            .welcome-icon {
                display: none;
            }

            .dashboard-content {
                padding-top: 22px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<nav class="navbar navbar-expand-lg user-navbar sticky-top">
    <div class="container">

        <a class="navbar-brand" href="{{ route('user.dashboard') }}">
            <i class="bi bi-briefcase-fill me-1"></i>JobFinder
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#userNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="userNavbar">

            <div class="navbar-nav ms-auto align-items-lg-center gap-lg-2 mt-3 mt-lg-0">

                <a href="{{ route('user.dashboard') }}"
                   class="user-nav-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-house-door me-1"></i>
                    Dashboard
                </a>

                <a
    href="{{ route('user.jobs.index') }}"
    class="user-nav-link {{ request()->routeIs('user.jobs.*') ? 'active' : '' }}"
>
    Lowongan
<a href="{{ route('user.applications.index') }}"
   class="user-nav-link {{ request()->routeIs('user.applications.*') ? 'active' : '' }}">
    Lamaran Saya
</a>

                <div class="vr mx-2 d-none d-lg-block"></div>

                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle"
                            type="button"
                            data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle me-1"></i>
                        {{ auth()->user()->name }}
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i>
                                    Keluar
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>

            </div>
        </div>
    </div>
</nav>

<main>
    @yield('content')
</main>

<footer class="user-footer">
    <div class="container text-center">
        &copy; {{ date('Y') }} JobFinder. Platform pencarian pekerjaan.
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>
</html>
