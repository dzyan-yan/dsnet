@extends('portal.layouts.app')

@section('title', 'Dashboard')

@section('content')

{{-- HEADER --}}
<div class="mb-4">

    <h3 class="fw-bold mb-1">
        Selamat Datang,
        {{ $pelanggan->nama }}
    </h3>

    <p class="text-muted mb-0">
        Berikut informasi akun pelanggan Anda.
    </p>

</div>


{{-- STAT CARDS --}}
<div class="row g-4 mb-4">


    {{-- STATUS --}}
    <div class="col-12 col-md-6 col-xl-3">

        <div class="card stat-card">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-start">

                    <div>

                        <div class="text-muted small mb-2">
                            Status Layanan
                        </div>

                        @if($pelanggan->status === 'aktif')

                        <span class="badge bg-success fs-6">
                            Aktif
                        </span>

                        @else

                        <span class="badge bg-secondary fs-6">
                            {{ ucfirst($pelanggan->status) }}
                        </span>

                        @endif

                    </div>

                    <div class="stat-icon bg-success-subtle text-success">

                        <i class="bi bi-wifi"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- NO PELANGGAN --}}
    <div class="col-12 col-md-6 col-xl-3">

        <div class="card stat-card">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-start">

                    <div>

                        <div class="text-muted small mb-2">
                            Nomor Pelanggan
                        </div>

                        <div class="fw-bold">
                            {{ $pelanggan->no_pelanggan }}
                        </div>

                    </div>

                    <div class="stat-icon bg-primary-subtle text-primary">

                        <i class="bi bi-person-badge"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- PAKET --}}
    <div class="col-12 col-md-6 col-xl-3">

        <div class="card stat-card">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-start">

                    <div>

                        <div class="text-muted small mb-2">
                            ID Paket
                        </div>

                        <div class="fw-bold">
                            {{ $pelanggan->paket?->nama_paket ?? '-' }}
                        </div>

                    </div>

                    <div class="stat-icon bg-info-subtle text-info">

                        <i class="bi bi-box-seam"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- PEMASANGAN --}}
    <div class="col-12 col-md-6 col-xl-3">

        <div class="card stat-card">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-start">

                    <div>

                        <div class="text-muted small mb-2">
                            Tanggal Pemasangan
                        </div>

                        <div class="fw-bold">

                            @if($pelanggan->tanggal_pemasangan)

                            {{ \Carbon\Carbon::parse($pelanggan->tanggal_pemasangan)->format('d F Y') }}

                            @else

                            -

                            @endif

                        </div>

                    </div>

                    <div class="stat-icon bg-warning-subtle text-warning">

                        <i class="bi bi-calendar-check"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


{{-- INFORMASI PELANGGAN --}}
<div class="row g-4">


    {{-- PROFIL --}}
    <div class="col-12 col-lg-6">

        <div class="card portal-card h-100">

            <div class="card-header bg-white border-0 pt-4 px-4">

                <h5 class="fw-bold mb-0">

                    <i class="bi bi-person-circle me-2 text-primary"></i>

                    Informasi Pelanggan

                </h5>

            </div>

            <div class="card-body px-4">

                <div class="row mb-3">

                    <div class="col-5 text-muted">
                        Nama
                    </div>

                    <div class="col-7 fw-semibold">
                        {{ $pelanggan->nama }}
                    </div>

                </div>


                <div class="row mb-3">

                    <div class="col-5 text-muted">
                        No. Pelanggan
                    </div>

                    <div class="col-7 fw-semibold">
                        {{ $pelanggan->no_pelanggan }}
                    </div>

                </div>


                <div class="row mb-3">

                    <div class="col-5 text-muted">
                        No. HP
                    </div>

                    <div class="col-7 fw-semibold">

                        {{ $pelanggan->no_hp ?: '-' }}

                    </div>

                </div>


                <div class="row mb-3">

                    <div class="col-5 text-muted">
                        Email
                    </div>

                    <div class="col-7 fw-semibold">

                        {{ $pelanggan->email ?: '-' }}

                    </div>

                </div>


                <div class="row">

                    <div class="col-5 text-muted">
                        Alamat
                    </div>

                    <div class="col-7 fw-semibold">

                        {{ $pelanggan->alamat ?: '-' }}

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- INFORMASI AKUN --}}
    <div class="col-12 col-lg-6">

        <div class="card portal-card h-100">

            <div class="card-header bg-white border-0 pt-4 px-4">

                <h5 class="fw-bold mb-0">

                    <i class="bi bi-info-circle me-2 text-primary"></i>

                    Informasi Akun

                </h5>

            </div>

            <div class="card-body px-4">

                <div class="alert alert-primary">

                    <div class="d-flex">

                        <i class="bi bi-lightbulb fs-4 me-3"></i>

                        <div>

                            <div class="fw-bold">
                                Selamat datang di Portal DS.Net
                            </div>

                            <div class="small mt-1">

                                Melalui portal ini Anda dapat melihat
                                informasi pelanggan, tagihan, pembayaran,
                                dan layanan internet Anda.

                            </div>

                        </div>

                    </div>

                </div>


                <div class="d-grid gap-2">


                    <a
                        href="{{ route('portal.tagihan') }}"
                        class="btn btn-primary">
                        <i class="bi bi-receipt"></i>
                        <span>Lihat Tagihan</span>
                    </a>


                    <a
                        href="{{ route('portal.profile') }}"
                        class="btn btn-outline-secondary">
                        <i class="bi bi-person me-2"></i>
                        Lihat Profil
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection