<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductOrderRequest;
use App\Models\ProductOrder;
use Illuminate\Http\Request;

class ProductOrderController extends Controller
{
    function create(ProductOrderRequest $request)
    {
        $data = $request->validated();
        $object = ProductOrder::create($data);
        return response()->json([
            'status' => true,
            'message' => 'OK',
            'data' => $object
        ]);
    }
    function read()
    {
        $data = ProductOrder::with('order', 'product')->get();
        return response()->json([
            'status' => true,
            'message' => 'OK',
            'data' => $data
        ]);
    }
 
    function update(ProductOrderRequest $request, $id)
    {
        $data = $request->validated();
        $object = ProductOrder::find($id);
        $object->update($data);
        return response()->json([
            'status' => true,
            'message' => 'OK',
            'data' => $object
        ]);
    }
    function delete(Request $request, $id)
    {
        $object = ProductOrder::find($id);
        $object->delete();
        return response()->json(
            [
                'status' => true,
                'message' => 'OK'
            ]
        );
    }
}
