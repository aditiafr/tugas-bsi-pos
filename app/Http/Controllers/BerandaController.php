<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Produk;
use App\Models\JualHead;
use Carbon\Carbon;

class BerandaController extends Controller
{
    public function berandaBackend()
    {
        $totalUsers = User::count();
        $totalProduk = Produk::count();

        $stockKurang = Produk::where('stock', '<', 10)->orderBy('stock', 'asc')->take(5)->get();

        $omsetHariIni = JualHead::whereDate('tgl_jual', Carbon::today())->sum('total');
        $omsetBulanIni = JualHead::whereYear('tgl_jual', Carbon::now()->year)
            ->whereMonth('tgl_jual', Carbon::now()->month)
            ->sum('total');

        return view('backend.v_beranda.index', [
            'judul' => 'Dashboard',
            'sub' => 'Halaman Beranda',
            'totalUsers' => $totalUsers,
            'totalProduk' => $totalProduk,
            'omsetHariIni' => $omsetHariIni,
            'omsetBulanIni' => $omsetBulanIni,
            'stockKurang' => $stockKurang,
        ]);
    }
}
