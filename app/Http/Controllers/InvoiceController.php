<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Pelanggan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class InvoiceController extends Controller
{

    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $bulan = (int) $request->get(
            'bulan',
            now()->month
        );

        $tahun = (int) $request->get(
            'tahun',
            now()->year
        );

        $invoices = Invoice::with([
            'pelanggan',
            'pelanggan.paket',
        ])
            ->where('bulan_tagihan', $bulan)
            ->where('tahun_tagihan', $tahun)
            ->orderByDesc('id_invoice')
            ->get();

        return view('invoice.index', [
            'invoices' => $invoices,
            'bulan'    => $bulan,
            'tahun'    => $tahun,
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | CREATE
    |--------------------------------------------------------------------------
    */

    public function create(Pelanggan $pelanggan)
    {
        // Pastikan pelanggan aktif
        if ($pelanggan->status !== 'aktif') {
            return redirect()
                ->route('pelanggan.index')
                ->with(
                    'error',
                    'Pelanggan tidak aktif dan tidak dapat dibuatkan invoice.'
                );
        }

        // Load paket
        $pelanggan->load('paket');

        // Pastikan mempunyai paket
        if (!$pelanggan->paket) {
            return redirect()
                ->route('pelanggan.index')
                ->with(
                    'error',
                    'Pelanggan belum memiliki paket layanan.'
                );
        }

        return view(
            'invoice.create',
            compact('pelanggan')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | STORE
    |--------------------------------------------------------------------------
    */

    public function store(
        Request $request,
        Pelanggan $pelanggan
    ) {
        $validated = $request->validate([
            'bulan' => [
                'required',
                'integer',
                'between:1,12',
            ],

            'tahun' => [
                'required',
                'integer',
                'min:2000',
                'max:2100',
            ],
        ]);


        // Pelanggan harus aktif
        if ($pelanggan->status !== 'aktif') {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'Pelanggan tidak aktif.'
                );
        }


        // Load paket
        $pelanggan->load('paket');


        // Paket wajib ada
        if (!$pelanggan->paket) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'Pelanggan belum memiliki paket layanan.'
                );
        }


        $bulan = (int) $validated['bulan'];
        $tahun = (int) $validated['tahun'];


        // Cegah invoice duplikat
        $existing = Invoice::where(
            'id_pelanggan',
            $pelanggan->id
        )
            ->where('bulan_tagihan', $bulan)
            ->where('tahun_tagihan', $tahun)
            ->exists();


        if ($existing) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'Invoice untuk pelanggan dan periode tersebut sudah ada.'
                );
        }


        // Jatuh tempo tanggal 25
        $jatuhTempo = Carbon::create(
            $tahun,
            $bulan,
            25
        );


        Invoice::create([
            'id_pelanggan'    => $pelanggan->id,
            'id_berlangganan' => null,

            'tanggal_invoice' => now()->format('Y-m-d'),

            'jatuh_tempo'     => $jatuhTempo->format('Y-m-d'),

            'bulan_tagihan'   => $bulan,
            'tahun_tagihan'   => $tahun,

            'jumlah_tagihan'  => $pelanggan->paket->harga,

            'status'          => 'belum bayar',

            'tanggal_bayar'   => null,
            'metode_bayar'    => null,
        ]);


        return redirect()
            ->route('invoice.index', [
                'bulan' => $bulan,
                'tahun' => $tahun,
            ])
            ->with(
                'success',
                'Invoice berhasil dibuat.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | GENERATE BULAN INI
    |--------------------------------------------------------------------------
    */

    public function generateBulanIni()
    {
        $bulan = now()->month;
        $tahun = now()->year;

        $jumlahDibuat = 0;
        $jumlahSudahAda = 0;
        $jumlahTanpaPaket = 0;


        DB::transaction(function () use (
            $bulan,
            $tahun,
            &$jumlahDibuat,
            &$jumlahSudahAda,
            &$jumlahTanpaPaket
        ) {

            $pelanggans = Pelanggan::with('paket')
                ->where('status', 'aktif')
                ->get();


            foreach ($pelanggans as $pelanggan) {

                /*
                |--------------------------------------------------------------------------
                | Tidak mempunyai paket
                |--------------------------------------------------------------------------
                */

                if (!$pelanggan->paket) {
                    $jumlahTanpaPaket++;
                    continue;
                }


                /*
                |--------------------------------------------------------------------------
                | Cek invoice yang sudah ada
                |--------------------------------------------------------------------------
                */

                $sudahAda = Invoice::where(
                    'id_pelanggan',
                    $pelanggan->id
                )
                    ->where(
                        'bulan_tagihan',
                        $bulan
                    )
                    ->where(
                        'tahun_tagihan',
                        $tahun
                    )
                    ->exists();


                if ($sudahAda) {
                    $jumlahSudahAda++;
                    continue;
                }


                /*
                |--------------------------------------------------------------------------
                | Jatuh tempo tanggal 25
                |--------------------------------------------------------------------------
                */

                $jatuhTempo = Carbon::create(
                    $tahun,
                    $bulan,
                    25
                );


                /*
                |--------------------------------------------------------------------------
                | Buat invoice
                |--------------------------------------------------------------------------
                */

                Invoice::create([
                    'id_pelanggan'    => $pelanggan->id,
                    'id_berlangganan' => null,

                    'tanggal_invoice' => now()->format('Y-m-d'),

                    'jatuh_tempo'     => $jatuhTempo->format('Y-m-d'),

                    'bulan_tagihan'   => $bulan,
                    'tahun_tagihan'   => $tahun,

                    'jumlah_tagihan'  => $pelanggan->paket->harga,

                    'status'          => 'belum bayar',

                    'tanggal_bayar'   => null,
                    'metode_bayar'    => null,
                ]);


                $jumlahDibuat++;
            }
        });


        /*
        |--------------------------------------------------------------------------
        | Pesan hasil
        |--------------------------------------------------------------------------
        */

        $pesan = "Generate invoice selesai. ";

        $pesan .= "Berhasil dibuat: {$jumlahDibuat}.";

        if ($jumlahSudahAda > 0) {
            $pesan .= " Sudah ada: {$jumlahSudahAda}.";
        }

        if ($jumlahTanpaPaket > 0) {
            $pesan .= " Tanpa paket: {$jumlahTanpaPaket}.";
        }


        return redirect()
            ->route('invoice.index', [
                'bulan' => $bulan,
                'tahun' => $tahun,
            ])
            ->with(
                'success',
                $pesan
            );
    }


    /*
    |--------------------------------------------------------------------------
    | BAYAR
    |--------------------------------------------------------------------------
    */

    public function bayar($id)
    {
        $invoice = Invoice::findOrFail($id);


        $invoice->status = 'lunas';

        $invoice->tanggal_bayar = now()->format('Y-m-d');


        if (!$invoice->metode_bayar) {
            $invoice->metode_bayar = 'Tunai';
        }


        $invoice->save();


        return redirect()
            ->route('invoice.index', [
                'bulan' => $invoice->bulan_tagihan,
                'tahun' => $invoice->tahun_tagihan,
            ])
            ->with(
                'success',
                'Invoice berhasil ditandai sebagai lunas.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | BATAL BAYAR
    |--------------------------------------------------------------------------
    */

    public function batal($id)
    {
        $invoice = Invoice::findOrFail($id);


        $invoice->status = 'belum bayar';

        $invoice->tanggal_bayar = null;

        $invoice->metode_bayar = null;


        $invoice->save();


        return redirect()
            ->route('invoice.index', [
                'bulan' => $invoice->bulan_tagihan,
                'tahun' => $invoice->tahun_tagihan,
            ])
            ->with(
                'success',
                'Pembayaran invoice berhasil dibatalkan.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | EDIT
    |--------------------------------------------------------------------------
    */

    public function edit($id)
    {
        $invoice = Invoice::with([
            'pelanggan',
            'pelanggan.paket',
        ])->findOrFail($id);


        return view(
            'invoice.edit',
            compact('invoice')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        $id
    ) {

        $invoice = Invoice::findOrFail($id);


        $validated = $request->validate([
            'status' => [
                'required',
                'in:lunas,belum bayar',
            ],

            'tanggal_bayar' => [
                'nullable',
                'date',
            ],

            'metode_bayar' => [
                'nullable',
                'string',
                'max:50',
            ],
        ]);


        /*
        |--------------------------------------------------------------------------
        | Jika LUNAS
        |--------------------------------------------------------------------------
        */

        if ($validated['status'] === 'lunas') {

            if (
                empty($validated['tanggal_bayar'])
            ) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'tanggal_bayar' =>
                        'Tanggal pembayaran wajib diisi jika invoice lunas.'
                    ]);
            }


            $invoice->status = 'lunas';

            $invoice->tanggal_bayar =
                $validated['tanggal_bayar'];

            $invoice->metode_bayar =
                $validated['metode_bayar']
                ?: 'Tunai';
        }


        /*
        |--------------------------------------------------------------------------
        | Jika BELUM BAYAR
        |--------------------------------------------------------------------------
        */ else {

            $invoice->status = 'belum bayar';

            $invoice->tanggal_bayar = null;

            $invoice->metode_bayar = null;
        }


        $invoice->save();


        return redirect()
            ->route('invoice.index', [
                'bulan' => $invoice->bulan_tagihan,
                'tahun' => $invoice->tahun_tagihan,
            ])
            ->with(
                'success',
                'Data pembayaran invoice berhasil diperbarui.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | CETAK
    |--------------------------------------------------------------------------
    */

    public function cetak($id)
    {
        $invoice = Invoice::with([
            'pelanggan',
            'pelanggan.paket',
        ])->findOrFail($id);


        return view(
            'invoice.cetak',
            compact('invoice')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | DESTROY
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        $invoice = Invoice::findOrFail($id);


        // Invoice lunas tidak boleh dihapus
        if ($invoice->status === 'lunas') {

            return back()
                ->with(
                    'error',
                    'Invoice yang sudah lunas tidak dapat dihapus.'
                );
        }


        $bulan = $invoice->bulan_tagihan;
        $tahun = $invoice->tahun_tagihan;


        $invoice->delete();


        return redirect()
            ->route('invoice.index', [
                'bulan' => $bulan,
                'tahun' => $tahun,
            ])
            ->with(
                'success',
                'Invoice berhasil dihapus.'
            );
    }
}
