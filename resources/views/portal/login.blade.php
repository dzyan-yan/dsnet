@extends('portal.layouts.app')

@section('title', 'Login Pelanggan | DS.Net')

@section('content')

<style>
    :root {
        --ds-primary: #1264e8;
        --ds-secondary: #08b5e8;
        --ds-dark: #092957;
        --ds-muted: #7183a4;
        --ds-border: #dce6f4;
        --ds-bg: #f1f6ff;
    }

    .login-page {
        min-height: calc(100vh - 70px);
        padding: 35px 15px;
        background:
            radial-gradient(circle at 5% 5%, #dceaff 0, transparent 30%),
            radial-gradient(circle at 95% 95%, #d9eaff 0, transparent 28%),
            var(--ds-bg);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .login-wrapper {
        width: 100%;
        max-width: 1200px;
        display: grid;
        grid-template-columns: 1fr 0.95fr;
        gap: 22px;
        align-items: stretch;
    }

    /* PANEL INFORMASI */

    .login-info {
        position: relative;
        overflow: hidden;
        min-height: 690px;
        padding: 42px;
        border-radius: 24px;
        color: #fff;
        background: linear-gradient(145deg,
                #071f48 0%,
                #103d7d 55%,
                #0875d9 100%);
        box-shadow: 0 20px 55px rgba(15, 55, 115, 0.18);
        display: flex;
        flex-direction: column;
    }

    .login-info::before {
        content: "";
        position: absolute;
        width: 340px;
        height: 340px;
        top: -160px;
        right: -100px;
        border-radius: 50%;
        background: rgba(90, 170, 255, 0.12);
    }

    .login-info::after {
        content: "";
        position: absolute;
        width: 300px;
        height: 300px;
        right: -100px;
        bottom: -160px;
        border-radius: 50%;
        border: 45px solid rgba(255, 255, 255, 0.06);
    }

    .ds-logo {
        display: inline-flex;
        align-items: center;
        gap: 13px;
        position: relative;
        z-index: 1;
    }

    .ds-logo-icon {
        font-size: 45px;
        color: #43d2ff;
        line-height: 1;
    }

    .ds-logo-name {
        font-size: 31px;
        font-weight: 800;
        letter-spacing: -1px;
        line-height: 1.1;
    }

    .ds-logo-name span {
        color: #36ccff;
    }

    .ds-logo-caption {
        font-size: 12px;
        letter-spacing: 2px;
        color: #c8ddff;
        margin-top: 5px;
    }

    .info-content {
        position: relative;
        z-index: 1;
        margin-top: 55px;
    }

    .info-content h1 {
        font-size: clamp(30px, 3vw, 42px);
        font-weight: 800;
        line-height: 1.2;
        letter-spacing: -1px;
        margin-bottom: 20px;
    }

    .info-content h1 span {
        color: #42d2ff;
    }

    .info-description {
        color: #d8e7ff;
        line-height: 1.8;
        font-size: 15px;
        max-width: 450px;
        margin-bottom: 30px;
    }

    .feature-list {
        display: grid;
        gap: 21px;
    }

    .feature-item {
        display: flex;
        gap: 15px;
        align-items: flex-start;
    }

    .feature-icon {
        flex-shrink: 0;
        width: 49px;
        height: 49px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(55, 170, 255, 0.22);
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 15px;
        font-size: 22px;
        color: #fff;
    }

    .feature-item h6 {
        font-size: 15px;
        font-weight: 700;
        margin: 2px 0 5px;
    }

    .feature-item p {
        font-size: 13px;
        color: #c5dbff;
        line-height: 1.65;
        margin: 0;
    }

    .info-bottom {
        position: relative;
        z-index: 1;
        margin-top: auto;
        padding-top: 45px;
    }

    .info-bottom-line {
        height: 1px;
        background: rgba(255, 255, 255, 0.18);
        margin-bottom: 17px;
    }

    .info-bottom p {
        color: #d6e7ff;
        font-size: 13px;
        margin: 0;
    }

    /* PANEL LOGIN */

    .login-panel {
        padding: 42px;
        border-radius: 24px;
        background: rgba(255, 255, 255, 0.96);
        border: 1px solid rgba(255, 255, 255, 0.9);
        box-shadow: 0 20px 55px rgba(15, 55, 115, 0.10);
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .login-heading {
        text-align: center;
        margin-bottom: 34px;
    }

    .login-heading-icon {
        width: 76px;
        height: 76px;
        margin: 0 auto 20px;
        border-radius: 23px;
        display: flex;
        justify-content: center;
        align-items: center;
        color: #fff;
        font-size: 34px;
        background: linear-gradient(135deg,
                var(--ds-primary),
                var(--ds-secondary));
        box-shadow: 0 12px 25px rgba(18, 100, 232, 0.22);
    }

    .login-heading h2 {
        color: var(--ds-dark);
        font-size: 29px;
        font-weight: 800;
        letter-spacing: -0.7px;
        margin-bottom: 9px;
    }

    .login-heading p {
        color: var(--ds-muted);
        font-size: 14px;
        margin: 0;
    }

    .heading-line {
        width: 52px;
        height: 4px;
        border-radius: 20px;
        background: linear-gradient(90deg,
                var(--ds-primary),
                var(--ds-secondary));
        margin: 19px auto 0;
    }

    .login-form .form-label {
        color: #17365f;
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 9px;
    }

    .login-input-group {
        min-height: 54px;
        border: 1px solid var(--ds-border);
        border-radius: 13px;
        overflow: hidden;
        background: #fff;
        transition: border-color .2s, box-shadow .2s;
    }

    .login-input-group:focus-within {
        border-color: var(--ds-primary);
        box-shadow: 0 0 0 4px rgba(18, 100, 232, 0.09);
    }

    .login-input-group .input-group-text {
        border: 0;
        background: #f0f5ff;
        color: #5475a8;
        margin: 7px;
        border-radius: 9px !important;
        width: 38px;
        justify-content: center;
    }

    .login-input-group .form-control {
        border: 0;
        box-shadow: none;
        background: transparent;
        color: var(--ds-dark);
        font-size: 14px;
        padding: 13px 10px;
    }

    .login-input-group .form-control::placeholder {
        color: #a1aec4;
    }

    .login-input-group .password-toggle {
        border: 0;
        color: #7183a4;
        background: transparent;
        padding: 0 16px;
    }

    .login-input-group .password-toggle:hover {
        color: var(--ds-primary);
    }

    .login-submit {
        position: relative;
        width: 100%;
        min-height: 54px;
        border: 0;
        border-radius: 13px;
        background: linear-gradient(110deg,
                #1264e8,
                #168cf3);
        color: #fff;
        font-size: 16px;
        font-weight: 700;
        box-shadow: 0 10px 20px rgba(18, 100, 232, 0.20);
        transition: transform .2s, box-shadow .2s;
    }

    .login-submit:hover {
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 14px 25px rgba(18, 100, 232, 0.28);
    }

    .login-submit:active {
        transform: translateY(0);
    }

    .login-security {
        display: flex;
        gap: 13px;
        align-items: center;
        padding: 16px;
        margin-top: 25px;
        border-radius: 14px;
        background: #f0f6ff;
        border: 1px solid #e3edff;
    }

    .login-security-icon {
        font-size: 27px;
        color: var(--ds-primary);
    }

    .login-security h6 {
        color: #174b91;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .login-security p {
        color: #7183a4;
        font-size: 12px;
        line-height: 1.6;
        margin: 0;
    }

    .login-footer {
        text-align: center;
        margin-top: 30px;
    }

    .login-footer-brand {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: var(--ds-primary);
        font-size: 22px;
        font-weight: 800;
    }

    .login-footer p {
        font-size: 12px;
        color: var(--ds-muted);
        line-height: 1.8;
        margin: 10px 0 0;
    }

    .login-footer a {
        color: var(--ds-primary);
        text-decoration: none;
    }

    .login-footer a:hover {
        text-decoration: underline;
    }

    /* RESPONSIVE */

    @media (max-width: 991.98px) {
        .login-wrapper {
            max-width: 600px;
            grid-template-columns: 1fr;
        }

        .login-info {
            min-height: auto;
            padding: 32px;
        }

        .info-content {
            margin-top: 35px;
        }

        .info-content h1 {
            font-size: 32px;
        }

        .info-bottom {
            padding-top: 30px;
        }

        .login-panel {
            padding: 35px;
        }
    }

    @media (max-width: 575.98px) {
        .login-page {
            padding: 18px 12px;
        }

        .login-info,
        .login-panel {
            padding: 25px 20px;
            border-radius: 18px;
        }

        .ds-logo-name {
            font-size: 27px;
        }

        .info-content {
            margin-top: 30px;
        }

        .info-content h1 {
            font-size: 29px;
        }

        .login-heading h2 {
            font-size: 25px;
        }

        .login-heading-icon {
            width: 65px;
            height: 65px;
            font-size: 29px;
        }

        .feature-list {
            gap: 18px;
        }
    }
</style>

<div class="login-page">

    <div class="login-wrapper">

        {{-- ==========================================
             PANEL INFORMASI DS.NET
        =========================================== --}}
        <section class="login-info">

            {{-- LOGO --}}
            <div class="ds-logo">

                <div class="ds-logo-icon">
                    <i class="bi bi-wifi"></i>
                </div>

                <div>
                    <div class="ds-logo-name">
                        DS<span>.Net</span>
                    </div>

                    <div class="ds-logo-caption">
                        RT/RW NET
                    </div>
                </div>

            </div>

            {{-- HEADING --}}
            <div class="info-content">

                <h1>
                    Selamat Datang di
                    Portal Pelanggan
                    <span>DS.Net</span>
                </h1>

                <p class="info-description">
                    Kelola layanan internet Anda dengan mudah.
                    Cek tagihan, riwayat pembayaran, dan informasi
                    layanan dalam satu tempat.
                </p>

                {{-- FITUR --}}
                <div class="feature-list">

                    <div class="feature-item">

                        <div class="feature-icon">
                            <i class="bi bi-receipt"></i>
                        </div>

                        <div>
                            <h6>Cek Tagihan</h6>
                            <p>
                                Lihat tagihan internet Anda
                                dengan mudah dan cepat.
                            </p>
                        </div>

                    </div>

                    <div class="feature-item">

                        <div class="feature-icon">
                            <i class="bi bi-clock-history"></i>
                        </div>

                        <div>
                            <h6>Riwayat Pembayaran</h6>
                            <p>
                                Pantau informasi pembayaran
                                layanan internet Anda.
                            </p>
                        </div>

                    </div>

                    <div class="feature-item">

                        <div class="feature-icon">
                            <i class="bi bi-person-circle"></i>
                        </div>

                        <div>
                            <h6>Informasi Akun</h6>
                            <p>
                                Kelola profil dan data
                                pelanggan Anda.
                            </p>
                        </div>

                    </div>

                    <div class="feature-item">

                        <div class="feature-icon">
                            <i class="bi bi-globe2"></i>
                        </div>

                        <div>
                            <h6>Informasi Layanan</h6>
                            <p>
                                Nikmati kemudahan akses
                                portal pelanggan DS.Net.
                            </p>
                        </div>

                    </div>

                </div>

            </div>

            {{-- FOOTER PANEL --}}
            <div class="info-bottom">

                <div class="info-bottom-line"></div>

                <p>
                    <i class="bi bi-wifi me-2"></i>
                    Internet Cepat untuk Masa Depan
                </p>

            </div>

        </section>


        {{-- ==========================================
             PANEL FORM LOGIN
        =========================================== --}}
        <section class="login-panel">

            {{-- HEADING LOGIN --}}
            <div class="login-heading">

                <div class="login-heading-icon">
                    <i class="bi bi-wifi"></i>
                </div>

                <h2>Login Pelanggan</h2>

                <p>
                    Masuk ke portal pelanggan DS.Net
                </p>

                <div class="heading-line"></div>

            </div>


            {{-- PESAN SUKSES --}}
            @if (session('success'))

            <div class="alert alert-success border-0 rounded-3 mb-4">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('success') }}
            </div>

            @endif


            {{-- PESAN ERROR --}}
            @if (session('error'))

            <div class="alert alert-danger border-0 rounded-3 mb-4">
                <i class="bi bi-exclamation-circle me-2"></i>
                {{ session('error') }}
            </div>

            @endif


            {{-- VALIDASI ERROR --}}
            @if ($errors->any())

            <div class="alert alert-danger border-0 rounded-3 mb-4">
                <div class="fw-bold mb-1">
                    Login belum dapat diproses.
                </div>

                <ul class="mb-0 ps-3 small">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>

            @endif


            {{-- FORM LOGIN --}}
            <form
                action="{{ route('portal.login.process') }}"
                method="POST"
                class="login-form">

                @csrf

                {{-- NOMOR PELANGGAN --}}
                <div class="mb-4">

                    <label
                        for="no_pelanggan"
                        class="form-label">
                        Nomor Pelanggan
                    </label>

                    <div class="input-group login-input-group">

                        <span class="input-group-text">
                            <i class="bi bi-person-badge"></i>
                        </span>

                        <input
                            type="text"
                            class="form-control"
                            id="no_pelanggan"
                            name="no_pelanggan"
                            value="{{ old('no_pelanggan') }}"
                            placeholder="Masukkan nomor pelanggan"
                            autocomplete="username"
                            autofocus
                            required>

                    </div>

                    @error('no_pelanggan')
                    <div class="text-danger small mt-2">
                        <i class="bi bi-exclamation-circle me-1"></i>
                        {{ $message }}
                    </div>
                    @enderror

                </div>


                {{-- PASSWORD --}}
                <div class="mb-4">

                    <label
                        for="password"
                        class="form-label">
                        Password
                    </label>

                    <div class="input-group login-input-group">

                        <span class="input-group-text">
                            <i class="bi bi-lock"></i>
                        </span>

                        <input
                            type="password"
                            class="form-control"
                            id="password"
                            name="password"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required>

                        <button
                            type="button"
                            class="password-toggle"
                            onclick="togglePassword()"
                            aria-label="Tampilkan atau sembunyikan password">

                            <i
                                class="bi bi-eye"
                                id="passwordIcon"></i>

                        </button>

                    </div>

                    @error('password')
                    <div class="text-danger small mt-2">
                        <i class="bi bi-exclamation-circle me-1"></i>
                        {{ $message }}
                    </div>
                    @enderror

                </div>


                {{-- TOMBOL LOGIN --}}
                <div class="d-grid">

                    <button
                        type="submit"
                        class="btn login-submit">

                        <i class="bi bi-box-arrow-in-right me-2"></i>
                        Login ke Portal

                    </button>

                </div>

            </form>


            {{-- KEAMANAN --}}
            <div class="login-security">

                <div class="login-security-icon">
                    <i class="bi bi-shield-check"></i>
                </div>

                <div>

                    <h6>Aman &amp; Terpercaya</h6>

                    <p>
                        Jaga kerahasiaan nomor pelanggan dan password
                        Anda. Jangan bagikan informasi login kepada orang lain.
                    </p>

                </div>

            </div>


            {{-- FOOTER LOGIN --}}
            <div class="login-footer">

                <div class="login-footer-brand">
                    <i class="bi bi-wifi"></i>
                    <span>DS.Net</span>
                </div>

                <p>
                    Portal Pelanggan DS.Net<br>

                    Lebih Mudah
                    <span class="mx-1">•</span>
                    Lebih Cepat
                    <span class="mx-1">•</span>
                    Lebih Dekat
                </p>

            </div>

        </section>

    </div>

</div>

@endsection


@push('scripts')

<script>
    function togglePassword() {
        const password = document.getElementById('password');
        const icon = document.getElementById('passwordIcon');

        if (!password || !icon) {
            return;
        }

        if (password.type === 'password') {
            password.type = 'text';

            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        } else {
            password.type = 'password';

            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    }
</script>

@endpush