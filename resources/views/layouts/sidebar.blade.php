<aside class="main-sidebar" id="mainSidebar">

    {{-- ========================================================= --}}
    {{-- BRAND --}}
    {{-- ========================================================= --}}

    <div class="sidebar-brand">

        <a href="{{ route('dashboard') }}" class="brand-link">

            <div class="brand-logo">
                <i class="bi bi-router-fill"></i>
            </div>

            <div class="brand-text-wrapper">

                <span class="brand-text">
                    DS Net
                </span>

                <small>
                    Billing Management
                </small>

            </div>

        </a>

    </div>


    {{-- ========================================================= --}}
    {{-- USER --}}
    {{-- ========================================================= --}}

    @auth

    <div class="sidebar-user">

        <div class="sidebar-avatar">
            <i class="bi bi-person-fill"></i>
        </div>

        <div class="sidebar-user-info">

            <strong>
                {{ auth()->user()->nama_admin
                    ?? auth()->user()->name
                    ?? 'Administrator' }}
            </strong>

            <small>
                <span class="status-dot"></span>
                {{ auth()->user()->role ?? 'Admin' }}
            </small>

        </div>

    </div>

    @endauth


    {{-- ========================================================= --}}
    {{-- MENU --}}
    {{-- ========================================================= --}}

    <div class="sidebar-menu">

        {{-- UTAMA --}}
        <div class="menu-section">
            UTAMA
        </div>


        {{-- DASHBOARD --}}
        <a
            href="{{ route('dashboard') }}"
            class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">

            <i class="bi bi-grid-1x2-fill"></i>

            <span>
                Dashboard
            </span>

        </a>


        {{-- PELANGGAN --}}
        <div class="menu-section">
            PELANGGAN
        </div>


        <a
            href="{{ route('pelanggan.index') }}"
            class="sidebar-link {{ request()->routeIs('pelanggan.*') ? 'active' : '' }}">

            <i class="bi bi-people-fill"></i>

            <span>
                Pelanggan
            </span>

        </a>


        {{-- KEUANGAN --}}
        <div class="menu-section">
            KEUANGAN
        </div>


        {{-- INVOICE --}}
        <a
            href="{{ route('invoice.index') }}"
            class="sidebar-link {{ request()->routeIs('invoice.*') ? 'active' : '' }}">

            <i class="bi bi-receipt"></i>

            <span>
                Invoice
            </span>

        </a>


        {{-- PENGELUARAN --}}
        <a
            href="{{ route('pengeluaran.index') }}"
            class="sidebar-link {{ request()->routeIs('pengeluaran.*') ? 'active' : '' }}">

            <i class="bi bi-wallet2"></i>

            <span>
                Pengeluaran
            </span>

        </a>


        {{-- LAPORAN --}}
        <div class="menu-section">
            LAPORAN
        </div>


        <a
            href="{{ route('laporan.keuangan') }}"
            class="sidebar-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">

            <i class="bi bi-bar-chart-fill"></i>

            <span>
                Laporan Keuangan
            </span>

        </a>

    </div>


    {{-- ========================================================= --}}
    {{-- FOOTER / LOGOUT --}}
    {{-- ========================================================= --}}

    <div class="sidebar-footer">

        @auth

        <form
            method="POST"
            action="{{ route('logout') }}">

            @csrf

            <button
                type="submit"
                class="sidebar-logout">

                <i class="bi bi-box-arrow-right"></i>

                <span>
                    Keluar
                </span>

            </button>

        </form>

        @endauth

    </div>

</aside>