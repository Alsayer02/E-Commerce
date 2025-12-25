<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddressRequest;
use App\Models\Address;
use App\Models\Customer;
use Illuminate\Http\Request;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;

class AddressController extends Controller
{
    function create(AddressRequest $request)
    {
        $data = $request->validated();
        $object = Address::create($data);
        return response()->json([
            'status' => true,
            'message' => 'OK',
            'data' => $object
        ]);
    }
    function read()
    {
        $data = Address::with('customer')->get();
        return response()->json([
            'status' => true,
            'message' => 'OK',
            'data' => $data
        ]);
    }
    function update(AddressRequest $request, $id)
    {
        $data = $request->validated();
        $object = Address::find($id);
        $object->update($data);
        return response()->json([
            'status' => true,
            'message' => 'OK',
            'data' => $object
        ]);
    }
    function delete(Request $request, $id)
    {
        $object = Address::find($id);
        $object->delete();
        return response()->json([
            'status' => true,
            'message' => 'OK'
        ]);
    }
}
