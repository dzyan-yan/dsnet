{{-- =============================================================
     NAVBAR PORTAL PELANGGAN
============================================================= --}}

<nav class="navbar portal-navbar">

    <div class="container-fluid px-3 px-lg-4">

        <div class="d-flex align-items-center gap-3">

            {{-- MOBILE MENU --}}
            <button
                type="button"
                class="btn btn-link text-white p-0 mobile-menu-button"
                onclick="togglePortalSidebar()"
                aria-label="Buka menu">
                <i class="bi bi-list fs-3"></i>
            </button>


            {{-- LOGO --}}
            <a
                class="navbar-brand"
                href="{{ route('portal.dashboard') }}">

                <i class="bi bi-wifi me-2"></i>

                DS.Net

            </a>

        </div>


        {{-- USER --}}
        @if(session('pelanggan_id'))

        <div class="d-flex align-items-center gap-3">

            <div class="portal-user d-none d-md-block">

                <i class="bi bi-person-circle me-1"></i>

                {{ session('pelanggan_nama') }}

            </div>


            {{-- LOGOUT --}}
            <form
                action="{{ route('portal.logout') }}"
                method="POST"
                class="m-0">

                @csrf

                <button
                    type="submit"
                    class="btn btn-light btn-sm">

                    <i class="bi bi-box-arrow-right me-1"></i>

                    Logout

                </button>

            </form>

        </div>

        @endif

    </div>

</nav>