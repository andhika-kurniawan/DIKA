<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk; // Pastikan model Produk ada

class HomeController extends Controller
{
    public function index()
    {
        $produk = Produk::all(); // Mengambil semua data dari tabel produk
        return view('home', compact('produk'));
    }
}
