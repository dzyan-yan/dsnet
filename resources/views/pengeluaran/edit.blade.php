@extends('layouts.app')

@section('title', 'Edit Pengeluaran')

@section('content')

<div class="container-fluid py-3">

    {{-- ========================================================= --}}
    {{-- HEADER --}}
    {{-- ========================================================= --}}

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h3 class="fw-bold mb-1">
                <i class="bi bi-pencil-square text-warning me-2"></i>
                Edit Pengeluaran
            </h3>

            <p class="text-muted mb-0">
                Perbarui data pengeluaran DS Net
            </p>

        </div>

        <a
            href="{{ route('pengeluaran.index') }}"
            class="btn btn-secondary">

            <i class="bi bi-arrow-left me-1"></i>
            Kembali

        </a>

    </div>


    {{-- ========================================================= --}}
    {{-- FLASH ERROR --}}
    {{-- ========================================================= --}}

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
    {{-- VALIDATION ERROR --}}
    {{-- ========================================================= --}}

    @if($errors->any())

    <div class="alert alert-danger">

        <strong>
            Data belum dapat diperbarui.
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


    {{-- ========================================================= --}}
    {{-- FORM --}}
    {{-- ========================================================= --}}

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-warning">

            <i class="bi bi-wallet2 me-1"></i>

            <strong>
                Data Pengeluaran
            </strong>

        </div>


        <div class="card-body">

            <form
                method="POST"
                action="{{ route(
                    'pengeluaran.update',
                    $pengeluaran->id_pengeluaran
                ) }}">

                @csrf

                @method('PUT')


                <div class="row">


                    {{-- ================================================= --}}
                    {{-- TANGGAL --}}
                    {{-- ================================================= --}}

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Tanggal

                            <span class="text-danger">
                                *
                            </span>

                        </label>

                        <input
                            type="date"
                            name="tanggal"
                            value="{{ old(
                                'tanggal',
                                $pengeluaran->tanggal
                                    ? $pengeluaran->tanggal->format('Y-m-d')
                                    : ''
                            ) }}"
                            class="form-control @error('tanggal') is-invalid @enderror"
                            required>

                        @error('tanggal')

                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>

                        @enderror

                    </div>


                    {{-- ================================================= --}}
                    {{-- KATEGORI --}}
                    {{-- ================================================= --}}

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Kategori

                            <span class="text-danger">
                                *
                            </span>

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
                                {{ old(
                                    'kategori',
                                    $pengeluaran->kategori
                                ) === 'Biaya Langganan'
                                    ? 'selected'
                                    : '' }}>

                                Biaya Langganan

                            </option>


                            <option
                                value="Biaya Pengambilan"
                                {{ old(
                                    'kategori',
                                    $pengeluaran->kategori
                                ) === 'Biaya Pengambilan'
                                    ? 'selected'
                                    : '' }}>

                                Biaya Pengambilan

                            </option>


                            <option
                                value="Jasa PSB"
                                {{ old(
                                    'kategori',
                                    $pengeluaran->kategori
                                ) === 'Jasa PSB'
                                    ? 'selected'
                                    : '' }}>

                                Jasa PSB

                            </option>


                            <option
                                value="Lainnya"
                                {{ old(
                                    'kategori',
                                    $pengeluaran->kategori
                                ) === 'Lainnya'
                                    ? 'selected'
                                    : '' }}>

                                Lainnya

                            </option>

                        </select>

                        @error('kategori')

                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>

                        @enderror

                    </div>


                    {{-- ================================================= --}}
                    {{-- KETERANGAN --}}
                    {{-- ================================================= --}}

                    <div class="col-md-12 mb-3">

                        <label class="form-label">
                            Keterangan
                        </label>

                        <textarea
                            name="keterangan"
                            rows="3"
                            class="form-control @error('keterangan') is-invalid @enderror"
                            placeholder="Keterangan pengeluaran">{{ old(
                                'keterangan',
                                $pengeluaran->keterangan
                            ) }}</textarea>

                        @error('keterangan')

                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>

                        @enderror

                    </div>


                    {{-- ================================================= --}}
                    {{-- NOMINAL --}}
                    {{-- ================================================= --}}

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Nominal

                            <span class="text-danger">
                                *
                            </span>

                        </label>


                        <div class="input-group">

                            <span class="input-group-text">
                                Rp
                            </span>

                            <input
                                type="number"
                                name="nominal"
                                value="{{ old(
                                    'nominal',
                                    $pengeluaran->nominal
                                ) }}"
                                class="form-control @error('nominal') is-invalid @enderror"
                                min="0"
                                step="1"
                                required>

                            @error('nominal')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                            @enderror

                        </div>

                    </div>

                </div>


                {{-- ========================================================= --}}
                {{-- INFORMASI --}}
                {{-- ========================================================= --}}

                <div class="alert alert-info mt-2">

                    <i class="bi bi-info-circle me-1"></i>

                    Bulan dan tahun pengeluaran akan otomatis
                    mengikuti tanggal yang dipilih.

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