@extends('layout.app')

@section('content')

<style>

    .title-page{

        color: #0d47a1;

        font-weight: bold;

        margin-bottom: 25px;
    }

    .laporan-card{

        border: none;

        border-radius: 25px;

        color: white;

        padding: 25px;

        transition: 0.3s;
    }

    .laporan-card:hover{

        transform: translateY(-5px);
    }

    .bg-pendapatan{

        background: linear-gradient(to right,
                    #1565c0,
                    #42a5f5);
    }

    .bg-transaksi{

        background: linear-gradient(to right,
                    #00897b,
                    #26a69a);
    }

    .laporan-number{

        font-size: 35px;

        font-weight: bold;
    }

    .table-card{

        border: none;

        border-radius: 25px;

        overflow: hidden;
    }

    .table thead{

        background: #0d47a1;

        color: white;
    }

    .table tbody tr:hover{

        background: #f4f8ff;
    }

</style>

<h2 class="title-page">
    Laporan Penjualan
</h2>

<div class="row mb-4">

    <div class="col-md-6 mb-3">

        <div class="laporan-card bg-pendapatan shadow">

            <h5>Total Pendapatan</h5>

            <div class="laporan-number">

                Rp {{ number_format($totalPendapatan) }}

            </div>

        </div>

    </div>

    <div class="col-md-6 mb-3">

        <div class="laporan-card bg-transaksi shadow">

            <h5>Total Transaksi</h5>

            <div class="laporan-number">

                {{ $totalTransaksi }}

            </div>

        </div>

    </div>

</div>

<div class="card shadow-lg table-card">

    <div class="card-body">

        <table class="table align-middle">

            <thead>

                <tr>

                    <th>No</th>
                    <th>Customer</th>
                    <th>Tanggal</th>
                    <th>Total</th>

                </tr>

            </thead>

            <tbody>

                @foreach($laporan as $l)

                <tr>

                    <td>

                        {{ $loop->iteration }}

                    </td>

                    <td>

                        <b>{{ $l->nama_customer }}</b>

                    </td>

                    <td>

                        {{ $l->tanggal }}

                    </td>

                    <td>

                        Rp {{ number_format($l->total_harga) }}

                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection