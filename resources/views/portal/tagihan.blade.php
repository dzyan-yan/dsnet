@extends('portal.layouts.app')

@section('title', 'Tagihan')

@section('content')

<div class="container-fluid px-0">

    {{-- HEADER --}}
    <div class="mb-4">

        <h3 class="fw-bold mb-1">
            <i class="bi bi-receipt me-2"></i>
            Tagihan Bulan Ini
        </h3>

        <p class="text-muted mb-0">
            Informasi tagihan layanan internet Anda.
        </p>

    </div>


    {{-- INFORMASI PELANGGAN --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body p-4">

            <div class="row g-4">

                {{-- PELANGGAN --}}
                <div class="col-md-4">

                    <div class="small text-muted mb-1">
                        Pelanggan
                    </div>

                    <div class="fw-bold fs-5">
                        {{ $pelanggan->nama }}
                    </div>

                    <div class="text-muted">
                        {{ $pelanggan->no_pelanggan }}
                    </div>

                </div>


                {{-- PAKET --}}
                <div class="col-md-4">

                    <div class="small text-muted mb-1">
                        Paket Internet
                    </div>

                    <div class="fw-bold fs-5">

                        {{ $pelanggan->paket?->nama_paket ?? '-' }}

                    </div>

                </div>


                {{-- STATUS LAYANAN --}}
                <div class="col-md-4">

                    <div class="small text-muted mb-1">
                        Status Layanan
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

                </div>

            </div>

        </div>

    </div>


    {{-- TAGIHAN BULAN INI --}}
    @if($tagihan)

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white border-0 p-4">

            <div class="d-flex justify-content-between align-items-center">

                <div>

                    <h5 class="fw-bold mb-1">
                        Tagihan
                    </h5>

                    <div class="text-muted small">

                        {{ \Carbon\Carbon::create(
                                $tagihan->tahun_tagihan,
                                $tagihan->bulan_tagihan,
                                1
                            )->translatedFormat('F Y') }}

                    </div>

                </div>


                {{-- STATUS --}}
                @if($tagihan->status === 'lunas')

                <span class="badge bg-success-subtle text-success px-3 py-2">

                    <i class="bi bi-check-circle me-1"></i>

                    Lunas

                </span>

                @elseif($tagihan->status === 'batal')

                <span class="badge bg-secondary-subtle text-secondary px-3 py-2">

                    Batal

                </span>

                @else

                <span class="badge bg-danger-subtle text-danger px-3 py-2">

                    <i class="bi bi-clock me-1"></i>

                    Belum Bayar

                </span>

                @endif

            </div>

        </div>


        <div class="card-body p-4">

            <div class="row g-4">

                {{-- JUMLAH --}}
                <div class="col-md-4">

                    <div class="small text-muted mb-1">
                        Jumlah Tagihan
                    </div>

                    <div class="fs-3 fw-bold">

                        Rp {{ number_format(
                                $tagihan->jumlah_tagihan,
                                0,
                                ',',
                                '.'
                            ) }}

                    </div>

                </div>


                {{-- JATUH TEMPO --}}
                <div class="col-md-4">

                    <div class="small text-muted mb-1">
                        Jatuh Tempo
                    </div>

                    <div class="fw-bold fs-5">

                        {{ \Carbon\Carbon::parse(
                                $tagihan->jatuh_tempo
                            )->translatedFormat('d F Y') }}

                    </div>

                </div>


                {{-- TANGGAL BAYAR --}}
                <div class="col-md-4">

                    <div class="small text-muted mb-1">
                        Tanggal Pembayaran
                    </div>

                    <div class="fw-bold fs-5">

                        @if($tagihan->tanggal_bayar)

                        {{ \Carbon\Carbon::parse(
                                    $tagihan->tanggal_bayar
                                )->translatedFormat('d F Y') }}

                        @else

                        <span class="text-muted">
                            Belum dibayar
                        </span>

                        @endif

                    </div>

                </div>

            </div>


            {{-- METODE BAYAR --}}
            @if($tagihan->status === 'lunas')

            <hr class="my-4">

            <div class="row">

                <div class="col-md-4">

                    <div class="small text-muted mb-1">
                        Metode Pembayaran
                    </div>

                    <div class="fw-semibold">

                        {{ $tagihan->metode_bayar ?: '-' }}

                    </div>

                </div>

            </div>

            @endif

        </div>

    </div>

    @else

    {{-- TIDAK ADA TAGIHAN --}}
    <div class="card border-0 shadow-sm">

        <div class="card-body text-center py-5">

            <div class="mb-3">

                <i
                    class="bi bi-receipt text-muted"
                    style="font-size: 3rem;"></i>

            </div>

            <h5 class="fw-bold">
                Belum Ada Tagihan
            </h5>

            <p class="text-muted mb-0">

                Tidak terdapat tagihan untuk
                {{ now()->translatedFormat('F Y') }}.

            </p>

        </div>

    </div>

    @endif

</div>

@endsection