@extends('layouts.app')

@section('title', 'Laporan Keuangan')

@section('content')

<div class="container-fluid py-3">

    {{-- ========================================================= --}}
    {{-- HEADER --}}
    {{-- ========================================================= --}}

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="fw-bold mb-1">
                <i class="bi bi-bar-chart-line text-primary me-2"></i>
                Laporan Keuangan
            </h3>

            <p class="text-muted mb-0">
                Rekap seluruh pemasukan dan pengeluaran DS Net
            </p>
        </div>

        <button
            type="button"
            class="btn btn-outline-secondary"
            onclick="window.print()">

            <i class="bi bi-printer me-1"></i>
            Cetak

        </button>

    </div>


    {{-- ========================================================= --}}
    {{-- FILTER LAPORAN --}}
    {{-- ========================================================= --}}

    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white py-3">

            <div class="d-flex align-items-center">

                <i class="bi bi-funnel text-primary me-2"></i>

                <strong>
                    Filter Laporan
                </strong>

            </div>

        </div>


        <div class="card-body">

            <form
                method="GET"
                action="{{ route('laporan.keuangan') }}">

                <div class="row g-3">

                    {{-- JENIS TRANSAKSI --}}
                    <div class="col-md-3">

                        <label
                            for="jenis"
                            class="form-label fw-semibold">

                            Jenis Transaksi

                        </label>

                        <select
                            name="jenis"
                            id="jenis"
                            class="form-select">

                            <option
                                value="semua"
                                {{ $jenis === 'semua' ? 'selected' : '' }}>

                                Semua Transaksi

                            </option>

                            <option
                                value="pemasukan"
                                {{ $jenis === 'pemasukan' ? 'selected' : '' }}>

                                Pemasukan

                            </option>

                            <option
                                value="pengeluaran"
                                {{ $jenis === 'pengeluaran' ? 'selected' : '' }}>

                                Pengeluaran

                            </option>

                        </select>

                    </div>


                    {{-- TANGGAL MULAI --}}
                    <div class="col-md-3">

                        <label
                            for="tanggal_mulai"
                            class="form-label fw-semibold">

                            Tanggal Mulai

                        </label>

                        <input
                            type="date"
                            name="tanggal_mulai"
                            id="tanggal_mulai"
                            class="form-control"
                            value="{{ request('tanggal_mulai') }}">

                    </div>


                    {{-- TANGGAL SELESAI --}}
                    <div class="col-md-3">

                        <label
                            for="tanggal_selesai"
                            class="form-label fw-semibold">

                            Tanggal Selesai

                        </label>

                        <input
                            type="date"
                            name="tanggal_selesai"
                            id="tanggal_selesai"
                            class="form-control"
                            value="{{ request('tanggal_selesai') }}">

                    </div>


                    {{-- KATEGORI --}}
                    <div class="col-md-3">

                        <label
                            for="kategori"
                            class="form-label fw-semibold">

                            Kategori Pengeluaran

                        </label>

                        <select
                            name="kategori"
                            id="kategori"
                            class="form-select">

                            <option
                                value="semua"
                                {{ $kategori === 'semua' ? 'selected' : '' }}>

                                Semua Kategori

                            </option>

                            @foreach($daftarKategori as $item)

                            <option
                                value="{{ $item }}"
                                {{ $kategori === $item ? 'selected' : '' }}>

                                {{ $item }}

                            </option>

                            @endforeach

                        </select>

                    </div>


                    {{-- METODE PEMBAYARAN --}}
                    <div class="col-md-3">

                        <label
                            for="metode"
                            class="form-label fw-semibold">

                            Metode Pembayaran

                        </label>

                        <select
                            name="metode"
                            id="metode"
                            class="form-select">

                            <option
                                value="semua"
                                {{ $metode === 'semua' ? 'selected' : '' }}>

                                Semua Metode

                            </option>

                            @foreach($daftarMetode as $item)

                            <option
                                value="{{ $item }}"
                                {{ $metode === $item ? 'selected' : '' }}>

                                {{ $item }}

                            </option>

                            @endforeach

                        </select>

                    </div>


                    {{-- TOMBOL FILTER --}}
                    <div class="col-md-6">

                        <label class="form-label d-block">
                            &nbsp;
                        </label>

                        <button
                            type="submit"
                            class="btn btn-primary me-2">

                            <i class="bi bi-search me-1"></i>
                            Terapkan Filter

                        </button>


                        <a
                            href="{{ route('laporan.keuangan') }}"
                            class="btn btn-outline-secondary">

                            <i class="bi bi-arrow-counterclockwise me-1"></i>
                            Reset

                        </a>

                    </div>

                </div>

            </form>

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- RINGKASAN KEUANGAN --}}
    {{-- ========================================================= --}}

    <div class="row g-3 mb-4">

        {{-- TOTAL PEMASUKAN --}}
        <div class="col-md-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-start">

                        <div>

                            <div class="text-muted small">
                                Total Pemasukan
                            </div>

                            <h4 class="text-success fw-bold mt-2 mb-1">

                                Rp
                                {{ number_format(
                                    $totalPemasukan ?? 0,
                                    0,
                                    ',',
                                    '.'
                                ) }}

                            </h4>

                            <small class="text-muted">

                                {{ number_format($jumlahPemasukan ?? 0) }}
                                transaksi

                            </small>

                        </div>


                        <div
                            class="rounded-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center"
                            style="width: 45px; height: 45px;">

                            <i class="bi bi-arrow-down-circle"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- TOTAL PENGELUARAN --}}
        <div class="col-md-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-start">

                        <div>

                            <div class="text-muted small">
                                Total Pengeluaran
                            </div>

                            <h4 class="text-danger fw-bold mt-2 mb-1">

                                Rp
                                {{ number_format(
                                    $totalPengeluaran ?? 0,
                                    0,
                                    ',',
                                    '.'
                                ) }}

                            </h4>

                            <small class="text-muted">

                                {{ number_format($jumlahPengeluaran ?? 0) }}
                                transaksi

                            </small>

                        </div>


                        <div
                            class="rounded-circle bg-danger bg-opacity-10 text-danger d-flex align-items-center justify-content-center"
                            style="width: 45px; height: 45px;">

                            <i class="bi bi-arrow-up-circle"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- SALDO BERSIH --}}
        <div class="col-md-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-start">

                        <div>

                            <div class="text-muted small">
                                Saldo Bersih
                            </div>

                            <h4
                                class="fw-bold mt-2 mb-1
                                {{ ($saldoBersih ?? 0) >= 0
                                    ? 'text-primary'
                                    : 'text-danger' }}">

                                Rp
                                {{ number_format(
                                    $saldoBersih ?? 0,
                                    0,
                                    ',',
                                    '.'
                                ) }}

                            </h4>

                            <small class="text-muted">

                                {{ number_format($jumlahTransaksi ?? 0) }}
                                total transaksi

                            </small>

                        </div>


                        <div
                            class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center"
                            style="width: 45px; height: 45px;">

                            <i class="bi bi-wallet2"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- INFORMASI PERIODE --}}
    {{-- ========================================================= --}}

    @if(request('tanggal_mulai') || request('tanggal_selesai'))

    <div class="alert alert-info border-0 shadow-sm">

        <i class="bi bi-calendar3 me-2"></i>

        Periode laporan:

        <strong>
            {{ request('tanggal_mulai')
                    ? \Carbon\Carbon::parse(
                        request('tanggal_mulai')
                    )->format('d/m/Y')
                    : 'Awal' }}
        </strong>

        s/d

        <strong>
            {{ request('tanggal_selesai')
                    ? \Carbon\Carbon::parse(
                        request('tanggal_selesai')
                    )->format('d/m/Y')
                    : 'Sekarang' }}
        </strong>

    </div>

    @endif


    {{-- ========================================================= --}}
    {{-- DETAIL TRANSAKSI --}}
    {{-- ========================================================= --}}

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">

            <div class="d-flex justify-content-between align-items-center">

                <div>

                    <strong>
                        <i class="bi bi-list-ul text-primary me-2"></i>
                        Detail Transaksi
                    </strong>

                </div>

                <span class="badge text-bg-primary">

                    {{ number_format($jumlahTransaksi ?? 0) }}
                    transaksi

                </span>

            </div>

        </div>


        <div class="card-body">

            <div class="table-responsive">

                <table
                    id="tabelLaporan"
                    class="table table-hover align-middle w-100 data-table">

                    <thead class="table-light">

                        <tr>

                            <th
                                class="text-center"
                                style="width: 60px;">

                                No

                            </th>

                            <th>
                                Tanggal
                            </th>

                            <th>
                                Jenis
                            </th>

                            <th>
                                Referensi
                            </th>

                            <th>
                                Kategori
                            </th>

                            <th>
                                Keterangan
                            </th>

                            <th>
                                Metode
                            </th>

                            <th class="text-end">
                                Jumlah
                            </th>

                            <th class="text-end">
                                Saldo
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse($transaksi as $index => $item)

                        <tr>

                            {{-- NO --}}
                            <td class="text-center text-muted">

                                {{ $index + 1 }}

                            </td>


                            {{-- TANGGAL --}}
                            <td data-order="{{ \Carbon\Carbon::parse($item['tanggal'])->format('Y-m-d') }}">
                                {{ \Carbon\Carbon::parse($item['tanggal'])->format('d M Y') }}
                            </td>



                            {{-- JENIS --}}
                            <td>

                                @if($item['jenis'] === 'Pemasukan')

                                <span class="badge text-bg-success">

                                    <i class="bi bi-arrow-down-circle me-1"></i>
                                    Pemasukan

                                </span>

                                @else

                                <span class="badge text-bg-danger">

                                    <i class="bi bi-arrow-up-circle me-1"></i>
                                    Pengeluaran

                                </span>

                                @endif

                            </td>


                            {{-- REFERENSI --}}
                            <td>

                                <code>
                                    {{ $item['referensi'] }}
                                </code>

                            </td>


                            {{-- KATEGORI --}}
                            <td>

                                {{ $item['kategori'] ?: '-' }}

                            </td>


                            {{-- KETERANGAN --}}
                            <td>

                                {{ $item['keterangan'] ?: '-' }}

                            </td>


                            {{-- METODE --}}
                            <td>

                                {{ $item['metode'] ?: '-' }}

                            </td>


                            {{-- JUMLAH --}}
                            <td class="text-end">

                                @if($item['jenis'] === 'Pemasukan')

                                <span class="text-success fw-semibold">

                                    + Rp
                                    {{ number_format(
                                                $item['jumlah'],
                                                0,
                                                ',',
                                                '.'
                                            ) }}

                                </span>

                                @else

                                <span class="text-danger fw-semibold">

                                    - Rp
                                    {{ number_format(
                                                $item['jumlah'],
                                                0,
                                                ',',
                                                '.'
                                            ) }}

                                </span>

                                @endif

                            </td>


                            {{-- SALDO --}}
                            <td class="text-end fw-semibold">

                                Rp
                                {{ number_format(
                                        $item['saldo'],
                                        0,
                                        ',',
                                        '.'
                                    ) }}

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td
                                colspan="9"
                                class="text-center py-5">

                                <i
                                    class="bi bi-inbox display-5 text-muted d-block mb-3">
                                </i>

                                <h6 class="fw-semibold">
                                    Belum ada transaksi
                                </h6>

                                <p class="text-muted mb-0">

                                    Tidak ada transaksi
                                    pada periode yang dipilih.

                                </p>

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>


{{-- ============================================================= --}}
{{-- STYLE HALAMAN --}}
{{-- ============================================================= --}}

@push('styles')

<style>
    #tabelLaporan th,
    #tabelLaporan td {
        vertical-align: middle;
    }

    #tabelLaporan .badge {
        white-space: nowrap;
    }

    #tabelLaporan code {
        font-size: 0.85rem;
    }


    /* ========================================================= */
    /* PRINT */
    /* ========================================================= */

    @media print {

        body {
            background: #fff !important;
        }

        .sidebar,
        .navbar,
        .btn,
        form,
        .alert,
        .dt-search,
        .dt-length,
        .dt-info,
        .dt-paging {
            display: none !important;
        }

        .card {
            border: none !important;
            box-shadow: none !important;
        }

        .card-header {
            border-bottom: 1px solid #ddd !important;
        }

        .container-fluid {
            width: 100% !important;
            padding: 0 !important;
        }

        table {
            font-size: 11px !important;
        }

        .table-responsive {
            overflow: visible !important;
        }

    }
</style>

@endpush

@endsection