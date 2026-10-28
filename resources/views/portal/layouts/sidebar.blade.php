{{-- =============================================================
     SIDEBAR PORTAL PELANGGAN
============================================================= --}}

@if(session('pelanggan_id'))

<aside
    class="portal-sidebar"
    id="portalSidebar">

    {{-- =====================================================
             PROFILE
        ====================================================== --}}

    <div class="portal-profile">

        <div class="d-flex align-items-center gap-3">

            <div class="portal-profile-icon">

                <i class="bi bi-person"></i>

            </div>

            <div class="overflow-hidden">

                <div class="portal-profile-name text-truncate">

                    {{ session('pelanggan_nama') }}

                </div>

                <div class="portal-profile-number">

                    {{ session('pelanggan_no') }}

                </div>

            </div>

        </div>

    </div>


    {{-- =====================================================
             MENU
        ====================================================== --}}

    <div class="portal-menu-title">

        Menu Pelanggan

    </div>


    <ul class="portal-menu">

        {{-- DASHBOARD --}}
        <li>

            <a
                href="{{ route('portal.dashboard') }}"
                class="{{ request()->routeIs('portal.dashboard') ? 'active' : '' }}">

                <i class="bi bi-speedometer2"></i>

                <span>
                    Dashboard
                </span>

            </a>

        </li>


        {{-- PROFIL --}}
        <li>
            <a
                href="{{ route('portal.profile') }}"
                class="{{ request()->routeIs('portal.profile*') ? 'active' : '' }}">
                <i class="bi bi-person"></i>
                <span>Profil Saya</span>
            </a>
        </li>


        {{-- TAGIHAN --}}
        <li>
            <a
                href="{{ route('portal.tagihan') }}"
                class="{{ request()->routeIs('portal.tagihan*') ? 'active' : '' }}">
                <i class="bi bi-receipt"></i>
                <span>Tagihan</span>
            </a>
        </li>


        {{-- BANDWIDTH --}}
        <li>

            <a
                href="#"
                class="{{ request()->routeIs('portal.bandwidth*') ? 'active' : '' }}">

                <i class="bi bi-speedometer"></i>

                <span>
                    Bandwidth
                </span>

            </a>

        </li>


        {{-- PASSWORD --}}
        <li>

            <a
                href="#"
                class="{{ request()->routeIs('portal.password*') ? 'active' : '' }}">

                <i class="bi bi-key"></i>

                <span>
                    Ganti Password
                </span>

            </a>

        </li>

    </ul>


    <hr class="my-4">


    {{-- =====================================================
             STATUS LAYANAN
        ====================================================== --}}

    <div class="px-2">

        <div class="small text-muted mb-2">

            Status Layanan

        </div>

        <div>

            <span class="badge bg-success">

                <i class="bi bi-check-circle me-1"></i>

                Aktif

            </span>

        </div>

    </div>

</aside>


{{-- OVERLAY MOBILE --}}
<div
    class="sidebar-overlay"
    id="sidebarOverlay"
    onclick="togglePortalSidebar()"></div>

@endif