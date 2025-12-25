<?php

namespace App\Http\Controllers;

use App\Http\Requests\BrandRequest;
use App\Models\Brand;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    function create(BrandRequest $request)
    {
        $data = $request->validated();
        $object = Brand::create($data);
        return response()->json([
            'status' => true,
            'message' => 'OK',
            'data' => $object
        ]);
    }
    function read()
    {
        $data = Brand::get();
        return response()->json([
            'status' => true,
            'message' => 'OK',
            'data' => $data
        ]);
    }
    function update(BrandRequest $request, $id)
    {
        $data = $request->validated();
        $object = Brand::find($id);
        $object->update($data);
        return response()->json([
            'status' => true,
            'message' => 'OK',
            'data' => $object
        ]);
    }
    function delete(Request $request, $id)
    {
        $object = Brand::find($id);
        $object->delete();
        return response()->json([
            'status' => true,
            'message' => 'OK'
        ]);
    }
}
