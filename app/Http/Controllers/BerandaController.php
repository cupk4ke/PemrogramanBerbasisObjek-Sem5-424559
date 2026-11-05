<?php

namespace App\Http\Controllers;

use App\Models\LaporanBarang;
use Illuminate\Http\Request;

class BerandaController extends Controller
{
    public function index(Request $request)
    {
        $query = LaporanBarang::with([
            'pengguna',
            'kategoriBarang'
        ]);

        // Pencarian barang
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where('nama_barang', 'like', "%{$search}%")
                    ->orWhere('lokasi', 'like', "%{$search}%")
                    ->orWhereHas('kategoriBarang', function ($kategori) use ($search) {
                        $kategori->where(
                            'nama_kategori',
                            'like',
                            "%{$search}%"
                        );
                    });

            });
        }

        $laporanTerbaru = $query
            ->latest()
            ->take(6)
            ->get();

        return view('beranda', compact('laporanTerbaru'));
    }
}
