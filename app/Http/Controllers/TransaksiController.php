<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksi = DB::table('transaksi as t')

            ->join('customer as c',
                   't.id_customer',
                   '=',
                   'c.id_customer')

            ->select(

                't.*',
                'c.nama_customer'

            )

            ->orderBy('t.id_transaksi', 'desc')

            ->get();

        return view('transaksi.index', compact('transaksi'));
    }

    public function detail($id)
    {
        $detail = DB::table('detail_transaksi as d')

            ->join('produk as p',
                   'd.id_produk',
                   '=',
                   'p.id_produk')

            ->join('transaksi as t',
                   'd.id_transaksi',
                   '=',
                   't.id_transaksi')

            ->join('customer as c',
                   't.id_customer',
                   '=',
                   'c.id_customer')

            ->where('t.id_transaksi', $id)

            ->select(

                't.*',
                'c.nama_customer',
                'p.nama_produk',
                'd.jumlah',
                'd.subtotal'

            )

            ->get();

        return view('transaksi.detail', compact('detail'));
    }

    public function laporan()
    {
        $laporan = DB::table('transaksi as t')

            ->join('customer as c',
                   't.id_customer',
                   '=',
                   'c.id_customer')

            ->select(

                't.*',
                'c.nama_customer'

            )

            ->orderBy('t.id_transaksi', 'desc')

            ->get();

        $totalPendapatan = DB::table('transaksi')
            ->sum('total_harga');

        $totalTransaksi = DB::table('transaksi')
            ->count();

        return view('laporan.index', compact(

            'laporan',
            'totalPendapatan',
            'totalTransaksi'

        ));
    }
}