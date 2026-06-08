@extends('layout.app')

@section('content')

<style>

    .title-page{

        color: #0d47a1;

        font-weight: bold;

        margin-bottom: 25px;
    }

    .detail-card{

        border: none;

        border-radius: 25px;

        overflow: hidden;
    }

    .table thead{

        background: #1565c0;

        color: white;
    }

    .info-box{

        background: #f4f8ff;

        padding: 20px;

        border-radius: 20px;

        margin-bottom: 25px;
    }

</style>

<h2 class="title-page">
    Detail Transaksi Produk
</h2>

<div class="card shadow-lg detail-card">

    <div class="card-body">

        @if(count($detail) > 0)

        <div class="info-box">

            <h5>

                Customer :
                <b>{{ $detail[0]->nama_customer }}</b>

            </h5>

            <h6>

                Tanggal :
                {{ $detail[0]->tanggal }}

            </h6>

        </div>

        @endif

        <table class="table align-middle">

            <thead>

                <tr>

                    <th>No</th>
                    <th>Produk</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>

                </tr>

            </thead>

            <tbody>

                @foreach($detail as $d)

                <tr>

                    <td>

                        {{ $loop->iteration }}

                    </td>

                    <td>

                        {{ $d->nama_produk }}

                    </td>

                    <td>

                        {{ $d->jumlah }}

                    </td>

                    <td>

                        Rp {{ number_format($d->subtotal) }}

                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection