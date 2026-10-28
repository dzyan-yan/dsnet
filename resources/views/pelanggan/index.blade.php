@extends('layouts.app')

@section('title', 'Data Pelanggan')

@section('content')

<div class="container-fluid py-3">

    {{-- ========================================================= --}}
    {{-- HEADER --}}
    {{-- ========================================================= --}}

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="fw-bold mb-1">
                <i class="bi bi-people-fill text-primary me-2"></i>
                Data Pelanggan
            </h3>

            <p class="text-muted mb-0">
                Kelola data pelanggan DS Net
            </p>
        </div>

        <a href="{{ route('pelanggan.create') }}"
            class="btn btn-primary">

            <i class="bi bi-person-plus-fill me-1"></i>
            Tambah Pelanggan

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
    {{-- CARD DATA PELANGGAN --}}
    {{-- ========================================================= --}}

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">

            <div class="d-flex justify-content-between align-items-center">

                <div>

                    <h5 class="mb-1 fw-semibold">
                        Daftar Pelanggan
                    </h5>

                    <small class="text-muted">
                        Total {{ $pelanggans->count() }} pelanggan
                    </small>

                </div>

            </div>

        </div>


        <div class="card-body">

            <div class="table-responsive">

                <table id="tablePelanggan"
                    class="table table-hover align-middle w-100 data-table">

                    <thead class="table-light">

                        <tr>

                            <th class="text-center"
                                style="width: 50px;">
                                No
                            </th>

                            <th>
                                ID Pelanggan
                            </th>

                            <th>
                                Pelanggan
                            </th>

                            <th>
                                Alamat
                            </th>

                            <th>
                                Paket
                            </th>

                            <th class="text-center"
                                style="width: 100px;">
                                Status
                            </th>

                            <th class="text-center"
                                style="width: 230px;">
                                Aksi
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse($pelanggans as $pelanggan)

                        @php

                        /*
                        |--------------------------------------------------------------------------
                        | DATA DASAR
                        |--------------------------------------------------------------------------
                        */

                        $nama = trim($pelanggan->nama ?? '');

                        $noPelanggan =
                        $pelanggan->no_pelanggan
                        ?? $pelanggan->id;

                        $alamat =
                        trim($pelanggan->alamat ?? '');

                        /*
                        |--------------------------------------------------------------------------
                        | NOMOR WHATSAPP
                        |--------------------------------------------------------------------------
                        */

                        $noHp = preg_replace(
                        '/[^0-9]/',
                        '',
                        $pelanggan->no_hp ?? ''
                        );

                        if ($noHp) {

                        if (str_starts_with($noHp, '0')) {

                        $noHp = '62' . substr($noHp, 1);

                        } elseif (!str_starts_with($noHp, '62')) {

                        $noHp = '62' . $noHp;

                        }

                        }

                        /*
                        |--------------------------------------------------------------------------
                        | PAKET
                        |--------------------------------------------------------------------------
                        */

                        $paket =
                        $pelanggan->paket;

                        $namaPaket =
                        trim($paket?->nama_paket ?? '-');

                        $kecepatan =
                        trim($paket?->kecepatan ?? '');

                        $hargaPaket =
                        $paket?->harga ?? 0;

                        /*
                        |--------------------------------------------------------------------------
                        | PESAN WHATSAPP
                        |--------------------------------------------------------------------------
                        */

                        $pesanWa =
                        "Halo {$nama},\n\n" .
                        "Kami dari DS Net.\n\n" .
                        "ID Pelanggan: {$noPelanggan}\n" .
                        "Paket: {$namaPaket}\n";

                        if ($kecepatan) {

                        $pesanWa .=
                        "Kecepatan: {$kecepatan}\n";

                        }

                        $pesanWa .=
                        "Tagihan: Rp " .
                        number_format(
                        $hargaPaket,
                        0,
                        ',',
                        '.'
                        ) .
                        "\n\n" .
                        "Terima kasih telah menggunakan layanan DS Net.";

                        $linkWa = $noHp
                        ? 'https://wa.me/' .
                        $noHp .
                        '?text=' .
                        rawurlencode($pesanWa)
                        : null;

                        @endphp


                        <tr>

                            {{-- ================================================= --}}
                            {{-- NOMOR --}}
                            {{-- ================================================= --}}

                            <td class="text-center text-muted">

                                {{ $loop->iteration }}

                            </td>


                            {{-- ================================================= --}}
                            {{-- ID PELANGGAN --}}
                            {{-- ================================================= --}}

                            <td>

                                <span class="fw-semibold text-primary">

                                    {{ $noPelanggan }}

                                </span>

                            </td>


                            {{-- ================================================= --}}
                            {{-- PELANGGAN --}}
                            {{-- ================================================= --}}

                            <td>

                                <div class="d-flex align-items-center">

                                    <div class="
                                            rounded-circle
                                            bg-primary
                                            bg-opacity-10
                                            text-primary
                                            d-flex
                                            align-items-center
                                            justify-content-center
                                            me-2
                                        "
                                        style="width: 38px; height: 38px;">

                                        <i class="bi bi-person-fill"></i>

                                    </div>


                                    <div>

                                        <div class="fw-semibold">

                                            {{ $nama ?: '-' }}

                                        </div>

                                        @if($pelanggan->no_hp)

                                        <small class="text-muted">

                                            <i class="bi bi-phone me-1"></i>

                                            {{ $pelanggan->no_hp }}

                                        </small>

                                        @endif

                                    </div>

                                </div>

                            </td>


                            {{-- ================================================= --}}
                            {{-- ALAMAT --}}
                            {{-- ================================================= --}}

                            <td>

                                <span class="text-truncate d-inline-block"
                                    style="max-width: 250px;"
                                    title="{{ $alamat }}">

                                    {{ $alamat ?: '-' }}

                                </span>

                            </td>


                            {{-- ================================================= --}}
                            {{-- PAKET --}}
                            {{-- ================================================= --}}

                            <td>

                                @if($paket)

                                <span class="badge text-bg-primary">

                                    {{ $namaPaket }}

                                </span>

                                @if($kecepatan)

                                <div>

                                    <small class="text-muted">

                                        {{ $kecepatan }}

                                    </small>

                                </div>

                                @endif

                                @else

                                <span class="text-muted">

                                    Belum ada paket

                                </span>

                                @endif

                            </td>


                            {{-- ================================================= --}}
                            {{-- STATUS --}}
                            {{-- ================================================= --}}

                            <td class="text-center">

                                @if($pelanggan->status === 'aktif')

                                <span class="badge text-bg-success">

                                    <i class="bi bi-check-circle me-1"></i>
                                    Aktif

                                </span>

                                @else

                                <span class="badge text-bg-secondary">

                                    <i class="bi bi-x-circle me-1"></i>
                                    Nonaktif

                                </span>

                                @endif

                            </td>


                            {{-- ================================================= --}}
                            {{-- AKSI --}}
                            {{-- ================================================= --}}

                            <td>

                                <div class="d-flex justify-content-center gap-1">

                                    {{-- GENERATE INVOICE --}}

                                    @if($pelanggan->status === 'aktif')

                                    <a href="{{ route(
                                                        'pelanggan.invoice.create',
                                                        $pelanggan->id
                                                    ) }}"
                                        class="btn btn-sm btn-outline-success"
                                        title="Generate Invoice">

                                        <i class="bi bi-receipt"></i>

                                    </a>

                                    @else

                                    <button type="button"
                                        class="btn btn-sm btn-outline-secondary"
                                        disabled
                                        title="Pelanggan tidak aktif">

                                        <i class="bi bi-receipt"></i>

                                    </button>

                                    @endif


                                    {{-- DETAIL --}}

                                    <a href="{{ route(
                                                    'pelanggan.show',
                                                    $pelanggan->id
                                                ) }}"
                                        class="btn btn-sm btn-outline-primary"
                                        title="Detail">

                                        <i class="bi bi-eye"></i>

                                    </a>


                                    {{-- WHATSAPP --}}

                                    @if($linkWa)

                                    <a href="{{ $linkWa }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="btn btn-sm btn-outline-success"
                                        title="WhatsApp">

                                        <i class="bi bi-whatsapp"></i>

                                    </a>

                                    @else

                                    <button type="button"
                                        class="btn btn-sm btn-outline-secondary"
                                        disabled
                                        title="Nomor WhatsApp tidak tersedia">

                                        <i class="bi bi-whatsapp"></i>

                                    </button>

                                    @endif


                                    {{-- EDIT --}}

                                    <a href="{{ route(
                                                    'pelanggan.edit',
                                                    $pelanggan->id
                                                ) }}"
                                        class="btn btn-sm btn-outline-warning"
                                        title="Edit">

                                        <i class="bi bi-pencil-square"></i>

                                    </a>


                                    {{-- RESET PASSWORD --}}

                                    <button type="button"
                                        class="btn btn-sm btn-outline-dark"
                                        title="Reset Password"
                                        onclick="resetPassword({{ $pelanggan->id }})">

                                        <i class="bi bi-key-fill"></i>

                                    </button>


                                    {{-- HAPUS --}}

                                    <button type="button"
                                        class="btn btn-sm btn-outline-danger"
                                        title="Hapus"
                                        onclick="hapusPelanggan({{ $pelanggan->id }})">

                                        <i class="bi bi-trash"></i>

                                    </button>

                                </div>

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="7"
                                class="text-center py-5">

                                <i class="bi bi-people fs-1 text-muted"></i>

                                <h6 class="mt-3">
                                    Belum ada data pelanggan
                                </h6>

                                <p class="text-muted mb-3">
                                    Silakan tambahkan pelanggan baru.
                                </p>

                                <a href="{{ route('pelanggan.create') }}"
                                    class="btn btn-primary btn-sm">

                                    <i class="bi bi-person-plus me-1"></i>

                                    Tambah Pelanggan

                                </a>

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
{{-- FORM HAPUS --}}
{{-- ============================================================= --}}

<form id="formHapusPelanggan"
    method="POST"
    class="d-none">

    @csrf
    @method('DELETE')

</form>


{{-- ============================================================= --}}
{{-- FORM RESET PASSWORD --}}
{{-- ============================================================= --}}

<form id="formResetPassword"
    method="POST"
    class="d-none">

    @csrf

</form>


{{-- ============================================================= --}}
{{-- CSS HALAMAN --}}
{{-- ============================================================= --}}

@push('styles')

<style>
    #tablePelanggan th,
    #tablePelanggan td {
        vertical-align: middle;
    }

    #tablePelanggan .btn {
        min-width: 34px;
    }

    /*
    |--------------------------------------------------------------------------
    | DATATABLES
    |--------------------------------------------------------------------------
    */

    #tablePelanggan_wrapper {
        width: 100%;
    }

    .dt-search {
        margin-bottom: 1rem;
    }

    .dt-length {
        margin-bottom: 1rem;
    }

    .dt-search input {
        min-width: 280px;
    }

    .dt-length select {
        min-width: 80px;
        margin-left: 5px;
    }

    .dt-paging {
        margin-top: 1rem;
    }
</style>

@endpush


{{-- ============================================================= --}}
{{-- JAVASCRIPT HALAMAN --}}
{{-- ============================================================= --}}

@push('scripts')

<script>
    /*
    |--------------------------------------------------------------------------
    | RESET PASSWORD
    |--------------------------------------------------------------------------
    */

    function resetPassword(id) {

        if (
            !confirm(
                'Reset password pelanggan ini?\n\n' +
                'Password akan dikembalikan ke nomor pelanggan.'
            )
        ) {
            return;
        }

        const form =
            document.getElementById(
                'formResetPassword'
            );

        form.action =
            "{{ url('/pelanggan') }}/" +
            id +
            "/reset-password";

        form.submit();
    }


    /*
    |--------------------------------------------------------------------------
    | HAPUS PELANGGAN
    |--------------------------------------------------------------------------
    */

    function hapusPelanggan(id) {

        if (!confirm('Yakin ingin menghapus pelanggan ini?')) {
            return;
        }

        const form =
            document.getElementById('formHapusPelanggan');

        if (!form) {
            return;
        }

        form.action =
            "{{ url('/pelanggan') }}/" +
            id;

        form.submit();

    }
</script>

@endpush

@endsection