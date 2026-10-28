<?php

namespace App\Http\Controllers;

use App\Models\Pengeluaran;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class PengeluaranController extends Controller
{
    /**
     * Menampilkan daftar pengeluaran.
     */
    public function index(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | FILTER PERIODE
        |--------------------------------------------------------------------------
        */

        $bulan = $request->filled('bulan')
            ? (int) $request->bulan
            : (int) date('n');

        $tahun = $request->filled('tahun')
            ? (int) $request->tahun
            : (int) date('Y');


        /*
        |--------------------------------------------------------------------------
        | DATA PENGELUARAN
        |--------------------------------------------------------------------------
        */

        $pengeluarans = Pengeluaran::query()
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->orderBy('tanggal', 'asc')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | TOTAL PER KATEGORI
        |--------------------------------------------------------------------------
        */

        $langganan = $pengeluarans
            ->where('kategori', 'Biaya Langganan')
            ->sum('nominal');

        $pengambilan = $pengeluarans
            ->where('kategori', 'Biaya Pengambilan')
            ->sum('nominal');

        $psb = $pengeluarans
            ->where('kategori', 'Jasa PSB')
            ->sum('nominal');

        $lainnya = $pengeluarans
            ->where('kategori', 'Lainnya')
            ->sum('nominal');


        /*
        |--------------------------------------------------------------------------
        | TOTAL SEMUA PENGELUARAN
        |--------------------------------------------------------------------------
        */

        $totalPengeluaran = $pengeluarans->sum('nominal');


        /*
        |--------------------------------------------------------------------------
        | NAMA BULAN
        |--------------------------------------------------------------------------
        */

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


        return view('pengeluaran.index', compact(
            'pengeluarans',
            'bulan',
            'tahun',
            'bulanNama',
            'langganan',
            'pengambilan',
            'psb',
            'lainnya',
            'totalPengeluaran'
        ));
    }


    /**
     * Form tambah pengeluaran.
     */
    public function create()
    {
        return view('pengeluaran.create');
    }


    /**
     * Simpan pengeluaran baru.
     */
    public function store(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | VALIDASI
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([

            'tanggal' => [
                'required',
                'date',
            ],

            'kategori' => [
                'required',
                'in:Biaya Langganan,Biaya Pengambilan,Jasa PSB,Lainnya',
            ],

            'keterangan' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'nominal' => [
                'required',
                'numeric',
                'min:0',
            ],

        ], [

            'tanggal.required' => 'Tanggal wajib diisi.',

            'tanggal.date' => 'Format tanggal tidak valid.',

            'kategori.required' => 'Kategori wajib dipilih.',

            'kategori.in' => 'Kategori pengeluaran tidak valid.',

            'keterangan.max' => 'Keterangan maksimal 1000 karakter.',

            'nominal.required' => 'Nominal wajib diisi.',

            'nominal.numeric' => 'Nominal harus berupa angka.',

            'nominal.min' => 'Nominal tidak boleh kurang dari 0.',

        ]);


        /*
        |--------------------------------------------------------------------------
        | AMBIL BULAN & TAHUN DARI TANGGAL
        |--------------------------------------------------------------------------
        */

        $tanggal = Carbon::parse($validated['tanggal']);


        /*
        |--------------------------------------------------------------------------
        | SIMPAN
        |--------------------------------------------------------------------------
        */

        Pengeluaran::create([

            'tanggal' => $tanggal->format('Y-m-d'),

            'bulan' => $tanggal->month,

            'tahun' => $tanggal->year,

            'kategori' => $validated['kategori'],

            'keterangan' => $validated['keterangan'] ?? null,

            'nominal' => $validated['nominal'],

        ]);


        /*
        |--------------------------------------------------------------------------
        | KEMBALI
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('pengeluaran.index')
            ->with('success', 'Pengeluaran berhasil ditambahkan.');
    }


    /**
     * Form edit pengeluaran.
     */
    public function edit($id)
    {
        $pengeluaran = Pengeluaran::findOrFail($id);

        return view(
            'pengeluaran.edit',
            compact('pengeluaran')
        );
    }


    /**
     * Update pengeluaran.
     */
    public function update(Request $request, $id)
    {
        $pengeluaran = Pengeluaran::findOrFail($id);


        /*
        |--------------------------------------------------------------------------
        | VALIDASI
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([

            'tanggal' => [
                'required',
                'date',
            ],

            'kategori' => [
                'required',
                'in:Biaya Langganan,Biaya Pengambilan,Jasa PSB,Lainnya',
            ],

            'keterangan' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'nominal' => [
                'required',
                'numeric',
                'min:0',
            ],

        ], [

            'tanggal.required' => 'Tanggal wajib diisi.',

            'tanggal.date' => 'Format tanggal tidak valid.',

            'kategori.required' => 'Kategori wajib dipilih.',

            'kategori.in' => 'Kategori pengeluaran tidak valid.',

            'keterangan.max' => 'Keterangan maksimal 1000 karakter.',

            'nominal.required' => 'Nominal wajib diisi.',

            'nominal.numeric' => 'Nominal harus berupa angka.',

            'nominal.min' => 'Nominal tidak boleh kurang dari 0.',

        ]);


        /*
        |--------------------------------------------------------------------------
        | AMBIL BULAN & TAHUN DARI TANGGAL
        |--------------------------------------------------------------------------
        */

        $tanggal = Carbon::parse($validated['tanggal']);


        /*
        |--------------------------------------------------------------------------
        | UPDATE
        |--------------------------------------------------------------------------
        */

        $pengeluaran->update([

            'tanggal' => $tanggal->format('Y-m-d'),

            'bulan' => $tanggal->month,

            'tahun' => $tanggal->year,

            'kategori' => $validated['kategori'],

            'keterangan' => $validated['keterangan'] ?? null,

            'nominal' => $validated['nominal'],

        ]);


        return redirect()
            ->route('pengeluaran.index')
            ->with('success', 'Pengeluaran berhasil diperbarui.');
    }


    /**
     * Hapus pengeluaran.
     */
    public function destroy($id)
    {
        $pengeluaran = Pengeluaran::findOrFail($id);

        $pengeluaran->delete();

        return redirect()
            ->route('pengeluaran.index')
            ->with('success', 'Pengeluaran berhasil dihapus.');
    }
}
