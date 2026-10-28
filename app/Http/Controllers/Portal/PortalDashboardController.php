<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;

class PortalDashboardController extends Controller
{
    public function index()
    {
        $pelanggan = Pelanggan::findOrFail(
            session('pelanggan_id')
        );

        return view('portal.dashboard', compact('pelanggan'));
    }
}
