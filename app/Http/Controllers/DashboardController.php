<?php

namespace App\Http\Controllers;

use App\Models\Produk;

class DashboardController extends Controller
{
    public function index()
    {
        return view('pages.dashboard.dashboard', [
            'totalBarang' => Produk::count(),
            'stokBanyak' => Produk::where('unit', '>', Produk::STOK_MENIPIS)->count(),
            'stokHampirHabis' => Produk::whereBetween('unit', [1, Produk::STOK_MENIPIS])->count(),
            'stokKosong' => Produk::where('unit', 0)->count(),
        ]);
    }
}
