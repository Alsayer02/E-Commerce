<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    function create(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string'
        ]);
        $object = Category::create($data);
        return response()->json([
            'status' => true,
            'message' => 'OK',
            'data' => $object
        ]);
    }
    function read()
    {
        $data = Category::get();
        return response()->json([
            'status' => true,
            'message' => 'OK',
            'data' => $data
        ]);
    }
    function update(Request $request, $id)
    {
        $data = $request->validate([
            'name' => 'required|string'
        ]);
        $object = Category::find($id);
        $object->update($data);
        return response()->json([
            'status' => true,
            'message' => 'OK',
            'data' => $object
        ]);
    }
    function delete(Request $request, $id)
    {
        $object = Category::find($id);
        $object->delete();
        return response()->json([
            'status' => true,
            'message' => 'OK'
        ]);
    }
}
