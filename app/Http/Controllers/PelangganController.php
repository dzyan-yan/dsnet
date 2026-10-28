<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\PaketLayanan;
use Illuminate\Http\Request;
use App\Models\Invoice;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;


class PelangganController extends Controller
{
    /**
     * Menampilkan daftar pelanggan.
     */
    public function index()
    {
        $pelanggans = Pelanggan::with('paket')
            ->orderBy('id', 'desc')
            ->get();

        return view('pelanggan.index', compact('pelanggans'));
    }


    /**
     * Form tambah pelanggan.
     */
    public function create()
    {
        $pakets = PaketLayanan::orderBy('nama_paket')
            ->get();

        return view(
            'pelanggan.create',
            compact('pakets')
        );
    }


    /**
     * Menyimpan pelanggan baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([

            'nama' => [
                'required',
                'string',
                'max:255',
            ],

            'alamat' => [
                'nullable',
                'string',
            ],

            'no_hp' => [
                'nullable',
                'string',
                'max:20',
            ],

            'tanggal_pemasangan' => [
                'required',
                'date',
            ],

            'id_paket' => [
                'required',
                'exists:paket_layanan,id_paket',
            ],

        ]);


        DB::transaction(function () use ($validated) {

            /*
        |--------------------------------------------------------------------------
        | GENERATE NOMOR PELANGGAN
        |--------------------------------------------------------------------------
        */

            do {

                $noPelanggan =
                    date('ymd') .
                    rand(1000, 9999);
            } while (
                Pelanggan::where(
                    'no_pelanggan',
                    $noPelanggan
                )->exists()
            );


            /*
        |--------------------------------------------------------------------------
        | SIMPAN PELANGGAN
        |--------------------------------------------------------------------------
        */

            $pelanggan = Pelanggan::create([

                'no_pelanggan' =>
                $noPelanggan,

                'nama' =>
                $validated['nama'],

                'alamat' =>
                $validated['alamat'] ?? null,

                'no_hp' =>
                $validated['no_hp'] ?? null,

                'tanggal_pemasangan' =>
                $validated['tanggal_pemasangan'],

                'status' =>
                'aktif',

                'id_paket' =>
                $validated['id_paket'],

            ]);


            /*
        |--------------------------------------------------------------------------
        | AMBIL HARGA PAKET
        |--------------------------------------------------------------------------
        */

            $paket = PaketLayanan::findOrFail(
                $validated['id_paket']
            );


            /*
        |--------------------------------------------------------------------------
        | BUAT INVOICE PERTAMA
        |--------------------------------------------------------------------------
        */

            $tanggalInvoice =
                now()->format('Y-m-d');

            $jatuhTempo =
                now()->format('Y-m-25');

