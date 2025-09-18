<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;

class ProdukController extends Controller
{
    public function index()
    {
        $produk = Produk::all(); // Mengambil semua data dari tabel produk
        return view('produk', compact('produk'));
    }
}
