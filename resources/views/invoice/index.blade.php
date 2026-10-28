@extends('layouts.app')

@section('title', 'Data Invoice')

@section('content')

@php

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

@endphp


<div class="container-fluid py-3">

    {{-- ========================================================= --}}
    {{-- HEADER --}}
    {{-- ========================================================= --}}

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h3 class="fw-bold mb-1">

                <i class="bi bi-receipt text-primary me-2"></i>

                Data Invoice

            </h3>

            <p class="text-muted mb-0">

                Pengelolaan invoice bulanan pelanggan DS Net

            </p>

        </div>


        {{-- GENERATE INVOICE BULAN INI --}}

        <div>

            <form
                action="{{ route('invoice.generate-bulan-ini') }}"
                method="POST"
                class="d-inline"
                onsubmit="return confirm(
                'Generate invoice untuk semua pelanggan aktif pada bulan ini?'
            )">

                @csrf

                <button
                    type="submit"
                    class="btn btn-success">

                    <i class="bi bi-lightning-charge-fill me-1"></i>

                    Generate Invoice Bulan Ini

                </button>

            </form>

        </div>

    </div>



    {{-- ========================================================= --}}
    {{-- FLASH MESSAGE --}}
    {{-- ========================================================= --}}

    @if(session('success'))

    <div class="alert alert-success alert-dismissible fade show">

        <i class="bi bi-check-circle me-2"></i>

        {{ session('success') }}

        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="alert">
        </button>

    </div>

    @endif


    @if(session('error'))

    <div class="alert alert-danger alert-dismissible fade show">

        <i class="bi bi-exclamation-triangle me-2"></i>

        {{ session('error') }}

        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="alert">
        </button>

    </div>

    @endif


    {{-- ========================================================= --}}
    {{-- FILTER --}}
    {{-- ========================================================= --}}

    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body">

            <form
                method="GET"
                action="{{ route('invoice.index') }}"
                class="row g-3 align-items-end">

                {{-- BULAN --}}

                <div class="col-md-3">

                    <label
                        for="bulan"
                        class="form-label">

                        Bulan

                    </label>

                    <select
                        name="bulan"
                        id="bulan"
                        class="form-select">

                        @foreach($bulanNama as $nomor => $nama)

                        <option
                            value="{{ $nomor }}"
                            {{ (int) $bulan === $nomor ? 'selected' : '' }}>

                            {{ $nama }}

                        </option>

                        @endforeach

                    </select>

                </div>


                {{-- TAHUN --}}

                <div class="col-md-2">

                    <label
                        for="tahun"
                        class="form-label">

                        Tahun

                    </label>

                    <select
                        name="tahun"
                        id="tahun"
                        class="form-select">

                        @for(
                        $t = date('Y');
                        $t >= date('Y') - 5;
                        $t--
                        )

                        <option
                            value="{{ $t }}"
                            {{ (int) $tahun === $t ? 'selected' : '' }}>

                            {{ $t }}

                        </option>

                        @endfor

                    </select>

                </div>


                {{-- FILTER --}}

                <div class="col-md-auto">

                    <button
                        type="submit"
                        class="btn btn-primary">

                        <i class="bi bi-filter me-1"></i>

                        Filter

                    </button>

                </div>


                {{-- RESET --}}

                <div class="col-md-auto">

                    <a
                        href="{{ route('invoice.index') }}"
                        class="btn btn-secondary">

                        <i class="bi bi-arrow-clockwise me-1"></i>

                        Reset

                    </a>

                </div>

            </form>

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- PERIODE --}}
    {{-- ========================================================= --}}

    <div class="d-flex justify-content-between align-items-center mb-3">

        <div>

            <h5 class="mb-1 fw-semibold">

                Invoice

                <span class="text-primary">

                    {{ $bulanNama[$bulan] ?? '-' }}

                    {{ $tahun }}

                </span>

            </h5>

            <small class="text-muted">

                Daftar tagihan pelanggan pada periode tersebut

            </small>

        </div>


        <span class="badge bg-primary">

            {{ $invoices->count() }} Invoice

        </span>

    </div>


    {{-- ========================================================= --}}
    {{-- TABLE --}}
    {{-- ========================================================= --}}

    <div class="card border-0 shadow-sm">

        <div class="card-body">

            <div class="table-responsive">

                <table
                    id="tableInvoice"
                    class="table table-hover align-middle w-100 data-table">

                    <thead class="table-light">

                        <tr>

                            <th
                                class="text-center"
                                style="width:50px">

                                No

                            </th>

                            <th>

                                Pelanggan

                            </th>

                            <th>

                                Periode

                            </th>

                            <th>

                                Jumlah Tagihan

                            </th>

                            <th class="text-center">

                                Jatuh Tempo

                            </th>
                            <th class="text-center">

                                Tgl Bayar

                            </th>
                            <th class="text-center">

                                Status

                            </th>

                            <th
                                class="text-center"
                                style="width:260px">

                                Aksi

                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse($invoices as $invoice)

                        <tr>

                            {{-- NO --}}

                            <td class="text-center text-muted">

                                {{ $loop->iteration }}

                            </td>


                            {{-- PELANGGAN --}}


                            <td>
                                @if($invoice->pelanggan)

                                <a href="{{ route('pelanggan.show', $invoice->pelanggan->id) }}"
                                    class="text-decoration-none">

                                    <div class="fw-semibold">
                                        {{ $invoice->pelanggan->nama }}
                                    </div>

                                    @if($invoice->pelanggan->alamat)
                                    <small class="text-muted">
                                        {{ Str::before(trim($invoice->pelanggan->alamat), '  ') }}
                                    </small>
                                    @endif

                                </a>

                                @else

                                <span class="text-muted">
                                    Pelanggan tidak ditemukan
                                </span>

                                @endif
                            </td>



                            {{-- PERIODE --}}

                            <td>

                                {{ $bulanNama[(int) $invoice->bulan_tagihan] ?? '-' }}

                                {{ $invoice->tahun_tagihan }}

                            </td>


                            {{-- JUMLAH --}}

                            <td>

                                <strong>

                                    Rp
                                    {{ number_format(
                                            $invoice->jumlah_tagihan,
                                            0,
                                            ',',
                                            '.'
                                        ) }}

                                </strong>

                            </td>


                            {{-- JATUH TEMPO --}}

                            <td class="text-center">

                                @if($invoice->jatuh_tempo)

                                {{ \Carbon\Carbon::parse(
                                            $invoice->jatuh_tempo
                                        )->format('d/m/Y') }}

                                @else

                                -

                                @endif

                            </td>

                            <!-- TANGGAL BAYAR  -->
                            <td class="text-center">

                                @if($invoice->tanggal_bayar)

                                {{ \Carbon\Carbon::parse(
                                            $invoice->tanggal_bayar
                                        )->format('d/m/Y') }}

                                @else

                                -

                                @endif

                            </td>


                            {{-- STATUS --}}

                            <td class="text-center">

                                @if($invoice->status === 'lunas')

                                <span class="badge bg-success">

                                    <i class="bi bi-check-circle me-1"></i>

                                    Lunas

                                </span>

                                @else

                                <span class="badge bg-warning text-dark">

                                    <i class="bi bi-clock me-1"></i>

                                    Belum Bayar

                                </span>

                                @endif

                            </td>


                            {{-- ================================================= --}}
                            {{-- AKSI --}}
                            {{-- ================================================= --}}

                            <td class="text-center">

                                <div class="d-flex justify-content-center gap-1">


                                    {{-- BAYAR --}}

                                    @if($invoice->status === 'belum bayar')

                                    <a
                                        href="{{ route(
                                                    'invoice.bayar',
                                                    $invoice->id_invoice
                                                ) }}"
                                        class="btn btn-sm btn-success"
                                        onclick="return confirm('Bayar invoice ini?')"
                                        title="Bayar">

                                        <i class="bi bi-cash"></i>

                                    </a>

                                    @else

                                    {{-- BATAL BAYAR --}}

                                    <a
                                        href="{{ route(
                                                    'invoice.batal',
                                                    $invoice->id_invoice
                                                ) }}"
                                        class="btn btn-sm btn-warning"
                                        onclick="return confirm('Batalkan pembayaran invoice ini?')"
                                        title="Batalkan">

                                        <i class="bi bi-arrow-counterclockwise"></i>

                                    </a>

                                    @endif


                                    {{-- CETAK --}}

                                    <a
                                        href="{{ route(
                                                'invoice.cetak',
                                                $invoice->id_invoice
                                            ) }}"
                                        target="_blank"
                                        class="btn btn-sm btn-info"
                                        title="Cetak">

                                        <i class="bi bi-printer"></i>

                                    </a>
                                    <!-- edit iNV -->
                                    <a
                                        href="{{ route('invoice.edit', $invoice->id_invoice) }}"
                                        class="btn btn-sm btn-outline-primary"
                                        title="Edit Pembayaran">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    {{-- HAPUS --}}

                                    @if($invoice->status !== 'lunas')

                                    <form
                                        method="POST"
                                        action="{{ route(
                                                    'invoice.destroy',
                                                    $invoice->id_invoice
                                                ) }}"
                                        class="d-inline"
                                        onsubmit="return confirm('Yakin ingin menghapus invoice ini?')">

                                        @csrf

                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn btn-sm btn-danger"
                                            title="Hapus">

                                            <i class="bi bi-trash"></i>

                                        </button>

                                    </form>

                                    @else

                                    <button
                                        type="button"
                                        class="btn btn-sm btn-secondary"
                                        disabled
                                        title="Invoice sudah lunas">

                                        <i class="bi bi-trash"></i>

                                    </button>

                                    @endif

                                </div>

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td
                                colspan="8"
                                class="text-center py-5">

                                <i
                                    class="bi bi-receipt display-5 text-muted">
                                </i>

                                <h6 class="mt-3">

                                    Belum ada invoice

                                </h6>

                                <p class="text-muted mb-0">

                                    Tidak ada invoice untuk periode

                                    <strong>

                                        {{ $bulanNama[$bulan] ?? '-' }}

                                        {{ $tahun }}

                                    </strong>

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


@endsection