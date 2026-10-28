@extends('layouts.app')

@section('title', 'Edit Pembayaran Invoice')

@section('content')

<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h3 class="mb-1">
                <i class="bi bi-pencil-square me-2"></i>
                Edit Pembayaran Invoice
            </h3>

            <div class="text-muted">
                Perbarui informasi pembayaran invoice
            </div>

        </div>

        <a
            href="{{ route('invoice.index') }}"
            class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </a>

    </div>


    {{-- ERROR --}}
    @if($errors->any())

    <div class="alert alert-danger">

        <strong>
            Periksa kembali data berikut:
        </strong>

        <ul class="mb-0 mt-2">

            @foreach($errors->all() as $error)

            <li>
                {{ $error }}
            </li>

            @endforeach

        </ul>

    </div>

    @endif


    <div class="row">

        <div class="col-lg-8">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white py-3">

                    <strong>
                        <i class="bi bi-receipt me-2"></i>
                        Informasi Invoice
                    </strong>

                </div>


                <div class="card-body">


                    {{-- INFORMASI INVOICE --}}
                    <div class="row mb-4">

                        <div class="col-md-6 mb-3">

                            <div class="text-muted small">
                                Nomor Invoice
                            </div>

                            <div class="fw-semibold">

                                INV-{{ str_pad(
                                    $invoice->id_invoice,
                                    6,
                                    '0',
                                    STR_PAD_LEFT
                                ) }}

                            </div>

                        </div>


                        <div class="col-md-6 mb-3">

                            <div class="text-muted small">
                                Pelanggan
                            </div>

                            <div class="fw-semibold">

                                {{ $invoice->pelanggan->nama ?? '-' }}

                            </div>

                        </div>


                        <div class="col-md-6 mb-3">

                            <div class="text-muted small">
                                No. Pelanggan
                            </div>

                            <div>

                                {{ $invoice->pelanggan->no_pelanggan ?? '-' }}

                            </div>

                        </div>


                        <div class="col-md-6 mb-3">

                            <div class="text-muted small">
                                Paket
                            </div>

                            <div>

                                {{ $invoice->pelanggan->paket->nama_paket ?? '-' }}

                            </div>

                        </div>


                        <div class="col-md-6 mb-3">

                            <div class="text-muted small">
                                Bulan Tagihan
                            </div>

                            <div class="fw-semibold">

                                {{ \Carbon\Carbon::create(
                                    $invoice->tahun_tagihan,
                                    $invoice->bulan_tagihan,
                                    1
                                )->translatedFormat('F Y') }}

                            </div>

                        </div>


                        <div class="col-md-6 mb-3">

                            <div class="text-muted small">
                                Jumlah Tagihan
                            </div>

                            <div class="fw-semibold text-primary">

                                Rp {{ number_format(
                                    $invoice->jumlah_tagihan,
                                    0,
                                    ',',
                                    '.'
                                ) }}

                            </div>

                        </div>

                    </div>


                    <hr>


                    {{-- FORM --}}
                    <form
                        method="POST"
                        action="{{ route(
                            'invoice.update',
                            $invoice->id_invoice
                        ) }}">

                        @csrf

                        @method('PUT')


                        {{-- STATUS --}}
                        <div class="mb-3">

                            <label class="form-label fw-semibold">
                                Status Pembayaran
                            </label>

                            <select
                                name="status"
                                id="status"
                                class="form-select"
                                required>

                                <option
                                    value="belum bayar"
                                    {{ old(
                                        'status',
                                        $invoice->status
                                    ) === 'belum bayar'
                                        ? 'selected'
                                        : '' }}>
                                    Belum Bayar
                                </option>

                                <option
                                    value="lunas"
                                    {{ old(
                                        'status',
                                        $invoice->status
                                    ) === 'lunas'
                                        ? 'selected'
                                        : '' }}>
                                    Lunas
                                </option>

                            </select>

                        </div>


                        {{-- TANGGAL BAYAR --}}
                        <div class="mb-3">

                            <label class="form-label fw-semibold">

                                Tanggal Pembayaran

                                <span
                                    id="requiredTanggal"
                                    class="text-danger">
                                    *
                                </span>

                            </label>

                            <input
                                type="date"
                                name="tanggal_bayar"
                                id="tanggal_bayar"
                                class="form-control"
                                value="{{ old(
                                    'tanggal_bayar',
                                    $invoice->tanggal_bayar
                                        ? \Carbon\Carbon::parse(
                                            $invoice->tanggal_bayar
                                        )->format('Y-m-d')
                                        : ''
                                ) }}">

                            <div class="form-text">

                                Isi sesuai tanggal pelanggan benar-benar
                                melakukan pembayaran.

                            </div>

                        </div>


                        {{-- METODE BAYAR --}}
                        <div class="mb-4">

                            <label class="form-label fw-semibold">

                                Metode Pembayaran

                            </label>

                            <select
                                name="metode_bayar"
                                id="metode_bayar"
                                class="form-select">

                                <option value="">
                                    -- Pilih Metode --
                                </option>

                                <option
                                    value="Cash"
                                    {{ old(
                                        'metode_bayar',
                                        $invoice->metode_bayar
                                    ) === 'Cash'
                                        ? 'selected'
                                        : '' }}>
                                    Cash
                                </option>

                                <option
                                    value="Transfer"
                                    {{ old(
                                        'metode_bayar',
                                        $invoice->metode_bayar
                                    ) === 'Transfer'
                                        ? 'selected'
                                        : '' }}>
                                    Transfer
                                </option>

                                <option
                                    value="QRIS"
                                    {{ old(
                                        'metode_bayar',
                                        $invoice->metode_bayar
                                    ) === 'QRIS'
                                        ? 'selected'
                                        : '' }}>
                                    QRIS
                                </option>

                                <option
                                    value="Lainnya"
                                    {{ old(
                                        'metode_bayar',
                                        $invoice->metode_bayar
                                    ) === 'Lainnya'
                                        ? 'selected'
                                        : '' }}>
                                    Lainnya
                                </option>

                            </select>

                        </div>


                        {{-- BUTTON --}}
                        <div class="d-flex justify-content-end gap-2">

                            <a
                                href="{{ route('invoice.index') }}"
                                class="btn btn-outline-secondary">

                                Batal

                            </a>

                            <button
                                type="submit"
                                class="btn btn-primary">

                                <i class="bi bi-check-lg me-1"></i>

                                Simpan Perubahan

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>


        {{-- INFORMASI --}}
        <div class="col-lg-4 mt-3 mt-lg-0">

            <div class="card border-0 shadow-sm">

                <div class="card-body">

                    <h6 class="fw-bold">

                        <i class="bi bi-info-circle me-2"></i>

                        Catatan

                    </h6>

                    <p class="text-muted small mb-0">

                        Bulan tagihan dan nominal invoice tidak diubah
                        melalui halaman ini.

                        <br><br>

                        Contoh:

                        <br>

                        <strong>Tagihan:</strong>
                        Januari 2026

                        <br>

                        <strong>Dibayar:</strong>
                        April 2026

                        <br><br>

                        Tanggal pembayaran akan digunakan sebagai
                        tanggal pemasukan pada laporan keuangan.

                    </p>

                </div>

            </div>

        </div>

    </div>

</div>


@push('scripts')

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const status = document.getElementById('status');
        const tanggal = document.getElementById('tanggal_bayar');
        const metode = document.getElementById('metode_bayar');
        const requiredTanggal =
            document.getElementById('requiredTanggal');


        function updateForm() {

            if (status.value === 'lunas') {

                tanggal.required = true;
                requiredTanggal.style.display = 'inline';

                metode.disabled = false;

            } else {

                tanggal.required = false;
                requiredTanggal.style.display = 'none';

                tanggal.value = '';
                metode.value = '';
                metode.disabled = true;

            }

        }


        status.addEventListener(
            'change',
            updateForm
        );


        updateForm();

    });
</script>

@endpush

@endsection