<!DOCTYPE html>
<html lang="id">

<head>
    @php

    $bulanKode = [
    1 => 'I',
    2 => 'II',
    3 => 'III',
    4 => 'IV',
    5 => 'V',
    6 => 'VI',
    7 => 'VII',
    8 => 'VIII',
    9 => 'IX',
    10 => 'X',
    11 => 'XI',
    12 => 'XII'
    ];

    @endphp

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
    12 => 'Desember'
    ];

    @endphp

    <meta charset="UTF-8">

    <title>
        {{ $invoice->pelanggan->nama }} {{ $bulanNama[(int)$invoice->bulan_tagihan] }} {{ $invoice->tahun_tagihan }}
    </title>


    {{-- ============================================================= --}}
    {{-- LOCAL CSS --}}
    {{-- ============================================================= --}}

    <link rel="stylesheet"
        href="{{ asset('assets/css/bootstrap.min.css') }}">

    <link rel="stylesheet"
        href="{{ asset('assets/css/bootstrap-icons.min.css') }}">



    <link rel="stylesheet"
        href="{{ asset('assets/css/dataTables.bootstrap5.min.css') }}">

    <style>
        body {
            background: #f5f5f5;
        }

        .invoice-container {
            max-width: 800px;
            margin: 30px auto;
            background: white;
            padding: 40px;
        }

        .invoice-header {
            border-bottom: 2px solid #0d6efd;
            padding-bottom: 20px;
            margin-bottom: 15px;
        }

        .invoice-title {
            font-size: 24px;
            font-weight: bold;
            color: blue;
        }

        .total {
            font-size: 24px;
            font-weight: bold;
        }

        @media print {

            /* 1. Atur ukuran kertas ke A4 dan hilangkan margin default browser */
            @page {
                size: A4;
                margin: 10mm;
                /* Atur jarak aman pinggiran kertas (bisa 10mm - 20mm) */
            }

            /* 2. Pastikan body menggunakan warna putih dan ukurannya penuh */
            body {
                background: white;
                /* color: black; */
                width: 100%;
                margin: 0;
                padding: 0;
            }

            /* 3. Maksimalkan kontainer invoice agar pas dengan area cetak */
            .invoice-container {
                width: 100%;
                max-width: 100%;
                margin: 0;
                padding: 0;
                box-shadow: none;
                /* Hilangkan bayangan jika ada */
            }

            /* 4. Sembunyikan elemen yang tidak perlu dicetak */
            .no-print {
                display: none !important;
            }
        }
    </style>

</head>

