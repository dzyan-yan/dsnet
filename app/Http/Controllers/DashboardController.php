<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Invoice;
use App\Models\Pengeluaran;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $now = Carbon::now();

        $bulan = $now->month;
        $tahun = $now->year;

        /*
        |--------------------------------------------------------------------------
        | PELANGGAN
        |--------------------------------------------------------------------------
        */

        // Total pelanggan aktif
        $totalPelanggan = Pelanggan::where('status', 'aktif')->count();

        // Total pelanggan nonaktif
        $totalPelangganNonaktif = Pelanggan::where('status', 'nonaktif')->count();

        // Total seluruh pelanggan
        $totalPelangganSemua = Pelanggan::count();

        // Pelanggan baru bulan ini
        $pelangganBaru = Pelanggan::whereMonth(
            'tanggal_pemasangan',
            $bulan
        )
            ->whereYear(
                'tanggal_pemasangan',
                $tahun
            )
            ->count();


        /*
        |--------------------------------------------------------------------------
        | BILLING
        |--------------------------------------------------------------------------
        */

        // Invoice belum bayar
        $belumBayar = Invoice::where(
            'status',
            'belum bayar'
        )->count();


        // Invoice lunas bulan ini
        $sudahBayar = Invoice::where('status', 'lunas')
            ->where('bulan_tagihan', $bulan)
            ->where('tahun_tagihan', $tahun)
            ->count();


        // Total invoice bulan ini
        $totalInvoiceBulan = Invoice::where(
            'bulan_tagihan',
            $bulan
        )
            ->where(
                'tahun_tagihan',
                $tahun
            )
            ->count();


        // Persentase invoice lunas
        $persentaseLunas = 0;

        if ($totalInvoiceBulan > 0) {

            $persentaseLunas = round(
                ($sudahBayar / $totalInvoiceBulan) * 100
            );
        }


        /*
        |--------------------------------------------------------------------------
        | PEMASUKAN
        |--------------------------------------------------------------------------
        */

        // Total pemasukan keseluruhan
        $pemasukan = Invoice::where(
            'status',
            'lunas'
        )->sum('jumlah_tagihan');


        // Pemasukan bulan ini
        $pemasukanBulan = Invoice::where('status', 'lunas')
            ->where('bulan_tagihan', $bulan)
            ->where('tahun_tagihan', $tahun)
            ->sum('jumlah_tagihan');


        // Estimasi pemasukan bulan ini
        $estimasiBulan = Invoice::where(
            'bulan_tagihan',
            $bulan
        )
            ->where(
                'tahun_tagihan',
                $tahun
            )
            ->sum('jumlah_tagihan');


        // Total tunggakan bulan ini
        $totalTunggakan = Invoice::where(
            'status',
            'belum bayar'
        )
            ->where(
                'bulan_tagihan',
                $bulan
            )
            ->where(
                'tahun_tagihan',
                $tahun
            )
            ->sum('jumlah_tagihan');


        /*
        |--------------------------------------------------------------------------
        | PENGELUARAN
        |--------------------------------------------------------------------------
        */

        // Pengeluaran bulan ini
        $pengeluaranBulan = Pengeluaran::whereMonth(
            'tanggal',
            $bulan
        )
            ->whereYear(
                'tanggal',
                $tahun
            )
            ->sum('nominal');


        // Total pengeluaran
        $totalPengeluaran = Pengeluaran::sum('nominal');


        /*
        |--------------------------------------------------------------------------
        | LABA
        |--------------------------------------------------------------------------
        */

        $labaBersih = $pemasukanBulan - $pengeluaranBulan;

        $labaBersihTotal = $pemasukan - $totalPengeluaran;


        /*
        |--------------------------------------------------------------------------
        | ARPU
        |--------------------------------------------------------------------------
        */

        $arpu = 0;

        if ($totalPelanggan > 0) {

            $arpu = $pemasukanBulan / $totalPelanggan;
        }


        /*
        |--------------------------------------------------------------------------
        | MARGIN LABA
        |--------------------------------------------------------------------------
        */

        $marginLaba = 0;

        if ($pemasukanBulan > 0) {

            $marginLaba =
                ($labaBersih / $pemasukanBulan) * 100;
        }


        /*
        |--------------------------------------------------------------------------
        | PERTUMBUHAN PELANGGAN
        |--------------------------------------------------------------------------
        */

        // Pelanggan yang sudah ada sebelum tahun berjalan
        $pelangganAwal = Pelanggan::where(
            'tanggal_pemasangan',
            '<',
            $tahun . '-01-01'
        )->count();


        // Pelanggan baru setiap bulan
        $dataBaru = array_fill(1, 12, 0);


        $pelangganPerBulan = Pelanggan::select(
            DB::raw('MONTH(tanggal_pemasangan) as bulan'),
            DB::raw('COUNT(*) as jumlah')
        )
            ->whereYear(
                'tanggal_pemasangan',
                $tahun
            )
            ->groupBy(
                DB::raw('MONTH(tanggal_pemasangan)')
            )
            ->get();


        foreach ($pelangganPerBulan as $row) {

            $dataBaru[(int) $row->bulan] =
                (int) $row->jumlah;
        }


        // Total pelanggan kumulatif
        $dataTotal = [];

        $total = $pelangganAwal;

        for ($i = 1; $i <= 12; $i++) {

            $total += $dataBaru[$i];

            $dataTotal[] = $total;
        }


        /*
        |--------------------------------------------------------------------------
        | ARPU PER BULAN
        |--------------------------------------------------------------------------
        */

        $dataArpu = [];

        for ($i = 1; $i <= 12; $i++) {

            $pemasukanBulanan = Invoice::where(
                'status',
                'lunas'
            )
                ->where(
                    'bulan_tagihan',
                    $i
                )
                ->where(
                    'tahun_tagihan',
                    $tahun
                )
                ->sum('jumlah_tagihan');


            $pelangganAktif = Pelanggan::where(
                'status',
                'aktif'
            )->count();


            $dataArpu[] = $pelangganAktif > 0
                ? round(
                    $pemasukanBulanan / $pelangganAktif,
                    0
                )
                : 0;
        }


        /*
        |--------------------------------------------------------------------------
        | RETURN VIEW
        |--------------------------------------------------------------------------
        */

        return view('dashboard', compact(

            'totalPelanggan',
            'totalPelangganNonaktif',
            'totalPelangganSemua',
            'pelangganBaru',

            'belumBayar',
            'sudahBayar',
            'totalInvoiceBulan',
            'persentaseLunas',

            'pemasukan',
            'pemasukanBulan',
            'estimasiBulan',
            'totalTunggakan',

            'pengeluaranBulan',
            'totalPengeluaran',

            'labaBersih',
            'labaBersihTotal',

            'arpu',
            'marginLaba',

            'tahun',
            'dataBaru',
            'dataTotal',
            'dataArpu'
        ));
    }
}
