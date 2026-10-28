<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function keuangan(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | FILTER
        |--------------------------------------------------------------------------
        */

        $jenis = $request->input('jenis', 'semua');

        $tanggalMulai = $request->filled('tanggal_mulai')
            ? Carbon::parse($request->tanggal_mulai)->startOfDay()
            : null;

        $tanggalSelesai = $request->filled('tanggal_selesai')
            ? Carbon::parse($request->tanggal_selesai)->endOfDay()
            : null;

        $kategori = $request->input('kategori', 'semua');

        $metode = $request->input('metode', 'semua');


        /*
        |--------------------------------------------------------------------------
        | PEMASUKAN
        |--------------------------------------------------------------------------
        */

        $queryPemasukan = DB::table('invoice')
            ->leftJoin(
                'pelanggan',
                'pelanggan.id',
                '=',
                'invoice.id_pelanggan'
            )
            ->select(
                'invoice.id_invoice',
                'invoice.tanggal_bayar as tanggal',
                'invoice.created_at',
                'invoice.jumlah_tagihan as jumlah',
                'invoice.metode_bayar',
                'invoice.bulan_tagihan',
                'invoice.tahun_tagihan',
                'pelanggan.no_pelanggan',
                'pelanggan.nama'
            )
            ->where('invoice.status', 'lunas')
            ->whereNotNull('invoice.tanggal_bayar');

        if ($tanggalMulai) {
            $queryPemasukan->where(
                'invoice.tanggal_bayar',
                '>=',
                $tanggalMulai->toDateString()
            );
        }

        if ($tanggalSelesai) {
            $queryPemasukan->where(
                'invoice.tanggal_bayar',
                '<=',
                $tanggalSelesai->toDateString()
            );
        }

        if ($metode !== 'semua') {
            $queryPemasukan->where(
                'invoice.metode_bayar',
                $metode
            );
        }

        $pemasukan = $queryPemasukan
            ->orderByDesc('invoice.tanggal_bayar')
            ->orderByDesc('invoice.id_invoice')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | PENGELUARAN
        |--------------------------------------------------------------------------
        */

        $queryPengeluaran = DB::table('pengeluaran')
            ->select(
                'id_pengeluaran',
                'tanggal',
                'created_at',
                'bulan',
                'tahun',
                'kategori',
                'keterangan',
                'nominal'
            );

        if ($tanggalMulai) {
            $queryPengeluaran->where(
                'tanggal',
                '>=',
                $tanggalMulai->toDateString()
            );
        }

        if ($tanggalSelesai) {
            $queryPengeluaran->where(
                'tanggal',
                '<=',
                $tanggalSelesai->toDateString()
            );
        }

        if ($kategori !== 'semua') {
            $queryPengeluaran->where(
                'kategori',
                $kategori
            );
        }

        $pengeluaran = $queryPengeluaran
            ->orderByDesc('tanggal')
            ->orderByDesc('id_pengeluaran')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | FILTER JENIS TRANSAKSI
        |--------------------------------------------------------------------------
        */

        if ($jenis === 'pemasukan') {
            $pengeluaran = collect();
        }

        if ($jenis === 'pengeluaran') {
            $pemasukan = collect();
        }


        /*
        |--------------------------------------------------------------------------
        | TOTAL
        |--------------------------------------------------------------------------
        */

        $totalPemasukan = $pemasukan->sum('jumlah');

        $totalPengeluaran = $pengeluaran->sum('nominal');

        $saldoBersih = $totalPemasukan - $totalPengeluaran;


        /*
        |--------------------------------------------------------------------------
        | DATA KATEGORI UNTUK FILTER
        |--------------------------------------------------------------------------
        */

        $daftarKategori = DB::table('pengeluaran')
            ->whereNotNull('kategori')
            ->where('kategori', '!=', '')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');


        /*
        |--------------------------------------------------------------------------
        | DATA METODE PEMBAYARAN
        |--------------------------------------------------------------------------
        */

        $daftarMetode = DB::table('invoice')
            ->whereNotNull('metode_bayar')
            ->where('metode_bayar', '!=', '')
            ->distinct()
            ->orderBy('metode_bayar')
            ->pluck('metode_bayar');


        /*
        |--------------------------------------------------------------------------
        | GABUNGKAN TRANSAKSI
        |--------------------------------------------------------------------------
        */

        $transaksi = collect();


        /*
        |--------------------------------------------------------------------------
        | TRANSAKSI PEMASUKAN
        |--------------------------------------------------------------------------
        */

        foreach ($pemasukan as $item) {
            $transaksi->push([
                'tanggal' => $item->tanggal,

                'created_at' => $item->created_at,

                'jenis' => 'Pemasukan',

                'referensi' => 'INV-' . str_pad(
                    $item->id_invoice,
                    6,
                    '0',
                    STR_PAD_LEFT
                ),

                'keterangan' => 'Pembayaran invoice - '
                    . ($item->nama ?? 'Pelanggan'),

                'kategori' => 'Pembayaran Pelanggan',

                'metode' => $item->metode_bayar ?? '-',

                'jumlah' => (float) $item->jumlah,

                'id' => $item->id_invoice,
            ]);
        }


        /*
        |--------------------------------------------------------------------------
        | TRANSAKSI PENGELUARAN
        |--------------------------------------------------------------------------
        */

        foreach ($pengeluaran as $item) {
            $transaksi->push([
                'tanggal' => $item->tanggal,

                'created_at' => $item->created_at,

                'jenis' => 'Pengeluaran',

                'referensi' => 'OUT-' . str_pad(
                    $item->id_pengeluaran,
                    6,
                    '0',
                    STR_PAD_LEFT
                ),

                'keterangan' => $item->keterangan ?? '-',

                'kategori' => $item->kategori ?? '-',

                'metode' => '-',

                'jumlah' => (float) $item->nominal,

                'id' => $item->id_pengeluaran,
            ]);
        }


        /*
        |--------------------------------------------------------------------------
        | HITUNG SALDO BERJALAN SECARA KRONOLOGIS
        |--------------------------------------------------------------------------
        |
        | Perhitungan dimulai dari transaksi yang paling lama dicatat.
        | Setelah saldo dihitung, daftar akan ditampilkan dari yang terbaru.
        |
        */

        $transaksi = $transaksi
            ->sort(function ($a, $b) {
                $waktuA = strtotime($a['created_at'] ?? $a['tanggal']);
                $waktuB = strtotime($b['created_at'] ?? $b['tanggal']);

                if ($waktuA === $waktuB) {
                    return $a['id'] <=> $b['id'];
                }

                return $waktuA <=> $waktuB;
            })
            ->values();

        $saldoBerjalan = 0;

        $transaksi->transform(function ($item) use (&$saldoBerjalan) {
            if ($item['jenis'] === 'Pemasukan') {
                $saldoBerjalan += $item['jumlah'];
            } else {
                $saldoBerjalan -= $item['jumlah'];
            }

            $item['saldo'] = $saldoBerjalan;

            return $item;
        });


        /*
        |--------------------------------------------------------------------------
        | TAMPILKAN TRANSAKSI TERBARU DI ATAS
        |--------------------------------------------------------------------------
        */

        $transaksi = $transaksi
            ->sort(function ($a, $b) {
                $waktuA = strtotime($a['created_at'] ?? $a['tanggal']);
                $waktuB = strtotime($b['created_at'] ?? $b['tanggal']);

                if ($waktuA === $waktuB) {
                    return $b['id'] <=> $a['id'];
                }

                return $waktuB <=> $waktuA;
            })
            ->values();


        /*
        |--------------------------------------------------------------------------
        | STATISTIK
        |--------------------------------------------------------------------------
        */

        $jumlahPemasukan = $pemasukan->count();

        $jumlahPengeluaran = $pengeluaran->count();

        $jumlahTransaksi = $jumlahPemasukan + $jumlahPengeluaran;


        /*
        |--------------------------------------------------------------------------
        | VIEW
        |--------------------------------------------------------------------------
        */

        return view(
            'laporan.keuangan',
            compact(
                'pemasukan',
                'pengeluaran',
                'transaksi',
                'totalPemasukan',
                'totalPengeluaran',
                'saldoBersih',
                'jumlahPemasukan',
                'jumlahPengeluaran',
                'jumlahTransaksi',
                'tanggalMulai',
                'tanggalSelesai',
                'jenis',
                'kategori',
                'metode',
                'daftarKategori',
                'daftarMetode'
            )
        );
    }
}
