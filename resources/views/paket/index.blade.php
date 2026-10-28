@extends('layouts.app')

@section('title', 'Data Paket Layanan')

@section('content')

<div class="container-fluid py-3">

    {{-- ========================================================= --}}
    {{-- HEADER --}}
    {{-- ========================================================= --}}

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h3 class="fw-bold mb-1">

                <i class="bi bi-box-seam-fill text-primary me-2"></i>

                Data Paket Layanan

            </h3>

            <p class="text-muted mb-0">

                Kelola paket layanan internet DS Net

            </p>

        </div>


        {{-- TAMBAH PAKET --}}

        <a
            href="{{ route('paket.create') }}"
            class="btn btn-primary">

            <i class="bi bi-plus-circle me-1"></i>

            Tambah Paket

        </a>

    </div>


    {{-- ========================================================= --}}
    {{-- FLASH MESSAGE --}}
    {{-- ========================================================= --}}

    @if(session('success'))

    <div
        class="alert alert-success alert-dismissible fade show"
        role="alert">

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

    <div
        class="alert alert-danger alert-dismissible fade show"
        role="alert">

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
    {{-- CARD DATA --}}
    {{-- ========================================================= --}}

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">

            <div class="d-flex justify-content-between align-items-center">

                <div>

                    <h5 class="fw-semibold mb-1">

                        Daftar Paket Layanan

                    </h5>

                    <small class="text-muted">

                        Total {{ $pakets->count() }} paket

                    </small>

                </div>

            </div>

        </div>


        <div class="card-body">

            <div class="table-responsive">

                <table
                    id="tablePaket"
                    class="table table-hover align-middle w-100">

                    <thead class="table-light">

                        <tr>

                            <th
                                class="text-center"
                                style="width:60px;">

                                No

                            </th>

                            <th>
                                ID Paket
                            </th>

                            <th>
                                Nama Paket
                            </th>

                            <th>
                                Kecepatan
                            </th>

                            <th>
                                Harga
                            </th>

                            <th>
                                Masa Aktif
                            </th>

                            <th
                                class="text-center"
                                style="width:140px;">

                                Aksi

                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse($pakets as $paket)

                        <tr>

                            {{-- NO --}}

                            <td class="text-center text-muted">

                                {{ $loop->iteration }}

                            </td>


                            {{-- ID PAKET --}}

                            <td>

                                <span class="fw-semibold text-primary">

                                    {{ $paket->id_paket }}

                                </span>

                            </td>


                            {{-- NAMA PAKET --}}

                            <td>

                                <div class="d-flex align-items-center">

                                    <div
                                        class="rounded-circle
                                                   bg-primary
                                                   bg-opacity-10
                                                   text-primary
                                                   d-flex
                                                   align-items-center
                                                   justify-content-center
                                                   me-2"
                                        style="width:38px;height:38px;">

                                        <i class="bi bi-wifi"></i>

                                    </div>


                                    <div>

                                        <div class="fw-semibold">

                                            {{ $paket->nama_paket }}

                                        </div>

                                        @if(!empty($paket->deskripsi))

                                        <small class="text-muted">

                                            {{ $paket->deskripsi }}

                                        </small>

                                        @endif

                                    </div>

                                </div>

                            </td>


                            {{-- KECEPATAN --}}

                            <td>

                                @if($paket->kecepatan)

                                <span class="badge bg-primary">

                                    <i class="bi bi-speedometer2 me-1"></i>

                                    {{ $paket->kecepatan }}

                                </span>

                                @else

                                <span class="text-muted">
                                    -
                                </span>

                                @endif

                            </td>


                            {{-- HARGA --}}

                            <td>

                                <span class="fw-semibold">

                                    Rp
                                    {{ number_format(
                                            $paket->harga,
                                            0,
                                            ',',
                                            '.'
                                        ) }}

                                </span>

                            </td>


                            {{-- MASA AKTIF --}}

                            <td>

                                {{ $paket->deskripsi ?: '-' }}

                            </td>


                            {{-- AKSI --}}

                            <td class="text-center">

                                <div
                                    class="d-flex
                                               justify-content-center
                                               gap-1">

                                    {{-- EDIT --}}

                                    <a
                                        href="{{ route(
                                                'paket.edit',
                                                $paket->id_paket
                                            ) }}"
                                        class="btn btn-sm btn-outline-warning"
                                        title="Edit Paket">

                                        <i class="bi bi-pencil-square"></i>

                                    </a>


                                    {{-- HAPUS --}}

                                    <form
                                        action="{{ route(
                                                'paket.destroy',
                                                $paket->id_paket
                                            ) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm(
                                                'Yakin ingin menghapus paket {{ $paket->nama_paket }}?'
                                            )">

                                        @csrf

                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn btn-sm btn-outline-danger"
                                            title="Hapus Paket">

                                            <i class="bi bi-trash"></i>

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td
                                colspan="7"
                                class="text-center py-5">

                                <i
                                    class="bi bi-box-seam display-5 text-muted">
                                </i>

                                <h6 class="mt-3">

                                    Belum ada paket layanan

                                </h6>

                                <p class="text-muted mb-3">

                                    Silakan tambahkan paket layanan baru.

                                </p>

                                <a
                                    href="{{ route('paket.create') }}"
                                    class="btn btn-primary btn-sm">

                                    <i class="bi bi-plus-circle me-1"></i>

                                    Tambah Paket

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


