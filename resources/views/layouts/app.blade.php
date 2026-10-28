<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>
        @yield('title', 'Dashboard') - DS Net
    </title>



    {{-- ============================================================= --}}
    {{-- LOCAL CSS --}}
    {{-- ============================================================= --}}

    <link rel="stylesheet"
        href="{{ asset('assets/css/bootstrap.min.css') }}">

    <link rel="stylesheet"
        href="{{ asset('assets/css/bootstrap-icons.min.css') }}">

    <link rel="stylesheet"
        href="{{ asset('assets/css/dataTables.bootstrap5.min.css') }}">




    <!-- 
    {{-- ========================================================= --}}
    {{-- BOOTSTRAP --}}
    {{-- ========================================================= --}}

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">


    {{-- ========================================================= --}}
    {{-- BOOTSTRAP ICONS --}}
    {{-- ========================================================= --}}

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">


    {{-- ========================================================= --}}
    {{-- DATATABLES CSS --}}
    {{-- ========================================================= --}}

    <link rel="stylesheet"
        href="https://cdn.datatables.net/2.3.3/css/dataTables.bootstrap5.min.css"> -->


    {{-- ========================================================= --}}
    {{-- CUSTOM CSS --}}
    {{-- ========================================================= --}}

    <style>
        /* =========================================================
           GLOBAL
        ========================================================= */

        :root {

            --sidebar-width: 250px;
            --sidebar-collapsed-width: 70px;
            --navbar-height: 64px;

            --primary: #0d6efd;
            --primary-dark: #0b5ed7;

            --bg: #f5f7fb;
            --border: #e9ecef;

            --text: #212529;
            --muted: #6c757d;
        }


        * {
            box-sizing: border-box;
        }


        html,
        body {

            margin: 0;
            padding: 0;

            min-height: 100%;
        }


        body {

            background: var(--bg);

            font-family:
                Inter,
                -apple-system,
                BlinkMacSystemFont,
                "Segoe UI",
                Arial,
                sans-serif;

            color: var(--text);
        }


        /* =========================================================
           SIDEBAR
        ========================================================= */

        .main-sidebar {

            position: fixed;

            top: 0;
            left: 0;
            bottom: 0;

            width: var(--sidebar-width);

            background: #ffffff;

            border-right: 1px solid var(--border);

            display: flex;
            flex-direction: column;

            z-index: 1040;

            transition:
                width .25s ease,
                transform .25s ease;

            box-shadow:
                4px 0 20px rgba(0, 0, 0, .04);

            overflow: hidden;
        }


        /* =========================================================
           BRAND
        ========================================================= */

        .sidebar-brand {

            height: var(--navbar-height);

            display: flex;
            align-items: center;

            padding: 0 18px;

            border-bottom: 1px solid var(--border);

            flex-shrink: 0;
        }


        .brand-link {

            width: 100%;

            display: flex;
            align-items: center;

            gap: 12px;

            text-decoration: none;

            color: var(--text);
        }


        .brand-logo {

            width: 38px;
            height: 38px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 10px;

            background: var(--primary);

            color: #ffffff;

            font-size: 19px;

            flex-shrink: 0;
        }


        .brand-text-wrapper {

            display: flex;
            flex-direction: column;

            line-height: 1.1;

            white-space: nowrap;
        }


        .brand-text {

            font-size: 17px;

            font-weight: 700;

            letter-spacing: -.3px;
        }


        .brand-text-wrapper small {

            margin-top: 4px;

            color: var(--muted);

            font-size: 10px;

            font-weight: 500;
        }


        /* =========================================================
           USER SIDEBAR
        ========================================================= */

        .sidebar-user {

            margin: 16px 14px;

            padding: 12px;

            display: flex;
            align-items: center;

            gap: 11px;

            background: #f8f9fa;

            border: 1px solid var(--border);

            border-radius: 12px;

            flex-shrink: 0;
        }


        .sidebar-avatar {

            width: 40px;
            height: 40px;

            display: flex;
            align-items: center;
            justify-content: center;

            flex-shrink: 0;

            border-radius: 50%;

            background: #e7f1ff;

            color: var(--primary);

            font-size: 17px;
        }


        .sidebar-user-info {

            min-width: 0;

            display: flex;
            flex-direction: column;

            line-height: 1.2;
        }


        .sidebar-user-info strong {

            font-size: 13px;

            font-weight: 600;

            overflow: hidden;

            text-overflow: ellipsis;

            white-space: nowrap;
        }


        .sidebar-user-info small {

            margin-top: 5px;

            color: var(--muted);

            font-size: 10px;

            text-transform: uppercase;
        }


        .status-dot {

            width: 6px;
            height: 6px;

            display: inline-block;

            border-radius: 50%;

            background: #198754;

            margin-right: 4px;
        }


        /* =========================================================
           SIDEBAR MENU
        ========================================================= */

        .sidebar-menu {

            flex: 1;

            padding: 4px 12px;

            overflow-y: auto;

            overflow-x: hidden;
        }


        .menu-section {

            padding:
                18px 12px 7px;

            color: #adb5bd;

            font-size: 10px;

            font-weight: 700;

            letter-spacing: .7px;
        }


        .sidebar-link {

            position: relative;

            display: flex;
            align-items: center;

            gap: 12px;

            width: 100%;

            padding: 10px 12px;

            margin-bottom: 3px;

            border-radius: 9px;

            text-decoration: none;

            color: #495057;

            font-size: 13px;

            font-weight: 500;

            transition:
                background .2s ease,
                color .2s ease;
        }


        .sidebar-link i {

            width: 20px;

            text-align: center;

            font-size: 16px;

            flex-shrink: 0;
        }


        .sidebar-link:hover {

            background: #f1f5f9;

            color: var(--primary);
        }


        .sidebar-link.active {

            background: #eaf2ff;

            color: var(--primary);

            font-weight: 600;
        }


        .sidebar-link.active::before {

            content: "";

            position: absolute;

            left: 0;

            top: 7px;

            bottom: 7px;

            width: 3px;

            border-radius:
                0 3px 3px 0;

            background: var(--primary);
        }


        /* =========================================================
           SIDEBAR FOOTER
        ========================================================= */

        .sidebar-footer {

            padding: 12px;

            border-top: 1px solid var(--border);

            background: #ffffff;

            flex-shrink: 0;
        }


        .sidebar-logout {

            width: 100%;

            display: flex;
            align-items: center;

            gap: 12px;

            padding: 10px 12px;

            border: none;

            border-radius: 9px;

            background: transparent;

            color: #dc3545;

            font-size: 16px;

            font-weight: 500;

            text-align: left;

            transition:
                background .2s ease,
                color .2s ease;
        }


        .sidebar-logout:hover {

            background: #fff1f2;

            color: #bb2d3b;
        }


        .sidebar-logout i {

            width: 20px;

            text-align: center;

            font-size: 16px;
        }


        /* =========================================================
           NAVBAR
        ========================================================= */

        .main-navbar {

            position: fixed;

            top: 0;
            right: 0;

            left: var(--sidebar-width);

            height: var(--navbar-height);

            z-index: 1030;

            background:
                rgba(255, 255, 255, .96);

            backdrop-filter: blur(10px);

            border-bottom:
                1px solid var(--border);

            transition:
                left .25s ease;
        }


        .navbar-inner {

            height: 100%;

            display: flex;

            align-items: center;

            padding: 0 22px;
        }


        /* =========================================================
           TOGGLE
        ========================================================= */

        .sidebar-toggle {

            width: 38px;
            height: 38px;

            display: flex;

            align-items: center;
            justify-content: center;

            border: none;

            border-radius: 8px;

            background: transparent;

            color: #495057;

            font-size: 19px;

            transition:
                background .2s ease,
                color .2s ease;
        }


        .sidebar-toggle:hover {

            background: #f1f3f5;

            color: var(--primary);
        }


        /* =========================================================
           NAVBAR PAGE
        ========================================================= */

        .navbar-page {

            margin-left: 12px;

            display: flex;

            align-items: center;

            gap: 10px;
        }


        .navbar-page-icon {

            width: 34px;
            height: 34px;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 8px;

            background: #eaf2ff;

            color: var(--primary);

            font-size: 15px;
        }


        .navbar-page-title {

            margin: 0;

            font-size: 14px;

            font-weight: 600;

            color: #343a40;
        }


        .navbar-page-subtitle {

            margin:
                2px 0 0;

            color: #8b949e;

            font-size: 10px;
        }


        /* =========================================================
           NAVBAR RIGHT
        ========================================================= */

        .navbar-right {

            margin-left: auto;

            display: flex;

            align-items: center;

            gap: 12px;
        }


        .system-status {

            display: flex;

            align-items: center;

            gap: 6px;

            padding:
                6px 11px;

            border-radius: 20px;

            background: #f0fdf4;

            color: #198754;

            font-size: 11px;

            font-weight: 600;
        }


        .system-status i {

            font-size: 7px;
        }


        /* =========================================================
           USER DROPDOWN
        ========================================================= */

        .user-dropdown {

            border:
                1px solid var(--border);

            background: #ffffff;

            border-radius: 9px;

            padding:
                4px 9px 4px 5px;

            display: flex;

            align-items: center;

            gap: 8px;
        }


        .user-dropdown:hover {

            background: #f8f9fa;

            border-color: #dee2e6;
        }


        .user-avatar {

            width: 32px;
            height: 32px;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 50%;

            background: var(--primary);

            color: #ffffff;

            font-size: 14px;
        }


        .user-info {

            display: flex;

            flex-direction: column;

            text-align: left;

            line-height: 1.1;
        }


        .user-name {

            font-size: 12px;

            font-weight: 600;
        }


        .user-role {

            margin-top: 3px;

            color: #6c757d;

            font-size: 9px;

            text-transform: uppercase;
        }


        .user-menu {

            min-width: 230px;

            padding: 8px;

            border:
                1px solid var(--border);

            border-radius: 10px;

            box-shadow:
                0 10px 30px rgba(0, 0, 0, .1);
        }


        .user-menu-header {

            padding: 11px;

            border-radius: 8px;

            background: #f8f9fa;
        }


        /* =========================================================
           MAIN CONTENT
        ========================================================= */

        .main-content {

            margin-left:
                var(--sidebar-width);

            min-height: 100vh;

            padding:
                calc(var(--navbar-height) + 25px) 25px 30px;

            transition:
                margin-left .25s ease;
        }


        /* =========================================================
           CARDS
        ========================================================= */

        .dashboard-card {

            border: none;

            border-radius: 12px;

            box-shadow:
                0 3px 18px rgba(0, 0, 0, .05);
        }


        .stat-title {

            font-size: 12px;

            color: var(--muted);
        }


        .stat-value {

            font-size: 24px;

            font-weight: 700;
        }


        .icon-box {

            width: 46px;
            height: 46px;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 10px;

            color: #ffffff;

            font-size: 19px;
        }


        /* =========================================================
           SIDEBAR COLLAPSED
        ========================================================= */

        .main-sidebar.sidebar-collapsed {

            width:
                var(--sidebar-collapsed-width);
        }


        .main-sidebar.sidebar-collapsed .brand-text-wrapper,

        .main-sidebar.sidebar-collapsed .sidebar-user-info,

        .main-sidebar.sidebar-collapsed .menu-section,

        .main-sidebar.sidebar-collapsed .sidebar-link span,

        .main-sidebar.sidebar-collapsed .sidebar-logout span {

            display: none;
        }


        .main-sidebar.sidebar-collapsed .sidebar-brand {

            padding: 0;

            justify-content: center;
        }


        .main-sidebar.sidebar-collapsed .brand-link {

            justify-content: center;
        }


        .main-sidebar.sidebar-collapsed .sidebar-user {

            margin:
                16px auto;

            padding: 8px;

            background: transparent;

            border: none;
        }


        .main-sidebar.sidebar-collapsed .sidebar-menu {

            padding:
                4px 10px;
        }


        .main-sidebar.sidebar-collapsed .sidebar-link {

            justify-content: center;

            padding:
                11px 0;
        }


        .main-sidebar.sidebar-collapsed .sidebar-link i {

            font-size: 17px;
        }


        .main-sidebar.sidebar-collapsed .sidebar-footer {

            padding: 10px;
        }


        .main-sidebar.sidebar-collapsed .sidebar-logout {

            justify-content: center;

            padding:
                11px 0;
        }


        .main-sidebar.sidebar-collapsed~.main-navbar {

            left:
                var(--sidebar-collapsed-width);
        }


        .main-sidebar.sidebar-collapsed~.main-content {

            margin-left:
                var(--sidebar-collapsed-width);
        }


        .main-sidebar.sidebar-collapsed~.main-footer {

            margin-left:
                var(--sidebar-collapsed-width);
        }


        /* =========================================================
           FOOTER
        ========================================================= */

        .main-footer {

            margin-left:
                var(--sidebar-width);

            background: #ffffff;

            border-top:
                1px solid var(--border);

            padding:
                16px 25px;

            transition:
                margin-left .25s ease;
        }


        .main-footer-inner {

            min-height: 48px;

            display: flex;

            align-items: center;

            justify-content: space-between;

            gap: 20px;
        }


        .footer-brand {

            display: flex;

            align-items: center;

            gap: 10px;
        }


        .footer-brand-icon {

            width: 34px;
            height: 34px;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 8px;

            background: #eaf2ff;

            color: #0d6efd;

            font-size: 15px;
        }


        .footer-brand-name {

            font-size: 16px;

            font-weight: 700;

            color: #343a40;
        }


        .footer-subtitle {

            margin-top: 2px;

            font-size: 12px;

            color: #313d49;
        }


        .footer-right {

            text-align: right;

            font-size: 12px;

            line-height: 1.6;

            color: #1a1d36;
        }


        /* =========================================================
           MOBILE
        ========================================================= */

        @media (max-width: 991.98px) {

            .main-sidebar {

                transform:
                    translateX(-100%);
            }


            .main-sidebar.mobile-open {

                transform:
                    translateX(0);
            }


            .main-navbar {

                left: 0 !important;
            }


            .main-content {

                margin-left: 0 !important;
            }


            .main-footer {

                margin-left: 0 !important;
            }


            .system-status {

                display: none;
            }


            .user-info {

                display: none;
            }
        }


        @media (max-width: 575.98px) {

            .navbar-inner {

                padding:
                    0 12px;
            }


            .navbar-page {

                margin-left:
                    5px;
            }


            .navbar-page-icon {

                display: none;
            }


            .navbar-page-title {

                font-size: 13px;
            }


            .navbar-page-subtitle {

                display: none;
            }


            .main-content {

                padding:
                    calc(var(--navbar-height) + 18px) 15px 25px;
            }


            .main-footer {

                padding:
                    15px;
            }


            .main-footer-inner {

                flex-direction: column;

                align-items: flex-start;

                gap: 10px;
            }


            .footer-right {

                text-align: left;
            }
        }


        /* =========================================================
           DATATABLES
        ========================================================= */

        .dataTables_wrapper {

            width: 100%;
        }


        .dt-search input {

            min-width: 220px;
        }


        .dt-length select {

            min-width: 70px;
        }


        table.dataTable {

            width: 100% !important;
        }
    </style>


    @stack('styles')

</head>


<body>


    {{-- ========================================================= --}}
    {{-- SIDEBAR --}}
    {{-- ========================================================= --}}

    @include('layouts.sidebar')


    {{-- ========================================================= --}}
    {{-- NAVBAR --}}
    {{-- ========================================================= --}}

    <nav class="main-navbar">

        <div class="navbar-inner">


            {{-- TOGGLE --}}

            <button
                type="button"
                class="sidebar-toggle"
                id="sidebarToggle"
                title="Toggle Sidebar">

                <i class="bi bi-list"></i>

            </button>


            {{-- PAGE INFO --}}

            <div class="navbar-page">

                <div class="navbar-page-icon">

                    <i class="bi bi-grid-1x2-fill"></i>

                </div>


                <div>

                    <p class="navbar-page-title">

                        @yield('title', 'Dashboard')

                    </p>


                    <p class="navbar-page-subtitle">

                        Sistem Manajemen DS Net

                    </p>

                </div>

            </div>


            {{-- RIGHT NAVBAR --}}

            <div class="navbar-right">

                <div id="jamSekarang"
                    class="fw-bold system-status text-danger">
                    <b>--:--:--</b>
                </div>

                <div id="tanggalSekarang"
                    class="text-muted system-status">
                    --
                </div>


                {{-- SYSTEM STATUS --}}

                <div class="system-status">

                    <i class="bi bi-circle-fill"></i>

                    System Online

                </div>


                {{-- USER --}}

                @auth

                <div class="dropdown">

                    <button
                        class="btn user-dropdown dropdown-toggle"
                        type="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">

                        <span class="user-avatar">

                            <i class="bi bi-person-fill"></i>

                        </span>


                        <span class="user-info">

                            <span class="user-name">

                                {{
                                    auth()->user()->nama_admin
                                    ?? auth()->user()->name
                                    ?? 'Administrator'
                                }}

                            </span>


                            <span class="user-role">

                                {{
                                    auth()->user()->role
                                    ?? 'Admin'
                                }}

                            </span>

                        </span>

                    </button>


                    <ul class="dropdown-menu dropdown-menu-end user-menu">


                        {{-- USER INFO --}}

                        <li>

                            <div class="user-menu-header">

                                <div class="d-flex align-items-center">

                                    <div class="user-avatar me-2">

                                        <i class="bi bi-person-fill"></i>

                                    </div>


                                    <div>

                                        <strong class="d-block">

                                            {{
                                                auth()->user()->nama_admin
                                                ?? auth()->user()->name
                                                ?? 'Administrator'
                                            }}

                                        </strong>


                                        <small class="text-muted">

                                            {{
                                                auth()->user()->role
                                                ?? 'Admin'
                                            }}

                                        </small>

                                    </div>

                                </div>

                            </div>

                        </li>


                        <li>

                            <hr class="dropdown-divider">

                        </li>


                        {{-- LOGOUT --}}

                        <li>

                            <form
                                method="POST"
                                action="{{ route('logout') }}">

                                @csrf

                                <button
                                    type="submit"
                                    class="dropdown-item text-danger">

                                    <i class="bi bi-box-arrow-right me-2"></i>

                                    Logout

                                </button>

                            </form>

                        </li>

                    </ul>

                </div>

                @endauth

            </div>

        </div>

    </nav>


    {{-- ========================================================= --}}
    {{-- MAIN CONTENT --}}
    {{-- ========================================================= --}}

    <main class="main-content">

        @yield('content')

    </main>


    {{-- ========================================================= --}}
    {{-- FOOTER --}}
    {{-- ========================================================= --}}

    @include('layouts.footer')
    {{-- ============================================================= --}}
    {{-- BOOTSTRAP --}}
    {{-- ============================================================= --}}




    {{-- ============================================================= --}}
    {{-- LOCAL JAVASCRIPT --}}
    {{-- ============================================================= --}}

    <script src="{{ asset('assets/js/jquery-3.7.1.min.js') }}"></script>

    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>

    <script src="{{ asset('assets/js/dataTables.min.js') }}"></script>

    <script src="{{ asset('assets/js/dataTables.bootstrap5.min.js') }}"></script>

    <script src="{{ asset('assets/js/dataTables.buttons.min.js') }}"></script>

    <script src="{{ asset('assets/js/jszip.min.js') }}"></script>

    <script src="{{ asset('assets/js/buttons.html5.min.js') }}"></script>

    <script src="{{ asset('assets/js/buttons.print.min.js') }}"></script>

    <script src="{{ asset('assets/js/sweetalert2.all.min.js') }}"></script>

    <script src="{{ asset('assets/js/chart.umd.min.js') }}"></script>

    {{-- Global DataTables --}}
    <script src="{{ asset('assets/js/datatables.js') }}"></script>





    <!-- <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>


    {{-- ============================================================= --}}
    {{-- DATATABLES --}}
    {{-- ============================================================= --}}

    <script
        src="https://cdn.datatables.net/2.3.3/js/dataTables.min.js">
    </script>

    <script
        src="https://cdn.datatables.net/2.3.3/js/dataTables.bootstrap5.min.js">
    </script> -->


    {{-- ============================================================= --}}
    {{-- SIDEBAR TOGGLE --}}
    {{-- ============================================================= --}}

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const toggle =
                document.getElementById('sidebarToggle');

            const sidebar =
                document.querySelector('.main-sidebar');

            const navbar =
                document.querySelector('.main-navbar');

            const content =
                document.querySelector('.main-content');


            if (!toggle || !sidebar) {
                return;
            }


            toggle.addEventListener('click', function() {

                const collapsed =
                    sidebar.classList.toggle('sidebar-collapsed');


                if (collapsed) {

                    sidebar.style.width = '70px';

                    if (navbar) {
                        navbar.style.left = '70px';
                    }

                    if (content) {
                        content.style.marginLeft = '70px';
                    }

                } else {

                    sidebar.style.width = '250px';

                    if (navbar) {
                        navbar.style.left = '250px';
                    }

                    if (content) {
                        content.style.marginLeft = '250px';
                    }

                }

            });

        });
    </script>


    {{-- ============================================================= --}}
    {{-- DATATABLES DS NET --}}
    {{-- ============================================================= --}}

    <script src="{{ asset('assets/js/datatables.js') }}"></script>


    {{-- ============================================================= --}}
    {{-- PAGE SPECIFIC SCRIPTS --}}
    {{-- ============================================================= --}}

    @stack('scripts')

