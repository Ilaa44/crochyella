<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProdukController extends Controller
{
    public function index()
    {
        $produk = DB::table('produk')->get();

        return view('produk.index',
               compact('produk'));
    }

    public function tambah()
    {
        return view('produk.tambah');
    }

    public function store(Request $request)
    {
        DB::table('produk')->insert([

            'nama_produk' => $request->nama_produk,
            'harga' => $request->harga,
            'stok' => $request->stok

        ]);

        return redirect('/produk');
    }

    public function edit($id)
    {
        $produk = DB::table('produk')

            ->where('id_produk', $id)

            ->first();

        return view('produk.edit',
               compact('produk'));
    }

    public function update(Request $request, $id)
    {
        DB::table('produk')

            ->where('id_produk', $id)

            ->update([

                'nama_produk' => $request->nama_produk,
                'harga' => $request->harga,
                'stok' => $request->stok

            ]);

        return redirect('/produk');
    }

    public function hapus($id)
    {
        DB::table('produk')

            ->where('id_produk', $id)

            ->delete();

        return redirect('/produk');
    }
}