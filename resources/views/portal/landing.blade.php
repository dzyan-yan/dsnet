<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>DS.Net | Internet Cepat dan Stabil</title>

    <meta name="description"
        content="DS.Net menyediakan layanan internet yang cepat, stabil, dan terjangkau. Akses portal pelanggan untuk memeriksa tagihan dan informasi layanan Anda.">

    <meta name="theme-color" content="#071a36">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
        rel="stylesheet">

    <style>
        :root {
            --navy: #071a36;
            --navy-light: #102c53;
            --blue: #2563eb;
            --blue-light: #eff6ff;
            --cyan: #38bdf8;
            --text: #172b4d;
            --muted: #64748b;
            --border: #e5edf7;
            --white: #ffffff;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 90px;
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            color: var(--text);
            background: #ffffff;
            -webkit-font-smoothing: antialiased;
        }

        a {
            text-decoration: none;
        }

        .navbar {
            background: rgba(255, 255, 255, 0.96);
            border-bottom: 1px solid #edf2f7;
            backdrop-filter: blur(14px);
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 11px;
            color: var(--navy);
            font-size: 23px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .brand-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 43px;
            height: 43px;
            border-radius: 13px;
            color: white;
            background: linear-gradient(135deg, #2563eb, #06b6d4);
            font-size: 23px;
        }

        .navbar .nav-link {
            color: #475569;
            font-size: 13px;
            font-weight: 600;
            padding: 12px 15px !important;
        }

        .navbar .nav-link:hover {
            color: var(--blue);
        }

        .btn-login {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 12px 21px;
            border: none;
            border-radius: 10px;
            background: var(--blue);
            color: white;
            font-size: 13px;
            font-weight: 700;
            transition: 0.2s ease;
        }

        .btn-login:hover {
            color: white;
            background: #1d4ed8;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.2);
        }

        /* HERO */

        .hero {
            position: relative;
            overflow: hidden;
            padding: 100px 0 90px;
            color: white;
            background:
                radial-gradient(circle at 85% 20%,
                    rgba(37, 99, 235, 0.28),
                    transparent 32%),
                linear-gradient(135deg, #06152e 0%, #0b2448 55%, #102e58 100%);
        }

        .hero::before {
            position: absolute;
            top: -150px;
            right: -100px;
            width: 500px;
            height: 500px;
            border: 1px solid rgba(255, 255, 255, 0.07);
            border-radius: 50%;
            content: "";
        }

        .hero::after {
            position: absolute;
            right: -20px;
            bottom: -280px;
            width: 600px;
            height: 600px;
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: 50%;
            content: "";
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-label {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 9px 14px;
            border: 1px solid rgba(125, 211, 252, 0.23);
            border-radius: 50px;
            background: rgba(56, 189, 248, 0.09);
            color: #bae6fd;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #38bdf8;
            box-shadow: 0 0 12px rgba(56, 189, 248, 0.8);
        }

        .hero h1 {
            max-width: 650px;
            margin: 26px 0 20px;
            font-size: clamp(37px, 5vw, 60px);
            font-weight: 800;
            line-height: 1.14;
            letter-spacing: -2.7px;
        }

        .hero h1 span {
            color: #60a5fa;
        }

        .hero-description {
            max-width: 510px;
            color: #cbd5e1;
            font-size: 15px;
            line-height: 1.9;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 13px;
            margin-top: 31px;
        }

        .btn-hero-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 15px 22px;
            border-radius: 11px;
            background: #3b82f6;
            color: white;
            font-size: 13px;
            font-weight: 700;
            transition: 0.2s ease;
        }

        .btn-hero-primary:hover {
            color: white;
            background: #2563eb;
            transform: translateY(-2px);
        }

        .btn-hero-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 15px 22px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 11px;
            color: white;
            font-size: 13px;
            font-weight: 600;
            transition: 0.2s ease;
        }

        .btn-hero-secondary:hover {
            color: white;
            background: rgba(255, 255, 255, 0.08);
        }

        .hero-note {
            margin-top: 24px;
            color: #a9bad0;
            font-size: 11px;
        }

        /* HERO VISUAL */

        .network-visual {
            position: relative;
            display: flex;
            min-height: 380px;
            align-items: center;
            justify-content: center;
        }

        .network-circle {
            position: absolute;
            width: 320px;
            height: 320px;
            border: 1px solid rgba(125, 211, 252, 0.17);
            border-radius: 50%;
        }

        .network-circle.circle-two {
            width: 250px;
            height: 250px;
            border-color: rgba(125, 211, 252, 0.24);
        }

        .network-circle.circle-three {
            width: 180px;
            height: 180px;
            border-color: rgba(125, 211, 252, 0.30);
        }

        .network-core {
            position: relative;
            z-index: 2;
            display: flex;
            width: 112px;
            height: 112px;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 30px;
            background: linear-gradient(135deg, #2563eb, #0891b2);
            box-shadow: 0 0 65px rgba(37, 99, 235, 0.4);
            color: white;
        }

        .network-core i {
            font-size: 42px;
        }

        .network-core span {
            margin-top: 3px;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .floating-card {
            position: absolute;
            z-index: 3;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px 17px;
            border: 1px solid rgba(255, 255, 255, 0.13);
            border-radius: 15px;
            background: rgba(15, 39, 72, 0.91);
            box-shadow: 0 15px 45px rgba(0, 0, 0, 0.14);
            backdrop-filter: blur(10px);
        }

        .floating-card.card-one {
            top: 32px;
            right: -3px;
        }

        .floating-card.card-two {
            bottom: 40px;
            left: -3px;
        }

        .floating-icon {
            display: flex;
            width: 42px;
            height: 42px;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: rgba(56, 189, 248, 0.13);
            color: #7dd3fc;
            font-size: 20px;
        }

        .floating-card strong {
            display: block;
            color: white;
            font-size: 12px;
        }

        .floating-card small {
            display: block;
            margin-top: 5px;
            color: #b5c4d8;
            font-size: 10px;
        }

        /* SECTION */

        .section {
            padding: 85px 0;
        }

        .section-label {
            color: var(--blue);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.6px;
            text-transform: uppercase;
        }

        .section-title {
            margin: 14px 0;
            color: var(--navy);
            font-size: clamp(27px, 3vw, 38px);
            font-weight: 800;
            letter-spacing: -1.5px;
        }

        .section-description {
            max-width: 600px;
            margin: 0 auto;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.9;
        }

        /* FEATURES */

        .feature-card {
            height: 100%;
            padding: 28px 25px;
            border: 1px solid var(--border);
            border-radius: 17px;
            background: white;
            transition: 0.25s ease;
        }

        .feature-card:hover {
            border-color: #bfdbfe;
            box-shadow: 0 15px 40px rgba(15, 39, 72, 0.07);
            transform: translateY(-5px);
        }

        .feature-icon {
            display: flex;
            width: 52px;
            height: 52px;
            align-items: center;
            justify-content: center;
            margin-bottom: 23px;
            border-radius: 15px;
            background: var(--blue-light);
            color: var(--blue);
            font-size: 25px;
        }

        .feature-card h3 {
            margin-bottom: 12px;
            color: var(--navy);
            font-size: 16px;
            font-weight: 800;
        }

        .feature-card p {
            margin-bottom: 0;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.9;
        }

        /* PORTAL */

        .portal-section {
            background: #f7faff;
        }

        .portal-box {
            overflow: hidden;
            border: 1px solid #e0eaf8;
            border-radius: 25px;
            background: white;
            box-shadow: 0 20px 60px rgba(15, 39, 72, 0.05);
        }

        .portal-copy {
            padding: 45px;
        }

        .portal-copy h2 {
            margin: 17px 0;
            color: var(--navy);
            font-size: 32px;
            font-weight: 800;
            letter-spacing: -1.3px;
        }

        .portal-copy p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.9;
        }

        .portal-list {
            margin: 25px 0;
            padding: 0;
            list-style: none;
        }

        .portal-list li {
            display: flex;
            align-items: center;
            gap: 11px;
            margin-bottom: 15px;
            color: #334155;
            font-size: 12px;
            font-weight: 600;
        }

        .portal-list i {
            color: #16a34a;
            font-size: 17px;
        }

        .portal-preview {
            display: flex;
            min-height: 420px;
            flex-direction: column;
            justify-content: center;
            padding: 40px;
            background:
                radial-gradient(circle at 100% 0%, #bfdbfe, transparent 38%),
                linear-gradient(145deg, #eff6ff, #f8fafc);
        }

        .preview-window {
            overflow: hidden;
            border: 1px solid #e1eaf6;
            border-radius: 18px;
            background: white;
            box-shadow: 0 20px 50px rgba(15, 39, 72, 0.1);
        }

        .preview-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 20px;
            border-bottom: 1px solid #edf2f7;
        }

        .preview-brand {
            display: flex;
            align-items: center;
            gap: 9px;
            color: var(--navy);
            font-size: 13px;
            font-weight: 800;
        }

        .preview-brand i {
            color: var(--blue);
            font-size: 22px;
        }

        .preview-avatar {
            display: flex;
            width: 34px;
            height: 34px;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #dbeafe;
            color: var(--blue);
        }

        .preview-body {
            padding: 22px;
        }

        .preview-greeting {
            margin-bottom: 5px;
            color: var(--navy);
            font-size: 17px;
            font-weight: 800;
        }

        .preview-subtitle {
            color: #94a3b8;
            font-size: 10px;
        }

        .preview-balance {
            margin-top: 20px;
            padding: 21px;
            border-radius: 13px;
            background: linear-gradient(120deg, #1d4ed8, #0891b2);
            color: white;
        }

        .preview-balance small {
            font-size: 10px;
            opacity: 0.85;
        }

        .preview-balance strong {
            display: block;
            margin-top: 9px;
            font-size: 23px;
        }

        .preview-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            margin-top: 14px;
        }

        .preview-item {
            padding: 17px 14px;
            border: 1px solid #e7eef7;
            border-radius: 12px;
        }

        .preview-item i {
            color: var(--blue);
            font-size: 21px;
        }

        .preview-item strong {
            display: block;
            margin-top: 10px;
            color: var(--navy);
            font-size: 11px;
        }

        .preview-item small {
            display: block;
            margin-top: 4px;
            color: #94a3b8;
            font-size: 9px;
        }

        /* CTA */

        .cta-section {
            padding: 70px 0;
        }

        .cta-box {
            position: relative;
            overflow: hidden;
            padding: 55px 30px;
            border-radius: 22px;
            background:
                radial-gradient(circle at 100% 0%, rgba(56, 189, 248, 0.2), transparent 35%),
                linear-gradient(135deg, #071a36, #123766);
            text-align: center;
            color: white;
        }

        .cta-box h2 {
            margin: 13px 0;
            font-size: clamp(26px, 3vw, 36px);
            font-weight: 800;
            letter-spacing: -1px;
        }

        .cta-box p {
            max-width: 570px;
            margin: 0 auto 25px;
            color: #cbd5e1;
            font-size: 13px;
            line-height: 1.9;
        }

        /* FOOTER */

        .footer {
            padding: 35px 0;
            border-top: 1px solid #e8eef6;
            background: white;
        }

        .footer-brand {
            color: var(--navy);
            font-size: 19px;
            font-weight: 800;
        }

        .footer p {
            margin: 8px 0 0;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.8;
        }

        .footer-links {
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-end;
            gap: 20px;
        }

        .footer-links a {
            color: #64748b;
            font-size: 11px;
            font-weight: 600;
        }

        .footer-links a:hover {
            color: var(--blue);
        }

        @media (max-width: 991px) {
            .hero {
                padding: 75px 0 55px;
            }

            .hero h1 {
                letter-spacing: -1.7px;
            }

            .network-visual {
                min-height: 330px;
                margin-top: 35px;
            }

            .portal-copy {
                padding: 30px;
            }

            .portal-preview {
                min-height: 380px;
                padding: 25px;
            }
        }

        @media (max-width: 575px) {
            .section {
                padding: 60px 0;
            }

            .hero {
                padding: 65px 0 45px;
            }

            .hero h1 {
                font-size: 39px;
            }

            .hero-description {
                font-size: 13px;
            }

            .hero-actions a {
                width: 100%;
            }

            .network-visual {
                min-height: 290px;
            }

            .network-circle {
                width: 250px;
                height: 250px;
            }

            .network-circle.circle-two {
                width: 200px;
                height: 200px;
            }

            .network-circle.circle-three {
                width: 145px;
                height: 145px;
            }

            .floating-card {
                padding: 10px;
            }

            .floating-card.card-one {
                right: -4px;
            }

            .floating-card.card-two {
                left: -4px;
            }

            .floating-icon {
                width: 34px;
                height: 34px;
                font-size: 17px;
            }

            .floating-card strong {
                font-size: 10px;
            }

            .floating-card small {
                font-size: 9px;
            }

            .portal-copy {
                padding: 27px 23px;
            }

            .portal-copy h2 {
                font-size: 27px;
            }

            .portal-preview {
                padding: 18px;
            }

            .preview-body {
                padding: 15px;
            }

            .preview-balance strong {
                font-size: 20px;
            }

            .footer-links {
                justify-content: flex-start;
                margin-top: 22px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">

            <a class="navbar-brand" href="{{ url('/') }}">
                <span class="brand-icon">
                    <i class="bi bi-wifi"></i>
                </span>

                <span>DS<span class="text-primary">.Net</span></span>
            </a>

            <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarDSNet"
                aria-controls="navbarDSNet"
                aria-expanded="false"
                aria-label="Buka navigasi">

                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarDSNet">

                <ul class="navbar-nav ms-auto me-lg-4 mt-3 mt-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="#beranda">Beranda</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#keunggulan">Keunggulan</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#portal">Portal Pelanggan</a>
                    </li>
                </ul>

                <a href="{{ route('portal.login') }}"
                    class="btn-login mt-3 mt-lg-0">

                    <i class="bi bi-person-circle"></i>
                    Login Pelanggan
                </a>

            </div>
        </div>
    </nav>


    <!-- HERO -->
    <section class="hero" id="beranda">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-lg-7">
                    <div class="hero-content">

                        <div class="hero-label">
                            <span class="status-dot"></span>
                            Koneksi untuk aktivitas Anda
                        </div>

                        <h1>
                            Terhubung Lebih Cepat,
                            <span>Tanpa Batas.</span>
                        </h1>

                        <p class="hero-description">
                            Nikmati pengalaman internet untuk bekerja,
                            belajar, hiburan, dan tetap terhubung dengan
                            orang-orang terdekat bersama DS.Net.
                        </p>

                        <div class="hero-actions">

                            <a href="{{ route('portal.login') }}"
                                class="btn-hero-primary">

                                <i class="bi bi-person-lock"></i>
                                Masuk Portal Pelanggan

                                <i class="bi bi-arrow-right"></i>
                            </a>

                            <a href="#keunggulan"
                                class="btn-hero-secondary">

                                Kenali DS.Net
                                <i class="bi bi-arrow-down"></i>
                            </a>

                        </div>

                        <div class="hero-note">
                            <i class="bi bi-shield-check me-1"></i>
                            Portal khusus pelanggan DS.Net
                        </div>

                    </div>
                </div>


                <div class="col-lg-5">
                    <div class="network-visual">

                        <div class="network-circle"></div>
                        <div class="network-circle circle-two"></div>
                        <div class="network-circle circle-three"></div>

                        <div class="network-core">
                            <i class="bi bi-wifi"></i>
                            <span>DS.NET</span>
                        </div>

                        <div class="floating-card card-one">

                            <div class="floating-icon">
                                <i class="bi bi-router"></i>
                            </div>

                            <div>
                                <strong>Koneksi Internet</strong>
                                <small>Untuk kebutuhan sehari-hari</small>
                            </div>

                        </div>

                        <div class="floating-card card-two">

                            <div class="floating-icon">
                                <i class="bi bi-person-check"></i>
                            </div>

                            <div>
                                <strong>Portal Pelanggan</strong>
                                <small>Akses layanan dalam satu tempat</small>
                            </div>

                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- KEUNGGULAN -->
    <section class="section" id="keunggulan">
        <div class="container">

            <div class="text-center mb-5">

                <div class="section-label">
                    Mengapa DS.Net?
                </div>

                <h2 class="section-title">
                    Internet dan Layanan yang Lebih Praktis
                </h2>

                <p class="section-description">
                    Kami berupaya memberikan layanan internet yang
                    mendukung kebutuhan digital Anda, dilengkapi akses
                    informasi pelanggan yang mudah digunakan.
                </p>

            </div>


            <div class="row g-4">

                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">

                        <div class="feature-icon">
                            <i class="bi bi-lightning-charge"></i>
                        </div>

                        <h3>Akses Internet</h3>

                        <p>
                            Mendukung berbagai kebutuhan digital,
                            mulai dari komunikasi, belajar, bekerja,
                            hingga hiburan.
                        </p>

                    </div>
                </div>


                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">

                        <div class="feature-icon">
                            <i class="bi bi-receipt"></i>
                        </div>

                        <h3>Informasi Tagihan</h3>

                        <p>
                            Pelanggan dapat memeriksa informasi tagihan
                            dan status pembayaran melalui portal setelah
                            login.
                        </p>

                    </div>
                </div>


                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">

                        <div class="feature-icon">
                            <i class="bi bi-headset"></i>
                        </div>

                        <h3>Layanan Pelanggan</h3>

                        <p>
                            Dapatkan informasi mengenai layanan DS.Net
                            dan saluran bantuan yang disediakan untuk
                            pelanggan.
                        </p>

                    </div>
                </div>

            </div>

        </div>
    </section>


    <!-- PORTAL PELANGGAN -->
    <section class="section portal-section" id="portal">
        <div class="container">

            <div class="portal-box">

                <div class="row g-0 align-items-stretch">

                    <div class="col-lg-6">
                        <div class="portal-copy">

                            <div class="section-label">
                                Portal Pelanggan
                            </div>

                            <h2>
                                Kelola Layanan Internet Anda dengan Mudah
                            </h2>

                            <p>
                                Masuk ke portal pelanggan DS.Net untuk
                                melihat informasi akun dan layanan
                                internet Anda melalui satu halaman.
                            </p>

                            <ul class="portal-list">

                                <li>
                                    <i class="bi bi-check-circle-fill"></i>
                                    Informasi profil pelanggan
                                </li>

                                <li>
                                    <i class="bi bi-check-circle-fill"></i>
                                    Informasi tagihan dan pembayaran
                                </li>

                                <li>
                                    <i class="bi bi-check-circle-fill"></i>
                                    Riwayat tagihan dan pembayaran
                                </li>

                                <li>
                                    <i class="bi bi-check-circle-fill"></i>
                                    Informasi paket berlangganan
                                </li>

                            </ul>

                            <a href="{{ route('portal.login') }}"
                                class="btn-login">

                                <i class="bi bi-box-arrow-in-right"></i>
                                Login ke Portal

                            </a>

                        </div>
                    </div>


                    <div class="col-lg-6">
                        <div class="portal-preview">

                            <div class="preview-window">

                                <div class="preview-header">

                                    <div class="preview-brand">
                                        <i class="bi bi-wifi"></i>
                                        DS.Net
                                    </div>

                                    <div class="preview-avatar">
                                        <i class="bi bi-person-fill"></i>
                                    </div>

                                </div>


                                <div class="preview-body">

                                    <div class="preview-greeting">
                                        Portal Pelanggan
                                    </div>

                                    <div class="preview-subtitle">
                                        Contoh tampilan layanan pelanggan
                                    </div>


                                    <div class="preview-balance">

                                        <small>
                                            <i class="bi bi-receipt me-1"></i>
                                            Informasi Tagihan
                                        </small>

                                        <strong>
                                            Periksa Tagihan Anda
                                        </strong>

                                        <small>
                                            Login untuk melihat data akun
                                        </small>

                                    </div>


                                    <div class="preview-grid">

                                        <div class="preview-item">
                                            <i class="bi bi-person-vcard"></i>

                                            <strong>Profil Saya</strong>

                                            <small>
                                                Informasi akun
                                            </small>
                                        </div>


                                        <div class="preview-item">
                                            <i class="bi bi-clock-history"></i>

                                            <strong>Riwayat Tagihan</strong>

                                            <small>
                                                Riwayat pembayaran
                                            </small>
                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>
                    </div>

                </div>

            </div>

        </div>
    </section>


    <!-- CTA -->
    <section class="cta-section">
        <div class="container">

            <div class="cta-box">

                <div class="section-label text-info">
                    Portal DS.Net
                </div>

                <h2>
                    Pelanggan DS.Net? Mulai dari Sini.
                </h2>

                <p>
                    Masuk ke portal pelanggan untuk mengakses informasi
                    layanan dan memeriksa tagihan internet Anda.
                </p>

                <a href="{{ route('portal.login') }}"
                    class="btn-hero-primary">

                    <i class="bi bi-person-circle"></i>
                    Login Pelanggan
                    <i class="bi bi-arrow-right"></i>

                </a>

            </div>

        </div>
    </section>


    <!-- FOOTER -->
    <footer class="footer">
        <div class="container">

            <div class="row align-items-center">

                <div class="col-md-6">

                    <div class="footer-brand">
                        <i class="bi bi-wifi text-primary me-1"></i>
                        DS.Net
                    </div>

                    <p>
                        Layanan internet untuk mendukung kebutuhan
                        digital Anda.
                    </p>

                </div>


                <div class="col-md-6">

                    <div class="footer-links">

                        <a href="#beranda">Beranda</a>

                        <a href="#keunggulan">Keunggulan</a>

                        <a href="#portal">Portal Pelanggan</a>

                        <a href="{{ route('portal.login') }}">
                            Login
                        </a>

                    </div>

                </div>

            </div>


            <hr class="my-4" style="border-color: #e8eef6;">

            <div class="d-flex flex-wrap justify-content-between gap-2">

                <p>
                    &copy; {{ date('Y') }} DS.Net. Hak cipta dilindungi.
                </p>

                <p>
                    Internet untuk semua kebutuhan digital Anda.
                </p>

            </div>

        </div>
    </footer>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>