<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\KontakController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/



Route::get('/about', function () {
    return view('about', [
        "name" => "Andhika Kurniawan",
        "email" => "andhikakurniawan@gmail.com",
    ]);
});

Route::get('/home', function () {
    return view('home');
});

Route::get('/products', function () {
    return view('products');
});

Route::get('/kontak', function () {
    return view('kontak');
});

Route::get('/', [HomeController::class, 'index']);

Route::get('/produk', [ProdukController::class, 'index']);

Route::get('/kontak', [KontakController::class, 'index']); // Rute untuk halaman kontak