<body>

    <div class="invoice-container">


        {{-- HEADER --}}

        <div class="invoice-header d-flex justify-content-between">

            <div>

                <h3 class="invoice-title">
                    DIGITAL SOLUTION NETWORK
                </h3>

                <div>
                    PT. Telemedia Cakra Nusantara
                </div>

                <small class="text-muted">
                    Pusat: Jl. Wonosari - Nglipar Km. 4,5, Karangtengah, Wonosari
                </small> <br>

                <small class="text-muted">
                    Tanjungsari : Ngasem, Kemiri, Tanjungsari, Gunungkidul
                </small> <br>

                <small class="text-muted">
                    Whatsapp +62813 326 08131, +62823 1980 4535
                </small>

            </div>


            <div class="text-end">

                <h4>
                    <img src="{{ asset('assets/img/logo.jpeg') }}" alt="logo" class="img-fluid" width="200" height="auto">
                </h4>

                <!-- <div>
                    #{{ $invoice->id_invoice }}
                </div> -->

                <!-- <small>
                    {{ \Carbon\Carbon::parse($invoice->tanggal_invoice)->format('d/m/Y') }}
                </small> -->

            </div>

        </div>


        {{-- PELANGGAN --}}

        <div class="row mb-1">

            <div class="col-8">
                <h6>
                    <b> Kepada Yth. </b>
                </h6>
                <table>
                    <tr>
                        <td width=60>
                            Nama
                        </td>
                        <td width=15>
                            :
                        </td>
                        <td>
                            <b> {{ $invoice->pelanggan->nama }} </b>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            ID-Pel
                        </td>
                        <td>
                            :
                        </td>
                        <td>
                            {{ $invoice->pelanggan->no_pelanggan }}
                        </td>
                    </tr>
                    <tr>
                        <td>
                            Alamat
                        </td>
                        <td>
                            :
                        </td>
                        <td>
                            {{ $invoice->pelanggan->alamat }}
                        </td>
                    </tr>
                    <tr>
                        <td>
                            No. HP
                        </td>
                        <td>
                            :
                        </td>
                        <td>
                            {{ $invoice->pelanggan->no_hp ?: '-' }}
                        </td>
                    </tr>
                </table>

            </div>


            <div class="col-4">
                <h6><b>
                        INV/{{ $invoice->id_invoice }}/{{ $bulanKode[(int)$invoice->bulan_tagihan] }}/{{ $invoice->tahun_tagihan }} </b>
                </h6>
                <table>

                    <tr>
                        <td width=100>
                            Bulan
                        </td>
                        <td width=10>:</td>

                        <td>
                            {{ $bulanNama[(int)$invoice->bulan_tagihan] }}

                            <!-- {{ $invoice->tahun_tagihan }} -->
                        </td>
                    <tr>
                        <td>
                            Jatuh Tempo
                        </td>
                        <td>:</td>

                        <td>
                            <strong>

                                {{ \Carbon\Carbon::parse($invoice->jatuh_tempo)->format('d/m/Y') }}
                            </strong>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            {{-- STATUS --}}
                            <strong>
                                Status:
                            </strong>
                        </td>
                        <td>:</td>
                        <td>
                            @if($invoice->status === 'lunas')

                            <span style="color:blue; font-weight:bold;">
                                LUNAS
                            </span>

                            @else

                            <span style="color:red; font-weight:bold;">
                                BELUM BAYAR
                            </span>

                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>


        {{-- DETAIL TAGIHAN --}}
        <hr>

        <div class="row mb-4">
            <table width=450 style="font-family: Arial; font-size: 18px;">

                <tr>
                    <td width=15> </td>
                    <td>
                        <b>
                            Paket
                            @if($invoice->pelanggan->paket)
                            {{ $invoice->pelanggan->paket->nama_paket }}
                            @endif

                        </b>
                    </td>
                    <td class="text-end">

                        Jumlah Tagihan : <b>
                            Rp
                            {{ number_format(
                        $invoice->jumlah_tagihan,
                        0,
                        ',',
                        '.',
                    ) }}

                        </b>
                    </td>
                    <td width=15> </td>
                </tr>

            </table>

        </div>
        <hr>


        <!-- ================================================ -->
        <!-- PEMBAYARAN -->
        <!-- ================================================ -->

        <div class="row">
            <div class="col-7">
                <b> PEMBAYARAN: </b> <br>
                BRI <b>015301020750539</b> an. DESIANTO <br>
                DANA <b> 081332608131 </b> an. DESIANTO <br>

            </div>
            <div class="col-5">
                <h4>
                    <img src="{{ asset('assets/img/ttd.png') }}" alt="logo" class="img-fluid" width="180" height="auto">
                </h4>
            </div>
        </div>


        <div class=" row mb-4">
            <div class="col-12">
                <b> Keterangan: </b> <br>
                * Mohon konfirmasi jika sudah melakukan pembayaran. <br>
                * Keterlambatan pembayaran akan menyebabkan koneksi internet dinonaktifkan sementara. <br>
                * Penonaktifan layanan internet setiap tanggal 28 untuk setiap bulannya. <br>

            </div>
        </div>

        <div class="mt-5 text-center text-muted">

            <small>
                Terima kasih telah menggunakan layanan internet dari DS.Net by Telemedia Cakra Nusantara.
            </small>

        </div>


        {{-- BUTTON --}}

        <div class="text-center mt-4 no-print">

            <button
                onclick="window.print()"
                class="btn btn-primary">

                🖨 Cetak Invoice

            </button>

            <button
                onclick="window.close()"
                class="btn btn-secondary">

                Tutup

            </button>

        </div>


    </div>

</body>

</html>