</body>

</html>

{{-- ========================================================= --}}
{{-- SIDEBAR TOGGLE --}}
{{-- ========================================================= --}}

<script>
    document.addEventListener(
        'DOMContentLoaded',
        function() {

            const toggle =
                document.getElementById(
                    'sidebarToggle'
                );

            const sidebar =
                document.getElementById(
                    'mainSidebar'
                );

            const navbar =
                document.querySelector(
                    '.main-navbar'
                );

            const content =
                document.querySelector(
                    '.main-content'
                );


            if (
                !toggle ||
                !sidebar ||
                !navbar ||
                !content
            ) {

                return;
            }


            toggle.addEventListener(
                'click',
                function() {


                    // MOBILE

                    if (
                        window.innerWidth <= 991.98
                    ) {

                        sidebar.classList.toggle(
                            'mobile-open'
                        );

                        return;
                    }


                    // DESKTOP

                    sidebar.classList.toggle(
                        'sidebar-collapsed'
                    );

                }

            );

        }

    );
</script>




<script>
    function updateJam() {
        const sekarang = new Date();

        const jam = sekarang.toLocaleTimeString('id-ID', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false,
            timeZone: 'Asia/Jakarta'
        });

        const tanggal = sekarang.toLocaleDateString('id-ID', {
            weekday: 'long',
            day: '2-digit',
            month: 'long',
            year: 'numeric',
            timeZone: 'Asia/Jakarta'
        });

        document.getElementById('jamSekarang').textContent = jam + ' WIB';
        document.getElementById('tanggalSekarang').textContent = tanggal;
    }

    updateJam();
    setInterval(updateJam, 1000);
</script>


@stack('scripts')

</body>

</html>