{{-- ========================================================= --}}
{{-- DATATABLE CSS --}}
{{-- ========================================================= --}}

@push('styles')

<link
    rel="stylesheet"
    href="https://cdn.datatables.net/2.3.3/css/dataTables.bootstrap5.min.css">

<style>
    #tablePaket th,
    #tablePaket td {
        vertical-align: middle;
    }

    #tablePaket .btn {
        min-width: 34px;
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
    }

    .dt-paging {
        margin-top: 1rem;
    }
</style>

@endpush


{{-- ========================================================= --}}
{{-- DATATABLE JAVASCRIPT --}}
{{-- ========================================================= --}}

@push('scripts')

<script src="https://cdn.datatables.net/2.3.3/js/dataTables.min.js"></script>

<script src="https://cdn.datatables.net/2.3.3/js/dataTables.bootstrap5.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const table =
            document.getElementById('tablePaket');

        if (!table) {
            return;
        }


        new DataTable(table, {

            /*
            |--------------------------------------------------------------------------
            | DATA DEFAULT
            |--------------------------------------------------------------------------
            */

            pageLength: 10,


            /*
            |--------------------------------------------------------------------------
            | JUMLAH DATA
            |--------------------------------------------------------------------------
            */

            lengthMenu: [
                [10, 25, 50, 100],
                [10, 25, 50, 100]
            ],


            /*
            |--------------------------------------------------------------------------
            | SEARCH
            |--------------------------------------------------------------------------
            */

            searching: true,


            /*
            |--------------------------------------------------------------------------
            | SORTING
            |--------------------------------------------------------------------------
            */

            ordering: true,

            order: [
                [1, 'asc']
            ],


            /*
            |--------------------------------------------------------------------------
            | PAGINATION
            |--------------------------------------------------------------------------
            */

            paging: true,


            /*
            |--------------------------------------------------------------------------
            | INFO
            |--------------------------------------------------------------------------
            */

            info: true,


            /*
            |--------------------------------------------------------------------------
            | KOLOM TIDAK BISA DI-SORT
            |--------------------------------------------------------------------------
            */

            columnDefs: [

                {
                    orderable: false,
                    targets: [0, 6]
                }

            ],


            /*
            |--------------------------------------------------------------------------
            | BAHASA INDONESIA
            |--------------------------------------------------------------------------
            */

            language: {

                search: '',

                searchPlaceholder: 'Cari ID, nama paket, kecepatan...',

                lengthMenu: 'Tampilkan _MENU_ data',

                info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ paket',

                infoEmpty: 'Tidak ada paket',

                infoFiltered: '(difilter dari _MAX_ total paket)',

                zeroRecords: 'Paket tidak ditemukan',

                emptyTable: 'Belum ada data paket',

                paginate: {

                    first: 'Awal',

                    last: 'Akhir',

                    next: '›',

                    previous: '‹'

                }

            }

        });

    });
</script>

@endpush

@endsection