@extends('layouts.app')

@section('title', 'Edit Pelanggan')

@section('content')

<div class="container-fluid py-3">

    {{-- ========================================================= --}}
    {{-- HEADER --}}
    {{-- ========================================================= --}}

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="fw-bold mb-1">
                <i class="bi bi-pencil-square text-warning me-2"></i>
                Edit Pelanggan
            </h3>

            <p class="text-muted mb-0">
                Perbarui data pelanggan DS Net
            </p>
        </div>

        <a
            href="{{ route('pelanggan.index') }}"
            class="btn btn-secondary">

            <i class="bi bi-arrow-left me-1"></i>
            Kembali

        </a>

    </div>


    {{-- ========================================================= --}}
    {{-- FLASH MESSAGE SUCCESS --}}
    {{-- ========================================================= --}}

    @if(session('success'))

    <div
        class="alert alert-success alert-dismissible fade show"
        role="alert">

        <i class="bi bi-check-circle me-2"></i>

        <strong>Berhasil!</strong>

        {{ session('success') }}

        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="alert">
        </button>

    </div>

    @endif


    {{-- ========================================================= --}}
    {{-- FLASH MESSAGE ERROR --}}
    {{-- ========================================================= --}}

    @if(session('error'))

    <div
        class="alert alert-danger alert-dismissible fade show"
        role="alert">

        <i class="bi bi-exclamation-triangle me-2"></i>

        <strong>Gagal!</strong>

        {{ session('error') }}

        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="alert">
        </button>

    </div>

    @endif


    {{-- ========================================================= --}}
    {{-- VALIDATION ERROR --}}
    {{-- ========================================================= --}}

    @if ($errors->any())

    <div
        class="alert alert-danger"
        role="alert">

        <div class="fw-semibold mb-2">
            <i class="bi bi-exclamation-circle me-2"></i>
            Data belum dapat diperbarui.
        </div>

        <ul class="mb-0">

            @foreach ($errors->all() as $error)

            <li>
                {{ $error }}
            </li>

            @endforeach

        </ul>

    </div>

    @endif


    {{-- ========================================================= --}}
    {{-- FORM --}}
    {{-- ========================================================= --}}

    <div class="card shadow-sm border-0">

        <div class="card-header bg-warning">

            <i class="bi bi-person-fill me-1"></i>

            Data Pelanggan

        </div>


        <div class="card-body">

            <form
                method="POST"
                action="{{ route('pelanggan.update', $pelanggan->id) }}">

                @csrf
                @method('PUT')


                <div class="row">


                    {{-- ================================================= --}}
                    {{-- ID PELANGGAN --}}
                    {{-- ================================================= --}}

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            ID Pelanggan
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            value="{{ $pelanggan->no_pelanggan ?? $pelanggan->id }}"
                            readonly>

                        <small class="text-muted">
                            ID pelanggan dikelola oleh sistem.
                        </small>

                    </div>


                    {{-- ================================================= --}}
                    {{-- NAMA --}}
                    {{-- ================================================= --}}

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Nama Pelanggan

                            <span class="text-danger">*</span>

                        </label>

                        <input
                            type="text"
                            name="nama"
                            value="{{ old('nama', $pelanggan->nama) }}"
                            class="form-control @error('nama') is-invalid @enderror"
                            required>

                        @error('nama')

                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>

                        @enderror

                    </div>


                    {{-- ================================================= --}}
                    {{-- NO HP --}}
                    {{-- ================================================= --}}

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            No HP / WhatsApp
                        </label>

                        <input
                            type="text"
                            name="no_hp"
                            value="{{ old('no_hp', $pelanggan->no_hp) }}"
                            class="form-control @error('no_hp') is-invalid @enderror"
                            placeholder="08xxxxxxxxxx">

                        @error('no_hp')

                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>

                        @enderror

                    </div>


                    {{-- ================================================= --}}
                    {{-- TANGGAL PEMASANGAN --}}
                    {{-- ================================================= --}}

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Tanggal Pemasangan
                        </label>

                        <input
                            type="date"
                            name="tanggal_pemasangan"
                            value="{{ old(
                                'tanggal_pemasangan',
                                $pelanggan->tanggal_pemasangan
                                    ? \Carbon\Carbon::parse($pelanggan->tanggal_pemasangan)->format('Y-m-d')
                                    : ''
                            ) }}"
                            class="form-control @error('tanggal_pemasangan') is-invalid @enderror">

                        @error('tanggal_pemasangan')

                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>

                        @enderror

                    </div>


                    {{-- ================================================= --}}
                    {{-- ALAMAT --}}
                    {{-- ================================================= --}}

                    <div class="col-md-12 mb-3">

                        <label class="form-label">
                            Alamat
                        </label>

                        <textarea
                            name="alamat"
                            rows="3"
                            class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat', $pelanggan->alamat) }}</textarea>

                        @error('alamat')

                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>

                        @enderror

                    </div>


                    {{-- ================================================= --}}
                    {{-- PAKET --}}
                    {{-- ================================================= --}}

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Paket Internet

                            <span class="text-danger">*</span>

                        </label>

                        <select
                            name="id_paket"
                            class="form-select @error('id_paket') is-invalid @enderror"
                            required>

                            <option value="">
                                -- Pilih Paket --
                            </option>

                            @foreach($pakets as $paket)

                            <option
                                value="{{ $paket->id_paket }}"
                                {{ old('id_paket', $pelanggan->id_paket) == $paket->id_paket ? 'selected' : '' }}>

                                {{ $paket->nama_paket }}

                                -
                                Rp
                                {{ number_format($paket->harga, 0, ',', '.') }}

                            </option>

                            @endforeach

                        </select>

                        @error('id_paket')

                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>

                        @enderror

                    </div>


                    {{-- ================================================= --}}
                    {{-- STATUS --}}
                    {{-- ================================================= --}}

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Status

                            <span class="text-danger">*</span>

                        </label>

                        <select
                            name="status"
                            class="form-select @error('status') is-invalid @enderror"
                            required>

                            <option
                                value="aktif"
                                {{ old('status', $pelanggan->status) == 'aktif' ? 'selected' : '' }}>

                                Aktif

                            </option>

                            <option
                                value="nonaktif"
                                {{ old('status', $pelanggan->status) == 'nonaktif' ? 'selected' : '' }}>

                                Nonaktif

                            </option>

                        </select>

                        @error('status')

                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>

                        @enderror

                    </div>

                </div>


                {{-- ========================================================= --}}
                {{-- INFORMASI --}}
                {{-- ========================================================= --}}

                <div class="alert alert-warning mt-2">

                    <i class="bi bi-exclamation-triangle me-1"></i>

                    Perubahan paket hanya akan memengaruhi data paket
                    pelanggan. Invoice yang sudah dibuat sebelumnya
                    tetap menggunakan nominal pada saat invoice dibuat.

                </div>


                {{-- ========================================================= --}}
                {{-- BUTTON --}}
                {{-- ========================================================= --}}

                <div class="mt-4">

                    <button
                        type="submit"
                        class="btn btn-success">

                        <i class="bi bi-save me-1"></i>
                        Simpan Perubahan

                    </button>


                    <a
                        href="{{ route('pelanggan.show', $pelanggan->id) }}"
                        class="btn btn-secondary">

                        <i class="bi bi-x-circle me-1"></i>
                        Batal

                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection