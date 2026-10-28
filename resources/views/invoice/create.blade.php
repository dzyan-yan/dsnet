@extends('layouts.app')

@section('title', 'Generate Invoice')

@section('content')

<div class="container-fluid py-3">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="fw-bold mb-1">
                <i class="bi bi-receipt text-success me-2"></i>
                Generate Invoice
            </h3>

            <p class="text-muted mb-0">
                Buat invoice pelanggan
            </p>
        </div>

        <a
            href="{{ route('pelanggan.index') }}"
            class="btn btn-secondary">

            <i class="bi bi-arrow-left me-1"></i>
            Kembali

        </a>

    </div>


    {{-- ERROR --}}

    @if(session('error'))

    <div class="alert alert-danger">
        <i class="bi bi-exclamation-triangle me-2"></i>
        {{ session('error') }}
    </div>

    @endif


    @if($errors->any())

    <div class="alert alert-danger">

        <strong>Terjadi kesalahan:</strong>

        <ul class="mb-0 mt-2">

            @foreach($errors->all() as $error)

            <li>{{ $error }}</li>

            @endforeach

        </ul>

    </div>

    @endif


    <div class="row">

        {{-- FORM --}}
        <div class="col-lg-8">

            <div class="card border-0 shadow-sm">

                <div class="card-body">

                    <form
                        method="POST"
                        action="{{ route(
                            'pelanggan.invoice.store',
                            $pelanggan->id
                        ) }}">

                        @csrf


                        {{-- PELANGGAN --}}

                        <div class="mb-3">

                            <label class="form-label fw-semibold">
                                Pelanggan
                            </label>

                            <div class="form-control bg-light">

                                <strong>
                                    {{ $pelanggan->nama }}
                                </strong>

                                <span class="text-muted ms-2">
                                    ({{ $pelanggan->no_pelanggan }})
                                </span>

                            </div>

                        </div>


                        {{-- PAKET --}}

                        <div class="mb-3">

                            <label class="form-label fw-semibold">
                                Paket Layanan
                            </label>

                            <div class="form-control bg-light">

                                <strong>
                                    {{ $pelanggan->paket->nama_paket }}
                                </strong>

                                <span class="text-muted ms-2">

                                    Rp
                                    {{ number_format(
                                        $pelanggan->paket->harga,
                                        0,
                                        ',',
                                        '.'
                                    ) }}

                                </span>

                            </div>

                        </div>


                        <div class="row">

                            {{-- BULAN --}}

                            <div class="col-md-6 mb-3">

                                <label
                                    for="bulan"
                                    class="form-label fw-semibold">

                                    Bulan Tagihan

                                </label>

                                <select
                                    name="bulan"
                                    id="bulan"
                                    class="form-select @error('bulan') is-invalid @enderror"
                                    required>

                                    @php

                                    $daftarBulan = [
                                    1 => 'Januari',
                                    2 => 'Februari',
                                    3 => 'Maret',
                                    4 => 'April',
                                    5 => 'Mei',
                                    6 => 'Juni',
                                    7 => 'Juli',
                                    8 => 'Agustus',
                                    9 => 'September',
                                    10 => 'Oktober',
                                    11 => 'November',
                                    12 => 'Desember',
                                    ];

                                    @endphp

                                    @foreach($daftarBulan as $nomor => $namaBulan)

                                    <option
                                        value="{{ $nomor }}"
                                        {{ old('bulan', now()->month) == $nomor ? 'selected' : '' }}>

                                        {{ $namaBulan }}

                                    </option>

                                    @endforeach

                                </select>

                                @error('bulan')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                                @enderror

                            </div>


                            {{-- TAHUN --}}

                            <div class="col-md-6 mb-3">

                                <label
                                    for="tahun"
                                    class="form-label fw-semibold">

                                    Tahun Tagihan

                                </label>

                                <select
                                    name="tahun"
                                    id="tahun"
                                    class="form-select @error('tahun') is-invalid @enderror"
                                    required>

                                    @for(
                                    $tahun = now()->year - 1;
                                    $tahun <= now()->year + 1;
                                        $tahun++
                                        )

                                        <option
                                            value="{{ $tahun }}"
                                            {{ old('tahun', now()->year) == $tahun ? 'selected' : '' }}>

                                            {{ $tahun }}

                                        </option>

                                        @endfor

                                </select>

                                @error('tahun')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                                @enderror

                            </div>

                        </div>


                        {{-- BUTTON --}}

                        <div class="d-flex justify-content-end gap-2 mt-4">

                            <a
                                href="{{ route('pelanggan.index') }}"
                                class="btn btn-secondary">

                                Batal

                            </a>

                            <button
                                type="submit"
                                class="btn btn-success">

                                <i class="bi bi-check-lg me-1"></i>

                                Buat Invoice

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>


        {{-- INFORMASI --}}

        <div class="col-lg-4">

            <div class="card border-0 shadow-sm">

                <div class="card-body">

                    <h5 class="fw-semibold mb-3">

                        <i class="bi bi-info-circle text-primary me-2"></i>

                        Informasi Invoice

                    </h5>

                    <ul class="mb-0">

                        <li class="mb-2">
                            Invoice menggunakan harga paket pelanggan.
                        </li>

                        <li class="mb-2">
                            Satu pelanggan hanya memiliki satu invoice
                            untuk setiap periode.
                        </li>

                        <li class="mb-2">
                            Jatuh tempo ditetapkan tanggal 25.
                        </li>

                        <li>
                            Status awal invoice adalah
                            <strong>Belum Bayar</strong>.
                        </li>

                    </ul>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection