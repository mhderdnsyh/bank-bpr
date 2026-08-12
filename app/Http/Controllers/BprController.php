<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Berita;
use App\Models\Lokasi;
use App\Models\Laporan;
use Illuminate\Http\Request;

class BprController extends Controller
{
    public function beranda()
    {
        $produk = Produk::take(3)->get();
        $berita = Berita::latest('tanggal')->take(3)->get();
        $lokasi = Lokasi::take(3)->get();

        return view('beranda', compact('produk', 'berita', 'lokasi'));
    }

    public function produk(Request $request)
    {
        $kategori = $request->query('kategori');
        $query = Produk::query();

        if ($kategori) {
            $query->where('kategori', $kategori);
        }

        $produks = $query->get();
        $categories = ['Tabungan', 'Deposito', 'Kredit'];

        return view('produk', compact('produks', 'categories', 'kategori'));
    }

    public function berita()
    {
        $beritas = Berita::latest('tanggal')->get();
        return view('berita', compact('beritas'));
    }

    public function lokasi()
    {
        $lokasis = Lokasi::all();
        return view('lokasi', compact('lokasis'));
    }

    public function laporan()
    {
        $laporans = Laporan::orderBy('tahun', 'desc')->get();
        return view('laporan', compact('laporans'));
    }
}
