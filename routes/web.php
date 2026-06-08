<?php

use App\Models\Produk;
use App\Models\Customer;
use App\Models\Transaksi;

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\CartController;

/*
|--------------------------------------------------------------------------
| HALAMAN AWAL
|--------------------------------------------------------------------------
*/

Route::get('/', function () {

    return view('welcome');

});

/*
|--------------------------------------------------------------------------
| LOGIN
|--------------------------------------------------------------------------
*/

Route::get('/login',
    [LoginController::class, 'loginForm']);

Route::post('/login',
    [LoginController::class, 'login']);

Route::get('/logout',
    [LoginController::class, 'logout']);

/*
|--------------------------------------------------------------------------
| DASHBOARD ADMIN
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {

    if (!session()->has('username'))
    {
        return redirect('/login');
    }

    $totalProduk = Produk::count();

    $totalCustomer = Customer::count();

    $totalTransaksi = Transaksi::count();

    $totalPendapatan =
    Transaksi::sum('total_harga');

    return view('dashboard', compact(

        'totalProduk',
        'totalCustomer',
        'totalTransaksi',
        'totalPendapatan'

    ));

});

/*
|--------------------------------------------------------------------------
| PRODUK
|--------------------------------------------------------------------------
*/

Route::get('/produk',
    [ProdukController::class, 'index']);

Route::get('/produk/tambah',
    [ProdukController::class, 'tambah']);

Route::post('/produk/store',
    [ProdukController::class, 'store']);

Route::get('/produk/edit/{id}',
    [ProdukController::class, 'edit']);

Route::post('/produk/update/{id}',
    [ProdukController::class, 'update']);

Route::get('/produk/hapus/{id}',
    [ProdukController::class, 'hapus']);

/*
|--------------------------------------------------------------------------
| CUSTOMER
|--------------------------------------------------------------------------
*/

Route::get('/customer',
    [CustomerController::class, 'index']);

/*
|--------------------------------------------------------------------------
| TRANSAKSI
|--------------------------------------------------------------------------
*/

Route::get('/transaksi',
    [TransaksiController::class, 'index']);

Route::get('/transaksi/detail/{id}',
    [TransaksiController::class, 'detail']);

/*
|--------------------------------------------------------------------------
| LAPORAN
|--------------------------------------------------------------------------
*/

Route::get('/laporan',
    [TransaksiController::class, 'laporan']);

/*
|--------------------------------------------------------------------------
| HALAMAN PELANGGAN
|--------------------------------------------------------------------------
*/

Route::get('/pelanggan', function () {

    $produk = Produk::all();

    return view('pelanggan',
        compact('produk'));

});

/*
|--------------------------------------------------------------------------
| KERANJANG
|--------------------------------------------------------------------------
*/

Route::get('/cart',
    function () {

        return view('cart');

});

Route::get('/cart/tambah/{id}',
    [CartController::class, 'tambah']);

Route::get('/cart/hapus/{id}',
    [CartController::class, 'hapus']);

Route::get('/cart/update/{id}',
    [CartController::class, 'update']);

Route::get('/cart/batal',
    [CartController::class, 'batal']);

/*
|--------------------------------------------------------------------------
| CHECKOUT
|--------------------------------------------------------------------------
*/

Route::post('/checkout',
    [CartController::class, 'checkout']);

/*
|--------------------------------------------------------------------------
| STRUK
|--------------------------------------------------------------------------
*/

Route::get('/struk/{id}',
    [CartController::class, 'struk']);