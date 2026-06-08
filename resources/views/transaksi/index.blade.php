@extends('layout.app')

@section('content')

<style>

    .title-page{

        color: #0d47a1;

        font-weight: bold;

        margin-bottom: 25px;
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

        background: #f5f9ff;
    }

    .btn-detail{

        background: #1565c0;

        color: white;

        border-radius: 10px;

        padding: 6px 15px;

        text-decoration: none;
    }

    .btn-detail:hover{

        background: #0d47a1;

        color: white;
    }

</style>

<h2 class="title-page">
    Data Transaksi
</h2>

<div class="card shadow-lg table-card">

    <div class="card-body">

        <table class="table align-middle">

            <thead>

                <tr>

                    <th>No</th>
                    <th>Customer</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Aksi</th>

                </tr>

            </thead>

            <tbody>

                @foreach($transaksi as $t)

                <tr>

                    <td>

                        {{ $loop->iteration }}

                    </td>

                    <td>

                        <b>{{ $t->nama_customer }}</b>

                    </td>

                    <td>

                        {{ $t->tanggal }}

                    </td>

                    <td>

                        Rp {{ number_format($t->total_harga) }}

                    </td>

                    <td>

                        <a href="/transaksi/detail/{{ $t->id_transaksi }}"
                        class="btn btn-info btn-sm">

                        Detail

                        </a>

                        <a href="/struk/{{ $t->id_transaksi }}"
                        class="btn btn-dark btn-sm">

                        Cetak Struk

                        </a>

                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection