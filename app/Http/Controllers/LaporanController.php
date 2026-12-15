<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index()
    {
        $riwayat = session()->get('riwayat_transaksi', []);
        $totalPendapatan = 0;
        $totalItemTerjual = 0;

        foreach ($riwayat as $data) {
            $totalPendapatan += $data['total_akhir'];
            $totalItemTerjual += $data['total_qty'] ?? 0;
        }

        return view('kasir.laporan', compact('riwayat', 'totalPendapatan', 'totalItemTerjual'));
    }

    public function reset()
    {
        session()->forget('riwayat_transaksi');

        return redirect()->route('laporan.index')
            ->with('success', 'Seluruh riwayat transaksi berhasil dikosongkan.');
    }
}