<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>
        @yield('title', 'Portal Pelanggan') - DS.Net
    </title>


    {{-- =========================================================
         BOOTSTRAP
    ========================================================== --}}


    <link rel="stylesheet"
        href="{{ asset('assets/css/bootstrap.min.css') }}">

    <link rel="stylesheet"
        href="{{ asset('assets/css/bootstrap-icons.min.css') }}">

    <link rel="stylesheet"
        href="{{ asset('assets/css/dataTables.bootstrap5.min.css') }}">

    {{-- =========================================================
         PORTAL CSS
    ========================================================== --}}

    <style>
        /* =====================================================
           GLOBAL
        ===================================================== */

        body {
            margin: 0;
            background: #f5f7fb;
            color: #212529;
        }


        /* =====================================================
           NAVBAR
        ===================================================== */

        .portal-navbar {
            height: 64px;
            background: #0d6efd;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1030;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .08);
        }

        .portal-navbar .navbar-brand {
            font-size: 21px;
            font-weight: 700;
            color: #fff;
        }

        .portal-navbar .navbar-brand:hover {
            color: #fff;
        }

        .portal-user {
            color: rgba(255, 255, 255, .95);
            font-size: 14px;
        }


        /* =====================================================
           SIDEBAR
        ===================================================== */

        .portal-sidebar {
            position: fixed;
            top: 64px;
            left: 0;
            bottom: 0;
            width: 250px;
            background: #fff;
            border-right: 1px solid #e9ecef;
            z-index: 1020;
            padding: 20px 15px;
            overflow-y: auto;
        }


        /* PROFILE */

        .portal-profile {
            padding: 15px;
            margin-bottom: 20px;
            background: #f8f9fa;
            border-radius: 14px;
        }

        .portal-profile-icon {
            width: 46px;
            height: 46px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #0d6efd;
            color: #fff;
            border-radius: 50%;
            font-size: 21px;
            flex-shrink: 0;
        }

        .portal-profile-name {
            font-size: 14px;
            font-weight: 600;
            line-height: 1.3;
        }

        .portal-profile-number {
            font-size: 12px;
            color: #6c757d;
        }


        /* MENU */

        .portal-menu-title {
            font-size: 11px;
            font-weight: 700;
            color: #adb5bd;
            text-transform: uppercase;
            letter-spacing: .7px;
            padding: 0 12px;
            margin-bottom: 8px;
        }

        .portal-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .portal-menu li {
            margin-bottom: 4px;
        }

        .portal-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 13px;
            color: #495057;
            text-decoration: none;
            border-radius: 10px;
            font-size: 14px;
            transition: all .15s ease;
        }

        .portal-menu a i {
            width: 20px;
            font-size: 17px;
        }

        .portal-menu a:hover {
            background: #f1f5ff;
            color: #0d6efd;
        }

        .portal-menu a.active {
            background: #e8f1ff;
            color: #0d6efd;
            font-weight: 600;
        }


        /* =====================================================
           MAIN
        ===================================================== */

        .portal-main {
            margin-left: 250px;
            padding-top: 64px;
            min-height: 100vh;
        }

        .portal-content {
            padding: 30px;
        }


        /* =====================================================
           CARD
        ===================================================== */

        .portal-card {
            border: 0;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, .05);
        }

        .stat-card {
            border: 0;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, .05);
            height: 100%;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 22px;
        }


        /* =====================================================
           FOOTER
        ===================================================== */

        .portal-footer {
            color: #6c757d;
            font-size: 13px;
            padding: 0 30px 25px;
            margin-left: 250px;
        }


        /* =====================================================
           MOBILE
        ===================================================== */

        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .4);
            z-index: 1010;
        }


        @media (max-width: 991.98px) {

            .portal-sidebar {
                transform: translateX(-100%);
                transition: transform .25s ease;
            }

            .portal-sidebar.show {
                transform: translateX(0);
            }

            .portal-main {
                margin-left: 0;
            }

            .portal-footer {
                margin-left: 0;
            }

            .sidebar-overlay.show {
                display: block;
            }

            .portal-content {
                padding: 20px 15px;
            }

        }


        @media (min-width: 992px) {

            .mobile-menu-button {
                display: none;
            }

        }
    </style>


    @stack('styles')

</head>

<body>


    {{-- =============================================================
     NAVBAR
============================================================= --}}

    @include('portal.layouts.navbar')


    {{-- =============================================================
     SIDEBAR
============================================================= --}}

    @include('portal.layouts.sidebar')


    {{-- =============================================================
     MAIN CONTENT
============================================================= --}}

    <div class="portal-main">

        <main class="portal-content">


            {{-- SUCCESS --}}
            @if(session('success'))

            <div class="alert alert-success alert-dismissible fade show">

                <i class="bi bi-check-circle me-2"></i>

                {{ session('success') }}

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>

            </div>

            @endif


            {{-- ERROR --}}
            @if(session('error'))

            <div class="alert alert-danger alert-dismissible fade show">

                <i class="bi bi-exclamation-circle me-2"></i>

                {{ session('error') }}

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>

            </div>

            @endif


            @yield('content')

        </main>


        {{-- FOOTER --}}
        <footer class="portal-footer text-center">

            © {{ date('Y') }} DS.Net
            <br>

            Layanan Internet & Teknologi Informasi

        </footer>

    </div>


    {{-- =============================================================
     BOOTSTRAP JS
============================================================= --}}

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


    {{-- =============================================================
     SIDEBAR SCRIPT
============================================================= --}}

    <script>
        function togglePortalSidebar() {
            const sidebar =
                document.getElementById('portalSidebar');

            const overlay =
                document.getElementById('sidebarOverlay');

            if (!sidebar || !overlay) {
                return;
            }

            sidebar.classList.toggle('show');

            overlay.classList.toggle('show');
        }


        /*
        |--------------------------------------------------------------------------
        | TUTUP SIDEBAR MOBILE SETELAH MEMILIH MENU
        |--------------------------------------------------------------------------
        */

        document.addEventListener(
            'DOMContentLoaded',
            function() {

                const sidebar =
                    document.getElementById('portalSidebar');

                if (!sidebar) {
                    return;
                }

                sidebar
                    .querySelectorAll('a')
                    .forEach(function(link) {

                        link.addEventListener(
                            'click',
                            function() {

                                if (window.innerWidth < 992) {

                                    sidebar.classList.remove('show');

                                    const overlay =
                                        document.getElementById(
                                            'sidebarOverlay'
                                        );

                                    if (overlay) {
                                        overlay.classList.remove('show');
                                    }

                                }

                            }
                        );

                    });

            }
        );
    </script>


    @stack('scripts')

</body>

</html>