<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Pelanggan;

class PortalTagihanController extends Controller
{
    public function index()
    {
        $pelanggan = Pelanggan::with('paket')
            ->findOrFail(session('pelanggan_id'));

        $bulan = now()->month;
        $tahun = now()->year;

        $tagihan = Invoice::where('id_pelanggan', $pelanggan->id)
            ->where('bulan_tagihan', $bulan)
            ->where('tahun_tagihan', $tahun)
            ->first();

        return view('portal.tagihan', compact(
            'pelanggan',
            'tagihan'
        ));
    }
}
