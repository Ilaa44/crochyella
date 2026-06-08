<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;

class CustomerController extends Controller
{
    public function index()
    {
        $customer = Customer::orderBy(
            'id_customer',
            'desc'
        )->get();

        return view(
            'customer.index',
            compact('customer')
        );
    }
}