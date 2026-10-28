@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="container-fluid">

    {{-- ========================================================= --}}
    {{-- HEADER --}}
    {{-- ========================================================= --}}

    <div class="card dashboard-card mb-4">

        <div class="card-body">

            <h3 class="mb-2">
                Selamat Datang,
                <b>{{ auth()->user()->nama_admin ?? auth()->user()->name ?? 'Admin' }}</b>
            </h3>



        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- PELANGGAN --}}
    {{-- ========================================================= --}}

    <div class="card bg-primary text-white mb-3">

        <h5 class="m-2">
            <i class="bi bi-people-fill me-2"></i>
            Pelanggan
        </h5>

    </div>


    <div class="row">


        {{-- TOTAL PELANGGAN --}}

        <div class="col-xl-3 col-md-6 mb-4">

            <div class="card dashboard-card">

                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>

                            <div class="stat-title">
                                Total Customers
                            </div>

                            <div class="stat-value">
                                {{ number_format($totalPelangganSemua) }}
                            </div>

                        </div>

                        <div class="icon-box bg-success">

                            <i class="bi bi-people-fill"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- AKTIF --}}

        <div class="col-xl-3 col-md-6 mb-4">

            <div class="card dashboard-card">

                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>

                            <div class="stat-title">
                                Active Customers
                            </div>

                            <div class="stat-value">
                                {{ number_format($totalPelanggan) }}
                            </div>

                        </div>

                        <div class="icon-box bg-success">

                            <i class="bi bi-person-check-fill"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- NONAKTIF --}}

        <div class="col-xl-3 col-md-6 mb-4">

            <div class="card dashboard-card">

                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>

                            <div class="stat-title">
                                Inactive Customers
                            </div>

                            <div class="stat-value">
                                {{ number_format($totalPelangganNonaktif) }}
                            </div>

                        </div>

                        <div class="icon-box bg-danger">

                            <i class="bi bi-person-x-fill"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- PELANGGAN BARU --}}

        <div class="col-xl-3 col-md-6 mb-4">

            <div class="card dashboard-card">

                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>

                            <div class="stat-title">
                                New Customers
                            </div>

                            <div class="stat-value">
                                {{ number_format($pelangganBaru) }}
                            </div>

                        </div>

                        <div class="icon-box bg-primary">

                            <i class="bi bi-person-plus-fill"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- BILLING --}}
    {{-- ========================================================= --}}

    <div class="card bg-primary text-white mb-3">

        <h5 class="m-2">
            <i class="bi bi-receipt me-2"></i>
            Billing
        </h5>

    </div>


    <div class="row">


        {{-- ESTIMASI --}}

        <div class="col-xl-3 col-md-6 mb-4">

            <div class="card dashboard-card">

                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>

                            <div class="stat-title">
                                Est. Revenue This Month
                            </div>

                            <div class="stat-value">

                                Rp {{ number_format(
                                    $estimasiBulan,
                                    0,
                                    ',',
                                    '.'
                                ) }}

                            </div>

                        </div>

                        <div class="icon-box bg-primary">

                            <i class="bi bi-wallet2"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- REVENUE --}}

        <div class="col-xl-3 col-md-6 mb-4">

            <div class="card dashboard-card">

                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>

                            <div class="stat-title">
                                Revenue This Month
                            </div>

                            <div class="stat-value">

                                Rp {{ number_format(
                                    $pemasukanBulan,
                                    0,
                                    ',',
                                    '.'
                                ) }}

                            </div>

                        </div>

                        <div class="icon-box bg-success">

                            <i class="bi bi-cash-coin"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- TUNGGAKAN --}}

        <div class="col-xl-3 col-md-6 mb-4">

            <div class="card dashboard-card">

                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>

                            <div class="stat-title">
                                Unpaid This Month
                            </div>

                            <div class="stat-value">

                                Rp {{ number_format(
                                    $totalTunggakan,
                                    0,
                                    ',',
                                    '.'
                                ) }}

                            </div>

                        </div>

                        <div class="icon-box bg-warning">

                            <i class="bi bi-exclamation-circle-fill"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- PERSENTASE --}}

        <div class="col-xl-3 col-md-6 mb-4">

            <div class="card dashboard-card">

                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div class="w-100">

                            <div class="stat-title">
                                Paid Invoice This Month
                            </div>

                            <div
                                class="progress"
                                style="height:15px;">

                                <div
                                    class="progress-bar bg-success"
                                    role="progressbar"
                                    style="width: {{ $persentaseLunas }}%">
                                    {{ $persentaseLunas }}%
                                </div>

                            </div>

                            <small class="text-muted">

                                {{ $sudahBayar }}
                                dari
                                {{ $totalInvoiceBulan }}
                                invoice lunas

                            </small>

                        </div>

                        <div class="icon-box bg-primary ms-3">

                            <i class="bi bi-percent"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- BISNIS --}}
    {{-- ========================================================= --}}

    <div class="card bg-primary text-white mb-3">

        <h5 class="m-2">

            <i class="bi bi-graph-up-arrow me-2"></i>

            Bisnis

        </h5>

    </div>


    <div class="row">


        {{-- ARPU --}}

        <div class="col-xl-3 col-md-6 mb-4">

            <div class="card dashboard-card">

                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>

                            <div class="stat-title">
                                ARPU Bulan Ini
                            </div>

                            <div class="stat-value">

                                Rp {{ number_format(
                                    $arpu,
                                    0,
                                    ',',
                                    '.'
                                ) }}

                            </div>

                        </div>

                        <div class="icon-box bg-primary">

                            <i class="bi bi-bar-chart-fill"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- PENGELUARAN --}}

        <div class="col-xl-3 col-md-6 mb-4">

            <div class="card dashboard-card">

                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>

                            <div class="stat-title">
                                Pengeluaran Bulan Ini
                            </div>

                            <div class="stat-value">

                                Rp {{ number_format(
                                    $pengeluaranBulan,
                                    0,
                                    ',',
                                    '.'
                                ) }}

                            </div>

                        </div>

                        <div class="icon-box bg-danger">

                            <i class="bi bi-wallet-fill"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- LABA --}}

        <div class="col-xl-3 col-md-6 mb-4">

            <div class="card dashboard-card">

                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>

                            <div class="stat-title">
                                Net Profit This Month
                            </div>

                            <div class="stat-value">

                                Rp {{ number_format(
                                    $labaBersih,
                                    0,
                                    ',',
                                    '.'
                                ) }}

                            </div>

                        </div>

                        <div class="icon-box bg-success">

                            <i class="bi bi-graph-up-arrow"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- MARGIN --}}

        <div class="col-xl-3 col-md-6 mb-4">

            <div class="card dashboard-card">

                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>

                            <div class="stat-title">
                                Margin Profit This Month
                            </div>

                            <div class="stat-value">

                                {{ number_format(
                                    $marginLaba,
                                    2
                                ) }}%

                            </div>

                        </div>

                        <div class="icon-box bg-success">

                            <i class="bi bi-percent"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- GRAFIK --}}
    {{-- ========================================================= --}}

    <div class="row">


        {{-- PERTUMBUHAN PELANGGAN --}}

        <div class="col-md-6 mb-4">

            <div class="card dashboard-card">

                <div class="card-header bg-success text-white">

                    <h5 class="mb-0">

                        <i class="bi bi-people-fill me-2"></i>

                        Grafik Pertumbuhan Pelanggan
                        Tahun {{ $tahun }}

                    </h5>

                </div>

                <div class="card-body">

                    <canvas id="chartPelanggan"></canvas>

                </div>

            </div>

        </div>


        {{-- ARPU --}}

        <div class="col-md-6 mb-4">

            <div class="card dashboard-card">

                <div class="card-header bg-success text-white">

                    <h5 class="mb-0">

                        <i class="bi bi-bar-chart-fill me-2"></i>

                        Grafik ARPU
                        Tahun {{ $tahun }}

                    </h5>

                </div>

                <div class="card-body">

                    <canvas id="chartARPU"></canvas>

                </div>

            </div>

        </div>

    </div>

