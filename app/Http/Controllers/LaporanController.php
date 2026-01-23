<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LaporanController extends Controller
{
    /**
     * Display laporan penjualan.
     */
    public function penjualan()
    {
        return view('pages.admin.laporan.penjualan');
    }

    /**
     * Display laporan pembayaran.
     */
    public function pembayaran()
    {
        return view('pages.admin.laporan.pembayaran');
    }

    /**
     * Display laporan belum lunas.
     */
    public function belumLunas()
    {
        return view('pages.admin.laporan.belum_lunas');
    }
}
