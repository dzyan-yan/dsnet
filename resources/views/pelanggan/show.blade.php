@extends('layouts.app')

@section('title', 'Detail Pelanggan')

@section('content')

<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3 class="mb-0">
            <i class="bi bi-person-vcard-fill text-primary"></i>
            Detail Pelanggan
        </h3>

        <a
            href="{{ route('pelanggan.index') }}"
            class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>

    </div>


    <div class="row">

        {{-- ====================================================== --}}
        {{-- DATA PELANGGAN --}}
        {{-- ====================================================== --}}

        <div class="col-lg-8">

            <div class="card shadow-sm border-0">

                <div class="card-header bg-primary text-white">

                    <i class="bi bi-person-circle"></i>

                    Informasi Pelanggan

                </div>


                <div class="card-body">

                    <table class="table table-borderless">

                        <tr>
                            <th width="200">
                                ID Pelanggan
                            </th>

                            <td>
                                <strong>
                                    {{ $pelanggan->no_pelanggan ?? $pelanggan->id }}
                                </strong>
                            </td>
                        </tr>


                        <tr>
                            <th>
                                Nama
                            </th>

                            <td>
                                {{ $pelanggan->nama }}
                            </td>
                        </tr>


                        <tr>
                            <th>
                                Alamat
                            </th>

                            <td>
                                {{ $pelanggan->alamat ?? '-' }}
                            </td>
                        </tr>


                        <tr>
                            <th>
                                No HP
                            </th>

                            <td>

                                @if($pelanggan->no_hp)

                                <a
                                    href="https://wa.me/{{ preg_replace('/^0/', '62', $pelanggan->no_hp) }}"
                                    target="_blank"
                                    class="text-decoration-none">

                                    <i class="bi bi-whatsapp text-success"></i>

                                    {{ $pelanggan->no_hp }}

                                </a>

                                @else

                                -

                                @endif

                            </td>
                        </tr>


                        <tr>
                            <th>
                                Paket Internet
                            </th>

                            <td>

                                {{ $pelanggan->paket->nama_paket ?? '-' }}

                            </td>
                        </tr>


                        <tr>
                            <th>
                                Biaya Paket
                            </th>

                            <td>

                                @if($pelanggan->paket)

                                Rp
                                {{ number_format($pelanggan->paket->harga, 0, ',', '.') }}

                                @else

                                -

                                @endif

                            </td>
                        </tr>


                        <tr>
                            <th>
                                Tanggal Pasang
                            </th>

                            <td>

                                {{ $pelanggan->tanggal_pemasangan
                                    ? \Carbon\Carbon::parse($pelanggan->tanggal_pemasangan)->format('d-m-Y')
                                    : '-' }}

                            </td>
                        </tr>


                        <tr>
                            <th>
                                Status
                            </th>

                            <td>

                                @if($pelanggan->status === 'aktif')

                                <span class="badge bg-success fs-6">

                                    <i class="bi bi-check-circle-fill"></i>

                                    Aktif

                                </span>

                                @else

                                <span class="badge bg-danger fs-6">

                                    <i class="bi bi-x-circle-fill"></i>

                                    Non Aktif

                                </span>

                                @endif

                            </td>

                        </tr>

                    </table>

                </div>

            </div>

        </div>


        {{-- ====================================================== --}}
        {{-- STATISTIK --}}
        {{-- ====================================================== --}}

        <div class="col-lg-4">


            {{-- TOTAL INVOICE --}}

            <div class="card shadow-sm border-0 mb-3">

                <div class="card-body text-center">

                    <i class="bi bi-receipt-cutoff display-6 text-primary"></i>

                    <h5 class="mt-2">

                        {{ $totalInvoice }}

                    </h5>

                    <div class="text-muted">

                        Total Invoice

                    </div>

                </div>

            </div>


            {{-- LUNAS --}}

            <div class="card shadow-sm border-0 mb-3">

                <div class="card-body text-center">

                    <i class="bi bi-check-circle-fill display-6 text-success"></i>

                    <h5 class="mt-2">

                        {{ $totalLunas }}

                    </h5>

                    <div class="text-muted">

                        Sudah Lunas

                    </div>

                </div>

            </div>


            {{-- BELUM BAYAR --}}

            <div class="card shadow-sm border-0">

                <div class="card-body text-center">

                    <i class="bi bi-exclamation-circle-fill display-6 text-danger"></i>

                    <h5 class="mt-2">

                        {{ $totalBelum }}

                    </h5>

                    <div class="text-muted">

                        Belum Bayar

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- ====================================================== --}}
    {{-- RIWAYAT INVOICE --}}
    {{-- ====================================================== --}}

    <div class="card shadow-sm border-0 mt-4">

        <div class="card-header bg-dark text-white">

            <i class="bi bi-clock-history"></i>

            Riwayat Invoice

        </div>


        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-primary">

                        <tr>

                            <th width="70">
                                No
                            </th>

                            <th>
                                Bulan
                            </th>

                            <th>
                                Total Tagihan
                            </th>

                            <th>
                                Status
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse($invoices as $invoice)

                        <tr>

                            <td>
                                {{ $loop->iteration }}
                            </td>


                            <td>

                                {{ sprintf('%02d', $invoice->bulan_tagihan) }}/{{ $invoice->tahun_tagihan }}

                            </td>


                            <td>

                                Rp
                                {{ number_format($invoice->jumlah_tagihan, 0, ',', '.') }}

                            </td>


                            <td>

                                @if($invoice->status === 'lunas')

                                <span class="badge bg-success">

                                    <i class="bi bi-check-circle"></i>

                                    Lunas

                                </span>

                                @else

                                <span class="badge bg-danger">

                                    <i class="bi bi-x-circle"></i>

                                    Belum Bayar

                                </span>

                                @endif

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td
                                colspan="4"
                                class="text-center text-muted py-4">

                                <i class="bi bi-receipt display-6"></i>

                                <div class="mt-2">

                                    Belum ada invoice.

                                </div>

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>


    {{-- ====================================================== --}}
    {{-- ACTION --}}
    {{-- ====================================================== --}}

    <div class="mt-3">

        <a
            href="{{ route('pelanggan.edit', $pelanggan->id) }}"
            class="btn btn-warning">

            <i class="bi bi-pencil-square"></i>

            Edit Pelanggan

        </a>


        <a
            href="{{ route('pelanggan.index') }}"
            class="btn btn-secondary">

            <i class="bi bi-arrow-left"></i>

            Kembali

        </a>

    </div>

</div>


@if(session('success'))

<script>
    document.addEventListener('DOMContentLoaded', function() {

        Swal.fire({
            title: 'Berhasil',
            text: @json(session('success')),
            icon: 'success',
            timer: 2000,
            timerProgressBar: true,
            showConfirmButton: false
        });

    });
</script>

@endif
@endsection