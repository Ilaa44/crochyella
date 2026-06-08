@extends('layout.app')

@section('content')

<style>

    .page-title{

        color: #0d47a1;

        font-weight: bold;

        margin-bottom: 25px;
    }

    .form-card{

        border: none;

        border-radius: 25px;

        overflow: hidden;

        background: white;
    }

    .form-control{

        height: 50px;

        border-radius: 15px;

        border: 1px solid #dcdcdc;

        padding-left: 15px;
    }

    .form-control:focus{

        box-shadow: none;

        border: 2px solid #1565c0;
    }

    label{

        font-weight: 600;

        margin-bottom: 8px;

        color: #0d47a1;
    }

    .btn-simpan{

        background: #0d47a1;

        color: white;

        border-radius: 15px;

        height: 50px;

        border: none;

        font-weight: bold;

        transition: 0.3s;
    }

    .btn-simpan:hover{

        background: #1565c0;

        color: white;

        transform: translateY(-2px);
    }

</style>

<h2 class="page-title">
    Tambah Produk Rajutan
</h2>

<div class="card shadow-lg form-card">

    <div class="card-body p-5">

        <form method="POST"
              action="/produk/store"
              enctype="multipart/form-data">

            @csrf

            <div class="mb-4">

                <label>
                    Nama Produk
                </label>

                <input type="text"
                       name="nama_produk"
                       class="form-control"
                       placeholder="Masukkan nama produk"
                       required>

            </div>

            <div class="mb-4">

                <label>
                    Harga
                </label>

                <input type="number"
                       name="harga"
                       class="form-control"
                       placeholder="Masukkan harga"
                       required>

            </div>

            <div class="mb-4">

                <label>
                    Stok
                </label>

                <input type="number"
                       name="stok"
                       class="form-control"
                       placeholder="Masukkan stok"
                       required>

            </div>

            <button class="btn btn-simpan w-100">

                Simpan Produk

            </button>

        </form>

    </div>

</div>

@endsection