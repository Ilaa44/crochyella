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

    .btn-update{

        background: #10d638;

        color: black;

        border-radius: 15px;

        height: 50px;

        border: none;

        font-weight: bold;

        transition: 0.3s;
    }

    .btn-update:hover{

        background: #78f474;

        transform: translateY(-2px);
    }

</style>

<h2 class="page-title">
    Edit Produk Rajutan
</h2>

<div class="card shadow-lg form-card">

    <div class="card-body p-5">

        <form method="POST"
              action="/produk/update/{{ $produk->id_produk }}">

            @csrf

            <div class="mb-4">

                <label>
                    Nama Produk
                </label>

                <input type="text"
                       name="nama_produk"
                       class="form-control"
                       value="{{ $produk->nama_produk }}"
                       required>

            </div>

            <div class="mb-4">

                <label>
                    Harga
                </label>

                <input type="number"
                       name="harga"
                       class="form-control"
                       value="{{ $produk->harga }}"
                       required>

            </div>

            <div class="mb-4">

                <label>
                    Stok
                </label>

                <input type="number"
                       name="stok"
                       class="form-control"
                       value="{{ $produk->stok }}"
                       required>

            </div>

            <button class="btn btn-update w-100">

                Update Produk

            </button>

        </form>

    </div>

</div>

@endsection