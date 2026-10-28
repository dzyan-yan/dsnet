@extends('layouts.app')

@section('title', 'Tambah Pelanggan')

@section('content')

<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="mb-1">
                Tambah Pelanggan
            </h3>

            <p class="text-muted mb-0">
                Tambahkan pelanggan baru DS Net
            </p>
        </div>

        <a
            href="{{ route('pelanggan.index') }}"
            class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </a>

    </div>


    {{-- ERROR VALIDASI --}}
    @if ($errors->any())

    <div class="alert alert-danger">

        <strong>
            Data belum dapat disimpan.
        </strong>

        <ul class="mb-0 mt-2">

            @foreach ($errors->all() as $error)

            <li>
                {{ $error }}
            </li>

            @endforeach

        </ul>

    </div>

    @endif


    {{-- FORM --}}
    <div class="card dashboard-card">

        <div class="card-body">

            <form
                method="POST"
                action="{{ route('pelanggan.store') }}">

                @csrf


                <div class="row">

                    {{-- NAMA --}}
                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Nama Pelanggan
                            <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            name="nama"
                            class="form-control @error('nama') is-invalid @enderror"
                            value="{{ old('nama') }}"
                            placeholder="Masukkan nama pelanggan"
                            required>

                        @error('nama')

                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>

                        @enderror

                    </div>


                    {{-- NO HP --}}
                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            No HP / WhatsApp
                        </label>

                        <input
                            type="text"
                            name="no_hp"
                            class="form-control @error('no_hp') is-invalid @enderror"
                            value="{{ old('no_hp') }}"
                            placeholder="08xxxxxxxxxx">

                        @error('no_hp')

                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>

                        @enderror

                    </div>


                    {{-- ALAMAT --}}
                    <div class="col-md-12 mb-3">

                        <label class="form-label">
                            Alamat
                        </label>

                        <textarea
                            name="alamat"
                            class="form-control @error('alamat') is-invalid @enderror"
                            rows="3"
                            placeholder="Masukkan alamat pelanggan">{{ old('alamat') }}</textarea>

                        @error('alamat')

                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>

                        @enderror

                    </div>


                    {{-- TANGGAL PEMASANGAN --}}
                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Tanggal Pemasangan
                            <span class="text-danger">*</span>
                        </label>

                        <input
                            type="date"
                            name="tanggal_pemasangan"
                            class="form-control @error('tanggal_pemasangan') is-invalid @enderror"
                            value="{{ old('tanggal_pemasangan', date('Y-m-d')) }}"
                            required>

                        @error('tanggal_pemasangan')

                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>

                        @enderror

                    </div>


                    {{-- PAKET --}}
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
                                {{ old('id_paket') == $paket->id_paket ? 'selected' : '' }}>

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

                </div>


                {{-- INFORMASI --}}
                <div class="alert alert-info mt-2">

                    <i class="bi bi-info-circle me-1"></i>

                    Setelah pelanggan disimpan, sistem akan
                    otomatis membuat <strong>invoice pertama</strong>
                    sesuai harga paket yang dipilih.

                </div>


                {{-- BUTTON --}}
                <div class="mt-4">

                    <button
                        type="submit"
                        class="btn btn-success">

                        <i class="bi bi-check-circle me-1"></i>

                        Simpan Pelanggan

                    </button>


                    <a
                        href="{{ route('pelanggan.index') }}"
                        class="btn btn-secondary">

                        Batal

                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection