@extends('layout.app')

@section('content')

<style>

    .title-page{

        font-weight: bold;
        color: #0d47a1;
    }

    .btn-tambah{

        background: #0d47a1;
        color: white;

        border-radius: 12px;

        padding: 10px 18px;

        font-weight: 600;

        transition: 0.3s;
    }

    .btn-tambah:hover{

        background: #1565c0;
        color: white;

        transform: translateY(-2px);
    }

    .produk-card{

        border: none;

        border-radius: 25px;

        overflow: hidden;

        background: white;
    }

    .table thead{

        background: #0d47a1;
        color: white;
    }

   .table thead th{
        text-align: center;
    }

    .table tbody tr{

        transition: 0.3s;
    }

    .table tbody tr:hover{

        background: #f4f8ff;
    }

    .badge-stok{
    color: #28891e;
    font-size: 14px;
    text-align: center;
    display: inline-block;
}

    .btn-edit{

        background: #b1b8f1;
        border: none;

        border-radius: 10px;

        padding: 6px 14px;

        font-weight: 600;
    }

    .btn-hapus{

        background: #e64454;
        border: none;

        border-radius: 10px;

        padding: 6px 14px;

        color: white;

        font-weight: 600;
    }

    .btn-edit:hover{
        
        background: #ffbf00;
        color: black;

        transform: scale(1.05);
    }

    .btn-hapus:hover{

        background: #c20b0b;
        color: white;

        transform: scale(1.05);

    }

</style>

<div class="d-flex justify-content-between align-items-center mb-4">

    <h2 class="title-page">
        Data Produk Rajutan
    </h2>

    <a href="/produk/tambah"
       class="btn btn-tambah">

       + Tambah Produk

    </a>

</div>

<div class="card shadow-lg produk-card">

    <div class="card-body">

        <table class="table">

            <thead>

                <tr>

                    <th>No</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th width="200">Aksi</th>

                </tr>

            </thead>

            <tbody>

                @foreach($produk as $p)

                <tr>

                    <td>

                        {{ $loop->iteration }}

                    </td>

                    <td>

                        <b>{{ $p->nama_produk }}</b>

                    </td>

                    <td>

                        Rp {{ number_format($p->harga) }}

                    </td>

                    <td>

                        <span class="badge-stok">

                            {{ $p->stok }}

                        </span>

                    </td>

                    <td>

                        <a href="/produk/edit/{{ $p->id_produk }}"
                           class="btn btn-edit btn-sm">

                           Edit

                        </a>

                        <a href="/produk/hapus/{{ $p->id_produk }}"
                           class="btn btn-hapus btn-sm"
                           onclick="return confirm('Yakin hapus data?')">

                           Hapus

                        </a>

                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection