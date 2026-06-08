<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function tambah(Request $request, $id)
    {
        $produk = Produk::find($id);

        $cart = session()->get('cart', []);

        // jika produk sudah ada
        if(isset($cart[$id]))
        {
            $cart[$id]['jumlah'] += $request->jumlah;
        }

        // jika belum ada
        else
        {
            $cart[$id] = [

                "nama_produk" => $produk->nama_produk,
                "harga" => $produk->harga,
                "jumlah" => $request->jumlah

            ];
        }

        session()->put('cart', $cart);

        return redirect('/pelanggan#produk')
               ->with('success',
               'Produk berhasil ditambahkan!');
    }

    public function hapus($id)
    {
        $cart = session()->get('cart');

        if(isset($cart[$id]))
        {
            unset($cart[$id]);

            session()->put('cart', $cart);
        }

        return redirect('/pelanggan#produk')
               ->with('success',
               'Pesanan berhasil dibatalkan!');
    }

    public function update(Request $request, $id)
    {
        $cart = session()->get('cart');

        if(isset($cart[$id]))
        {
            $cart[$id]['jumlah'] += $request->aksi;

            // jika qty <= 0
            if($cart[$id]['jumlah'] <= 0)
            {
                unset($cart[$id]);
            }

            session()->put('cart', $cart);
        }

        return redirect('/cart');
    }

    public function checkout(Request $request)
    {
        // simpan customer

        DB::table('customer')->insert([

            'nama_customer' => $request->nama_customer,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat

        ]);

        $id_customer =
        DB::table('customer')->max('id_customer');

        // total harga

        $total = 0;

        foreach(session('cart') as $cart)
        {
            $total +=
            $cart['harga'] *
            $cart['jumlah'];
        }

        // simpan transaksi

        $id_transaksi =
    DB::table('transaksi')->max('id_transaksi') + 1;

    DB::table('transaksi')->insert([

        'id_transaksi' => $id_transaksi,
        'tanggal' => now(),
        'id_customer' => $id_customer,
        'total_harga' => $total,

        'metode_pembayaran'
        => $request->metode_pembayaran,

    ]);

        // detail transaksi

        foreach(session('cart') as $id_produk => $cart)
        {
            $subtotal =
            $cart['harga'] *
            $cart['jumlah'];

            DB::table('detail_transaksi')->insert([

                'id_transaksi' => $id_transaksi,
                'id_produk' => $id_produk,
                'jumlah' => $cart['jumlah'],
                'subtotal' => $subtotal

            ]);

            // kurangi stok

            DB::table('produk')

            ->where('id_produk', $id_produk)

            ->decrement('stok',
                        $cart['jumlah']);
        }

        // kosongkan keranjang

        session()->forget('cart');

        return redirect('/pelanggan')

        ->with('success',

        'Pemesanan berhasil dibuat!');
    }

    public function batal()
    {
        session()->forget('cart');

        return redirect('/pelanggan')

               ->with('success',
               'Pesanan berhasil dibatalkan!');
    }

    public function struk($id)
    {
        $transaksi = DB::table('transaksi as t')

            ->join('customer as c',
                   't.id_customer',
                   '=',
                   'c.id_customer')

            ->where('t.id_transaksi', $id)

            ->select(

                't.*',
                'c.nama_customer',
                'c.no_hp',
                'c.alamat'

            )

            ->first();

        $detail = DB::table('detail_transaksi as d')

            ->join('produk as p',
                   'd.id_produk',
                   '=',
                   'p.id_produk')

            ->where('d.id_transaksi', $id)

            ->select(

                'p.nama_produk',
                'd.jumlah',
                'd.subtotal'

            )

            ->get();

        return view('struk',

               compact(
               'transaksi',
               'detail'));
    }
}