            Invoice::create([

                'id_pelanggan' =>
                $pelanggan->id,

                'tanggal_invoice' =>
                $tanggalInvoice,

                'jatuh_tempo' =>
                $jatuhTempo,

                'bulan_tagihan' =>
                now()->month,

                'tahun_tagihan' =>
                now()->year,

                'jumlah_tagihan' =>
                $paket->harga,

                'status' =>
                'belum bayar',

            ]);
        });


        /*
    |--------------------------------------------------------------------------
    | KEMBALI KE DATA PELANGGAN
    |--------------------------------------------------------------------------
    */

        return redirect()
            ->route('pelanggan.index')
            ->with(
                'success',
                'Pelanggan berhasil ditambahkan.'
            );
    }

    /**
     * Menampilkan detail pelanggan.
     */
    public function show(Pelanggan $pelanggan)
    {
        /*
    |--------------------------------------------------------------------------
    | LOAD DATA PELANGGAN + PAKET
    |--------------------------------------------------------------------------
    */

        $pelanggan->load('paket');


        /*
    |--------------------------------------------------------------------------
    | AMBIL INVOICE
    |--------------------------------------------------------------------------
    */

        $invoices = Invoice::where(
            'id_pelanggan',
            $pelanggan->id
        )
            ->orderByDesc('tahun_tagihan')
            ->orderByDesc('bulan_tagihan')
            ->get();


        /*
    |--------------------------------------------------------------------------
    | STATISTIK INVOICE
    |--------------------------------------------------------------------------
    */

        $totalInvoice = $invoices->count();

        $totalLunas = $invoices
            ->where('status', 'lunas')
            ->count();

        $totalBelum = $invoices
            ->where('status', 'belum bayar')
            ->count();


        /*
    |--------------------------------------------------------------------------
    | VIEW
    |--------------------------------------------------------------------------
    */

        return view(
            'pelanggan.show',
            compact(
                'pelanggan',
                'invoices',
                'totalInvoice',
                'totalLunas',
                'totalBelum'
            )
        );
    }

    /**
     * Form edit pelanggan.
     */
    public function edit(Pelanggan $pelanggan)
    {
        $pakets = PaketLayanan::orderBy('nama_paket')
            ->get();

        return view(
            'pelanggan.edit',
            compact(
                'pelanggan',
                'pakets'
            )
        );
    }


    /**
     * Update pelanggan.
     */
    public function update(
        Request $request,
        Pelanggan $pelanggan
    ) {
        $validated = $request->validate([

            'nama' => [
                'required',
                'string',
                'max:255',
            ],

            'no_hp' => [
                'nullable',
                'string',
                'max:20',
            ],

            'alamat' => [
                'nullable',
                'string',
            ],

            'tanggal_pemasangan' => [
                'required',
                'date',
            ],

            'id_paket' => [
                'required',
                'exists:paket_layanan,id_paket',
            ],

            'status' => [
                'required',
                'in:aktif,nonaktif',
            ],

        ]);


        $pelanggan->update([

            'nama' =>
            $validated['nama'],

            'no_hp' =>
            $validated['no_hp'] ?? null,

            'alamat' =>
            $validated['alamat'] ?? null,

            'tanggal_pemasangan' =>
            $validated['tanggal_pemasangan'],

            'id_paket' =>
            $validated['id_paket'],

            'status' =>
            $validated['status'],

        ]);


        return redirect()
            ->route('pelanggan.show', $pelanggan->id)
            ->with(
                'success',
                'Pelanggan berhasil dirubah.'
            );
    }

    /**
     * Hapus pelanggan.
     */
    public function destroy(Pelanggan $pelanggan)
    {
        $pelanggan->delete();

        return redirect()
            ->route('pelanggan.index')
            ->with(
                'success',
                'Data pelanggan berhasil dihapus.'
            );
    }



    /**
     * Generate invoice pelanggan.
     */
    public function generateInvoice(Request $request, $id)
    {
        /*
    |--------------------------------------------------------------------------
    | VALIDASI
    |--------------------------------------------------------------------------
    */

        $validated = $request->validate([
            'bulan' => [
                'required',
                'integer',
                'between:1,12',
            ],

            'tahun' => [
                'required',
                'integer',
                'between:2000,2100',
            ],
        ]);


        /*
    |--------------------------------------------------------------------------
    | AMBIL PELANGGAN + PAKET
    |--------------------------------------------------------------------------
    */

        $pelanggan = Pelanggan::with('paket')
            ->findOrFail($id);


        /*
    |--------------------------------------------------------------------------
    | CEK STATUS
    |--------------------------------------------------------------------------
    */

        if ($pelanggan->status !== 'aktif') {

            return redirect()
                ->route('pelanggan.index')
                ->with(
                    'error',
                    'Pelanggan nonaktif tidak dapat dibuatkan invoice.'
                );
        }


        /*
    |--------------------------------------------------------------------------
    | CEK PAKET
    |--------------------------------------------------------------------------
    */

        if (!$pelanggan->paket) {

            return redirect()
                ->route('pelanggan.index')
                ->with(
                    'error',
                    'Pelanggan belum memiliki paket layanan.'
                );
        }


        /*
    |--------------------------------------------------------------------------
    | DATA PERIODE
    |--------------------------------------------------------------------------
    */

        $bulan = (int) $validated['bulan'];
        $tahun = (int) $validated['tahun'];


        /*
    |--------------------------------------------------------------------------
    | CEK INVOICE DUPLIKAT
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

            return redirect()
                ->route('pelanggan.index')
                ->with(
                    'error',
                    'Invoice pelanggan untuk periode ' .
                        sprintf('%02d/%04d', $bulan, $tahun) .
                        ' sudah ada.'
                );
        }


        /*
    |--------------------------------------------------------------------------
    | HARGA PAKET
    |--------------------------------------------------------------------------
    */

        $harga = $pelanggan->paket->harga;


        /*
    |--------------------------------------------------------------------------
    | TANGGAL INVOICE
    |--------------------------------------------------------------------------
    */

        $tanggalInvoice = now()->format('Y-m-d');


        /*
    |--------------------------------------------------------------------------
    | JATUH TEMPO
    |--------------------------------------------------------------------------
    */

        $jatuhTempo = sprintf(
            '%04d-%02d-25',
            $tahun,
            $bulan
        );


        /*
    |--------------------------------------------------------------------------
    | SIMPAN INVOICE
    |--------------------------------------------------------------------------
    |
    | id_berlangganan sengaja tidak diisi karena data berlangganan
    | lama belum memiliki hubungan yang valid dengan pelanggan.id.
    |
    */

        Invoice::create([

            'id_pelanggan' =>
            $pelanggan->id,

            'id_berlangganan' =>
            null,

            'tanggal_invoice' =>
            $tanggalInvoice,

            'jatuh_tempo' =>
            $jatuhTempo,

            'bulan_tagihan' =>
            $bulan,

            'tahun_tagihan' =>
            $tahun,

            'jumlah_tagihan' =>
            $harga,

            'status' =>
            'belum bayar',

            'tanggal_bayar' =>
            null,

            'metode_bayar' =>
            null,

        ]);


        /*
    |--------------------------------------------------------------------------
    | REDIRECT
    |--------------------------------------------------------------------------
    */

        return redirect()
            ->route('pelanggan.index')
            ->with(
                'success',
                'Invoice ' .
                    $pelanggan->nama .
                    ' periode ' .
                    sprintf('%02d/%04d', $bulan, $tahun) .
                    ' berhasil dibuat.'
            );
    }


    public function resetPassword($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);

        // Password default = nomor pelanggan
        $pelanggan->password = Hash::make($pelanggan->no_pelanggan);

        // Menandakan password kembali ke default
        $pelanggan->password_changed = 0;

        $pelanggan->save();

        return redirect()
            ->route('pelanggan.index')
            ->with(
                'success',
                'Password pelanggan ' . $pelanggan->no_pelanggan . ' berhasil direset. Password default adalah nomor pelanggan.'
            );
    }
}
