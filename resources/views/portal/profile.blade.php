@extends('portal.layouts.app')

@section('title', 'Profil Saya')

@section('content')

<div class="container-fluid px-0">

    {{-- HEADER --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">

        <div>
            <h3 class="fw-bold mb-1">
                <i class="bi bi-person-circle me-2"></i>
                Profil Saya
            </h3>

            <p class="text-muted mb-0">
                Informasi data pelanggan dan kontak Anda.
            </p>
        </div>

    </div>


    {{-- PROFIL --}}
    <div class="row g-4">

        {{-- INFORMASI AKUN --}}
        <div class="col-lg-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body p-4 text-center">

                    <div
                        class="mx-auto mb-3 rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center"
                        style="width: 90px; height: 90px;">
                        <i class="bi bi-person-fill text-primary fs-1"></i>
                    </div>


                    <h5 class="fw-bold mb-1">
                        {{ $pelanggan->nama }}
                    </h5>

                    <div class="text-muted mb-3">
                        {{ $pelanggan->no_pelanggan }}
                    </div>


                    @if($pelanggan->status === 'aktif')

                    <span class="badge bg-success-subtle text-success px-3 py-2">
                        <i class="bi bi-check-circle me-1"></i>
                        Aktif
                    </span>

                    @else

                    <span class="badge bg-danger-subtle text-danger px-3 py-2">
                        <i class="bi bi-x-circle me-1"></i>
                        Tidak Aktif
                    </span>

                    @endif


                    <hr class="my-4">


                    <div class="text-start">

                        <div class="mb-3">

                            <div class="small text-muted mb-1">
                                Nomor Pelanggan
                            </div>

                            <div class="fw-semibold">
                                {{ $pelanggan->no_pelanggan }}
                            </div>

                        </div>


                        <div class="mb-3">

                            <div class="small text-muted mb-1">
                                Tanggal Pemasangan
                            </div>

                            <div class="fw-semibold">

                                @if($pelanggan->tanggal_pemasangan)

                                {{ \Carbon\Carbon::parse($pelanggan->tanggal_pemasangan)->translatedFormat('d F Y') }}

                                @else

                                -

                                @endif

                            </div>

                        </div>


                        <div>

                            <div class="small text-muted mb-1">
                                Status Layanan
                            </div>

                            <div class="fw-semibold">
                                {{ ucfirst($pelanggan->status) }}
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- FORM PROFIL --}}
        <div class="col-lg-8">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white border-0 p-4 pb-0">

                    <h5 class="fw-bold mb-1">
                        Informasi Pribadi
                    </h5>

                    <p class="text-muted small mb-0">
                        Perbarui informasi kontak Anda.
                    </p>

                </div>


                <div class="card-body p-4">

                    <form
                        action="{{ route('portal.profile.update') }}"
                        method="POST">

                        @csrf
                        @method('PUT')


                        {{-- NOMOR PELANGGAN --}}
                        <div class="mb-3">

                            <label class="form-label fw-semibold">
                                Nomor Pelanggan
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="{{ $pelanggan->no_pelanggan }}"
                                readonly>

                            <div class="form-text">
                                Nomor pelanggan tidak dapat diubah.
                            </div>

                        </div>


                        {{-- NAMA --}}
                        <div class="mb-3">

                            <label
                                for="nama"
                                class="form-label fw-semibold">
                                Nama Lengkap
                            </label>

                            <input
                                type="text"
                                name="nama"
                                id="nama"
                                class="form-control @error('nama') is-invalid @enderror"
                                value="{{ old('nama', $pelanggan->nama) }}"
                                required>

                            @error('nama')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror

                        </div>


                        {{-- ALAMAT --}}
                        <div class="mb-3">

                            <label
                                for="alamat"
                                class="form-label fw-semibold">
                                Alamat
                            </label>

                            <textarea
                                name="alamat"
                                id="alamat"
                                rows="3"
                                class="form-control @error('alamat') is-invalid @enderror"
                                required>{{ old('alamat', $pelanggan->alamat) }}</textarea>

                            @error('alamat')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror

                        </div>


                        <div class="row g-3">

                            {{-- NO HP --}}
                            <div class="col-md-6">

                                <label
                                    for="no_hp"
                                    class="form-label fw-semibold">
                                    Nomor HP
                                </label>

                                <input
                                    type="text"
                                    name="no_hp"
                                    id="no_hp"
                                    class="form-control @error('no_hp') is-invalid @enderror"
                                    value="{{ old('no_hp', $pelanggan->no_hp) }}"
                                    required>

                                @error('no_hp')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror

                            </div>


                            {{-- EMAIL --}}
                            <div class="col-md-6">

                                <label
                                    for="email"
                                    class="form-label fw-semibold">
                                    Email
                                </label>

                                <input
                                    type="email"
                                    name="email"
                                    id="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email', $pelanggan->email) }}"
                                    placeholder="contoh@email.com">

                                @error('email')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror

                            </div>

                        </div>


                        {{-- TOMBOL --}}
                        <div class="d-flex justify-content-end mt-4">

                            <button
                                type="submit"
                                class="btn btn-primary px-4">
                                <i class="bi bi-check-circle me-1"></i>
                                Simpan Perubahan
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection