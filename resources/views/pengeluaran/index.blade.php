@extends('layouts.app')

@section('title', 'Data Pengeluaran')

@section('content')

@php

/*
|--------------------------------------------------------------------------
| DATA PERIODE
|--------------------------------------------------------------------------
*/

$bulanNama = [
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

$bulanAktif = $bulan ?? now()->month;
$tahunAktif = $tahun ?? now()->year;

@endphp


<div class="container-fluid py-3">

    {{-- ========================================================= --}}
    {{-- HEADER --}}
    {{-- ========================================================= --}}

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h3 class="fw-bold mb-1">

                <i class="bi bi-wallet-fill text-primary me-2"></i>

                Data Pengeluaran

            </h3>

            <p class="text-muted mb-0">

                Kelola dan monitor pengeluaran operasional DS Net

            </p>

        </div>


        <a href="{{ route('pengeluaran.create') }}"
            class="btn btn-primary">

            <i class="bi bi-plus-circle me-1"></i>

            Tambah Pengeluaran

        </a>

    </div>


    {{-- ========================================================= --}}
    {{-- FLASH MESSAGE --}}
    {{-- ========================================================= --}}

    @if(session('success'))

    <div class="alert alert-success alert-dismissible fade show"
        role="alert">

        <i class="bi bi-check-circle me-2"></i>

        {{ session('success') }}

        <button type="button"
            class="btn-close"
            data-bs-dismiss="alert">
        </button>

    </div>

    @endif


    @if(session('error'))

    <div class="alert alert-danger alert-dismissible fade show"
        role="alert">

        <i class="bi bi-exclamation-triangle me-2"></i>

        {{ session('error') }}

        <button type="button"
            class="btn-close"
            data-bs-dismiss="alert">
        </button>

    </div>

    @endif


    {{-- ========================================================= --}}
    {{-- FILTER PERIODE --}}
    {{-- ========================================================= --}}

    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body">

            <form method="GET"
                action="{{ route('pengeluaran.index') }}"
                class="row g-3 align-items-end">

                {{-- BULAN --}}

                <div class="col-md-3">

                    <label for="bulan"
                        class="form-label fw-semibold">

                        Bulan

                    </label>

                    <select name="bulan"
                        id="bulan"
                        class="form-select">

                        @foreach($bulanNama as $nomor => $nama)

                        <option value="{{ $nomor }}"
                            {{ (int) $bulanAktif === $nomor ? 'selected' : '' }}>

                            {{ $nama }}

                        </option>

                        @endforeach

                    </select>

                </div>


                {{-- TAHUN --}}

                <div class="col-md-2">

                    <label for="tahun"
                        class="form-label fw-semibold">

                        Tahun

                    </label>

                    <select name="tahun"
                        id="tahun"
                        class="form-select">

                        @for(
                        $t = now()->year;
                        $t >= now()->year - 5;
                        $t--
                        )

                        <option value="{{ $t }}"
                            {{ (int) $tahunAktif === $t ? 'selected' : '' }}>

                            {{ $t }}

                        </option>

                        @endfor

                    </select>

                </div>


                {{-- FILTER --}}

                <div class="col-md-auto">

                    <button type="submit"
                        class="btn btn-primary">

                        <i class="bi bi-filter me-1"></i>

                        Filter

                    </button>

                </div>


                {{-- RESET --}}

                <div class="col-md-auto">

                    <a href="{{ route('pengeluaran.index') }}"
                        class="btn btn-secondary">

                        <i class="bi bi-arrow-clockwise me-1"></i>

                        Reset

                    </a>

                </div>

            </form>

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- RINGKASAN PENGELUARAN --}}
    {{-- ========================================================= --}}

    <div class="row mb-4">

        {{-- BIAYA LANGGANAN --}}

        <div class="col-xl-3 col-md-6 mb-3">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <div class="text-muted small">
                                Biaya Langganan
                            </div>

                            <h5 class="fw-bold mt-2 mb-0">

                                Rp
                                {{ number_format(
                                    $langganan ?? 0,
                                    0,
                                    ',',
                                    '.'
                                ) }}

                            </h5>

                        </div>


                        <div class="
                            rounded-circle
                            bg-primary
                            bg-opacity-10
                            text-primary
                            d-flex
                            align-items-center
                            justify-content-center
                        "
                            style="width: 45px; height: 45px;">

                            <i class="bi bi-receipt"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- BIAYA PENGAMBILAN --}}

        <div class="col-xl-3 col-md-6 mb-3">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <div class="text-muted small">
                                Biaya Pengambilan
                            </div>

                            <h5 class="fw-bold mt-2 mb-0">

                                Rp
                                {{ number_format(
                                    $pengambilan ?? 0,
                                    0,
                                    ',',
                                    '.'
                                ) }}

                            </h5>

                        </div>


                        <div class="
                            rounded-circle
                            bg-success
                            bg-opacity-10
                            text-success
                            d-flex
                            align-items-center
                            justify-content-center
                        "
                            style="width: 45px; height: 45px;">

                            <i class="bi bi-truck"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- JASA PSB --}}

        <div class="col-xl-3 col-md-6 mb-3">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <div class="text-muted small">
                                Jasa PSB
                            </div>

                            <h5 class="fw-bold mt-2 mb-0">

                                Rp
                                {{ number_format(
                                    $psb ?? 0,
                                    0,
                                    ',',
                                    '.'
                                ) }}

                            </h5>

                        </div>


                        <div class="
                            rounded-circle
                            bg-warning
                            bg-opacity-10
                            text-warning
                            d-flex
                            align-items-center
                            justify-content-center
                        "
                            style="width: 45px; height: 45px;">

                            <i class="bi bi-tools"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- PENGELUARAN LAINNYA --}}

        <div class="col-xl-3 col-md-6 mb-3">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <div class="text-muted small">
                                Pengeluaran Lainnya
                            </div>

                            <h5 class="fw-bold mt-2 mb-0">

                                Rp
                                {{ number_format(
                                    $lainnya ?? 0,
                                    0,
                                    ',',
                                    '.'
                                ) }}

                            </h5>

                        </div>


                        <div class="
                            rounded-circle
                            bg-danger
                            bg-opacity-10
                            text-danger
                            d-flex
                            align-items-center
                            justify-content-center
                        "
                            style="width: 45px; height: 45px;">

                            <i class="bi bi-three-dots"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- TOTAL PENGELUARAN --}}
    {{-- ========================================================= --}}

    <div class="card border-0 shadow-sm bg-dark text-white mb-4">

        <div class="card-body">

            <div class="row align-items-center">

                <div class="col-md-8">

                    <h5 class="mb-1">

                        <i class="bi bi-wallet2 me-2"></i>

                        Total Pengeluaran

                    </h5>

                    <small class="text-white-50">

                        Periode
                        {{ $bulanNama[$bulanAktif] ?? '-' }}
                        {{ $tahunAktif }}

                    </small>

                </div>


                <div class="col-md-4 text-md-end mt-3 mt-md-0">

                    <h3 class="fw-bold mb-0">

                        Rp
                        {{ number_format(
                            $totalPengeluaran ?? 0,
                            0,
                            ',',
                            '.'
                        ) }}

                    </h3>

                </div>

            </div>

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- JUDUL DATA --}}
    {{-- ========================================================= --}}

    <div class="d-flex justify-content-between align-items-center mb-3">

        <div>

            <h5 class="fw-semibold mb-1">

                Daftar Pengeluaran

            </h5>

            <small class="text-muted">

                {{ $bulanNama[$bulanAktif] ?? '-' }}
                {{ $tahunAktif }}

            </small>

        </div>


        <span class="badge bg-primary">

            {{ $pengeluarans->count() }} Data

        </span>

    </div>


    {{-- ========================================================= --}}
    {{-- TABLE PENGELUARAN --}}
    {{-- ========================================================= --}}

    <div class="card border-0 shadow-sm">

        <div class="card-body">

            <div class="table-responsive">

                <table id="tablePengeluaran"
                    class="table table-hover align-middle w-100 data-table">

                    <thead class="table-light">

                        <tr>

                            <th class="text-center"
                                style="width: 60px;">

                                No

                            </th>

                            <th>

                                Tanggal

                            </th>

                            <th>

                                Kategori

                            </th>

                            <th>

                                Keterangan

                            </th>

                            <th>

                                Nominal

                            </th>

                            <th class="text-center"
                                style="width: 150px;">

                                Aksi

                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @foreach($pengeluarans as $pengeluaran)

                        <tr>

                            {{-- NO --}}
                            <td class="text-center text-muted">
                                {{ $loop->iteration }}
                            </td>


                            {{-- TANGGAL --}}
                            <td data-order="{{ $pengeluaran->tanggal }}">

                                <span class="fw-semibold">
                                    {{ \Carbon\Carbon::parse(
                        $pengeluaran->tanggal
                    )->format('d/m/Y') }}
                                </span>

                            </td>


                            {{-- KATEGORI --}}
                            <td>

                                @switch($pengeluaran->kategori)

                                @case('Biaya Langganan')

                                <span class="badge text-bg-primary">
                                    Biaya Langganan
                                </span>

                                @break

                                @case('Biaya Pengambilan')

                                <span class="badge text-bg-success">
                                    Biaya Pengambilan
                                </span>

                                @break

                                @case('Jasa PSB')

                                <span class="badge text-bg-warning text-dark">
                                    Jasa PSB
                                </span>

                                @break

                                @default

                                <span class="badge text-bg-secondary">
                                    Lainnya
                                </span>

                                @endswitch

                            </td>


                            {{-- KETERANGAN --}}
                            <td>
                                {{ $pengeluaran->keterangan ?: '-' }}
                            </td>


                            {{-- NOMINAL --}}
                            <td data-order="{{ $pengeluaran->nominal }}">

                                <span class="fw-semibold">

                                    Rp
                                    {{ number_format(
                        $pengeluaran->nominal,
                        0,
                        ',',
                        '.'
                    ) }}

                                </span>

                            </td>


                            {{-- AKSI --}}
                            <td class="text-center">

                                {{-- EDIT --}}
                                <a
                                    href="{{ route(
                        'pengeluaran.edit',
                        $pengeluaran->id_pengeluaran
                    ) }}"
                                    class="btn btn-sm btn-outline-warning"
                                    title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>


                                {{-- HAPUS --}}
                                <form
                                    action="{{ route(
                        'pengeluaran.destroy',
                        $pengeluaran->id_pengeluaran
                    ) }}"
                                    method="POST"
                                    class="d-inline">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn btn-sm btn-outline-danger"
                                        title="Hapus"
                                        onclick="return confirm(
                            'Yakin ingin menghapus pengeluaran ini?'
                        )">
                                        <i class="bi bi-trash"></i>
                                    </button>

                                </form>

                            </td>

                        </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>


{{-- ============================================================= --}}
{{-- CSS HALAMAN --}}
{{-- ============================================================= --}}

@push('styles')

<style>
    #tablePengeluaran th,
    #tablePengeluaran td {
        vertical-align: middle;
    }

    #tablePengeluaran .btn {
        min-width: 34px;
    }
</style>

@endpush

@endsection