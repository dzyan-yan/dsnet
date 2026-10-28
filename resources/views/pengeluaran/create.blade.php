@extends('layouts.app')

@section('title', 'Tambah Pengeluaran')

@section('content')

<div class="container-fluid py-3">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="fw-bold mb-1">
                <i class="bi bi-wallet2 text-primary me-2"></i>
                Tambah Pengeluaran
            </h3>

            <p class="text-muted mb-0">
                Tambahkan data pengeluaran DS Net
            </p>
        </div>

        <a
            href="{{ route('pengeluaran.index') }}"
            class="btn btn-secondary">

            <i class="bi bi-arrow-left me-1"></i>
            Kembali

        </a>

    </div>


    {{-- FLASH ERROR --}}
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


    {{-- VALIDATION ERROR --}}
    @if($errors->any())

    <div class="alert alert-danger">

        <strong>
            Data belum dapat disimpan.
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


    {{-- FORM --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white">

            <strong>
                <i class="bi bi-wallet2 me-1"></i>
                Data Pengeluaran
            </strong>

        </div>


        <div class="card-body">

            <form
                method="POST"
                action="{{ route('pengeluaran.store') }}">

                @csrf


                <div class="row">


                    {{-- TANGGAL --}}
                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Tanggal
                            <span class="text-danger">*</span>
                        </label>

                        <input
                            type="date"
                            name="tanggal"
                            value="{{ old('tanggal', date('Y-m-d')) }}"
                            class="form-control @error('tanggal') is-invalid @enderror"
                            required>

                        @error('tanggal')

                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>

                        @enderror

                    </div>


                    {{-- TAHUN --}}
                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Tahun
                            <span class="text-danger">*</span>
                        </label>

                        <input
                            type="number"
                            name="tahun"
                            value="{{ old('tahun', date('Y')) }}"
                            class="form-control @error('tahun') is-invalid @enderror"
                            min="2000"
                            max="2100"
                            required>

                        @error('tahun')

                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>

                        @enderror

                    </div>


                    {{-- BULAN --}}
                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Bulan
                            <span class="text-danger">*</span>
                        </label>

                        <select
                            name="bulan"
                            class="form-select @error('bulan') is-invalid @enderror"
                            required>

                            <option value="">
                                -- Pilih Bulan --
                            </option>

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

                            @foreach($bulanNama as $nomor => $nama)

                            <option
                                value="{{ $nomor }}"
                                {{ old('bulan', date('n')) == $nomor ? 'selected' : '' }}>

                                {{ $nama }}

                            </option>

                            @endforeach

                        </select>

                        @error('bulan')

                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>

                        @enderror

                    </div>


                    {{-- KATEGORI --}}
                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Kategori
                            <span class="text-danger">*</span>
                        </label>

                        <select
                            name="kategori"
                            class="form-select @error('kategori') is-invalid @enderror"
                            required>

                            <option value="">
                                -- Pilih Kategori --
                            </option>

                            <option
                                value="Biaya Langganan"
                                {{ old('kategori') == 'Biaya Langganan' ? 'selected' : '' }}>

                                Biaya Langganan

                            </option>

                            <option
                                value="Biaya Pengambilan"
                                {{ old('kategori') == 'Biaya Pengambilan' ? 'selected' : '' }}>

                                Biaya Pengambilan

                            </option>

                            <option
                                value="Jasa PSB"
                                {{ old('kategori') == 'Jasa PSB' ? 'selected' : '' }}>

                                Jasa PSB

                            </option>

                            <option
                                value="Lainnya"
                                {{ old('kategori') == 'Lainnya' ? 'selected' : '' }}>

                                Lainnya

                            </option>

                        </select>

                        @error('kategori')

                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>

                        @enderror

                    </div>


                    {{-- KETERANGAN --}}
                    <div class="col-md-12 mb-3">

                        <label class="form-label">
                            Keterangan
                        </label>

                        <textarea
                            name="keterangan"
                            rows="3"
                            class="form-control @error('keterangan') is-invalid @enderror"
                            placeholder="Contoh: Pembayaran bandwidth internet">{{ old('keterangan') }}</textarea>

                        @error('keterangan')

                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>

                        @enderror

                    </div>


                    {{-- NOMINAL --}}
                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Nominal
                            <span class="text-danger">*</span>
                        </label>

                        <div class="input-group">

                            <span class="input-group-text">
                                Rp
                            </span>

                            <input
                                type="number"
                                name="nominal"
                                value="{{ old('nominal') }}"
                                class="form-control @error('nominal') is-invalid @enderror"
                                min="0"
                                step="1"
                                placeholder="0"
                                required>

                            @error('nominal')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                            @enderror

                        </div>

                    </div>

                </div>


                {{-- BUTTON --}}
                <div class="mt-3">

                    <button
                        type="submit"
                        class="btn btn-success">

                        <i class="bi bi-save me-1"></i>
                        Simpan Pengeluaran

                    </button>

                    <a
                        href="{{ route('pengeluaran.index') }}"
                        class="btn btn-secondary">

                        Batal

                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection