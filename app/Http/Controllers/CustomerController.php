<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    //
    function read()
    {
        $data = Customer::with('user')->get();
        return response()->json([
            'status' => true,
            'message' => 'OK',
            'data' => $data
        ]);
    }
}