</div>


{{-- ============================================================= --}}
{{-- CHART.JS --}}
{{-- ============================================================= --}}

@push('styles')

<style>
    #chartPelanggan,
    #chartARPU {
        width: 100% !important;
        height: 320px !important;
    }
</style>

@endpush


@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    document.addEventListener(
        "DOMContentLoaded",
        function() {

            /*
            |--------------------------------------------------------------------------
            | LABEL BULAN
            |--------------------------------------------------------------------------
            */

            const labels = [
                'Jan',
                'Feb',
                'Mar',
                'Apr',
                'Mei',
                'Jun',
                'Jul',
                'Agu',
                'Sep',
                'Okt',
                'Nov',
                'Des'
            ];


            /*
            |--------------------------------------------------------------------------
            | GRAFIK PERTUMBUHAN PELANGGAN
            |--------------------------------------------------------------------------
            */

            const customerCanvas =
                document.getElementById(
                    'chartPelanggan'
                );


            if (customerCanvas) {

                new Chart(
                    customerCanvas, {

                        type: 'bar',

                        data: {

                            labels: labels,

                            datasets: [

                                {
                                    label: 'Pelanggan Baru',

                                    data: @json(array_values($dataBaru)),

                                    borderWidth: 1,

                                    borderRadius: 5
                                },

                                {
                                    label: 'Total Pelanggan',

                                    data: @json($dataTotal),

                                    borderWidth: 1,

                                    borderRadius: 5
                                }

                            ]

                        },

                        options: {

                            responsive: true,

                            maintainAspectRatio: true,

                            plugins: {

                                legend: {

                                    position: 'top'

                                },

                                tooltip: {

                                    callbacks: {

                                        label: function(context) {

                                            return context.dataset.label +
                                                ': ' +
                                                new Intl.NumberFormat(
                                                    'id-ID'
                                                ).format(
                                                    context.raw
                                                );

                                        }

                                    }

                                }

                            },

                            scales: {

                                y: {

                                    beginAtZero: true,

                                    ticks: {

                                        precision: 0

                                    }

                                }

                            }

                        }

                    }
                );

            }


            /*
            |--------------------------------------------------------------------------
            | GRAFIK ARPU
            |--------------------------------------------------------------------------
            */

            const arpuCanvas =
                document.getElementById(
                    'chartARPU'
                );


            if (arpuCanvas) {

                new Chart(
                    arpuCanvas, {

                        type: 'bar',

                        data: {

                            labels: labels,

                            datasets: [

                                {

                                    label: 'ARPU',

                                    data: @json($dataArpu),

                                    borderWidth: 1,

                                    borderRadius: 5

                                }

                            ]

                        },

                        options: {

                            responsive: true,

                            plugins: {

                                legend: {

                                    display: true

                                },

                                tooltip: {

                                    callbacks: {

                                        label: function(context) {

                                            return 'Rp ' +
                                                new Intl.NumberFormat(
                                                    'id-ID'
                                                ).format(
                                                    context.raw
                                                );

                                        }

                                    }

                                }

                            },

                            scales: {

                                y: {

                                    beginAtZero: true,

                                    ticks: {

                                        callback: function(value) {

                                            return 'Rp ' +
                                                new Intl.NumberFormat(
                                                    'id-ID', {
                                                        notation: 'compact'
                                                    }
                                                ).format(
                                                    value
                                                );

                                        }

                                    }

                                }

                            }

                        }

                    }
                );

            }

        }
    );
</script>





@endpush


@endsection