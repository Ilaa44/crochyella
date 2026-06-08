@extends('layout.app')

@section('content')

<style>

    .title-page{

        color: #0d47a1;

        font-weight: bold;

        margin-bottom: 25px;
    }

    .customer-card{

        border: none;

        border-radius: 25px;

        overflow: hidden;
    }

    .table thead{

        background: #1565c0;

        color: white;
    }

    .table tbody tr:hover{

        background: #f4f8ff;
    }

    .customer-badge{

        background: #e3f2fd;

        color: #0d47a1;

        padding: 5px 12px;

        border-radius: 10px;

        font-size: 13px;
    }

</style>

<h2 class="title-page">
    Data Customer
</h2>

<div class="card shadow-lg customer-card">

    <div class="card-body">

        <table class="table align-middle">

            <thead>

                <tr>

                    <th>No</th>
                    <th>Nama Customer</th>
                    <th>No HP</th>
                    <th>Alamat</th>

                </tr>

            </thead>

            <tbody>

                @foreach($customer as $c)

                <tr>

                    <td>

                        {{ $loop->iteration }}

                    </td>

                    <td>

                        <b>{{ $c->nama_customer }}</b>

                    </td>

                    <td>

                        <span class="customer-badge">

                            {{ $c->no_hp }}

                        </span>

                    </td>

                    <td>

                        {{ $c->alamat }}

                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection