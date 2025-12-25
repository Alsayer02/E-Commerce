<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\EvaluateResource;
use App\Http\Resources\ProductResource;
use App\Models\Favorite;
use App\Models\Product;
use Illuminate\Http\Request;
use PhpParser\Node\Expr\Cast\Double;

class ProductController extends Controller
{
    function create(ProductRequest $request)
    {
        $data = $request->validated();
        $object = Product::create($data);
        return response()->json([
            'status' => true,
            'message' => 'OK',
            'data' => $object
        ]);
    }
    function read()
    {
        $data = Product::with('brand', 'category')->get();
        $newData = ProductResource::collection($data);
        return response()->json([
            'status' => true,
            'message' => 'OK',
            'data' => $newData
        ]);
    }
    function shworead($id)
    {
        $data = Product::with('order', 'product')->find($id);
        return response()->json([
            'status' => true,
            'message' => 'OK',
            'data' => $data
        ]);
    }
    function readWithRati($id)
    {
        $data = Product::with('evaluate.customer', 'brand', 'category')->find($id);
        // $newData = ProductResource::collection($data);
        $newData = new ProductResource($data);
        $evaluate = EvaluateResource::collection($data->evaluate);
        return response()->json([
            'status' => true,
            'message' => 'OK',
            'data' => [
                'product' =>  $newData,
                'evaluate' => $evaluate
            ]
        ]);
    }
    function readserch(request $request)
    {
        ;
        $data = Product::with('brand', 'category', 'favorite')
            ->when($request->query('name'), function ($qurey, $name) {
                return $qurey->where('name', $name);
            })
            ->when($request->has('max_price'), function ($qurey) use ($request) {
                return $qurey->where('price', '<=', doubleval($request->query('max_price')));
            })
            ->when($request->query('min_price'), function ($qurey, $min) {
                return $qurey->where('price', '>=', doubleval($min));
            })
            ->when($request->query('brand'), function ($qurey, $brand) {
                return $qurey->where('brand_id',  $brand);
            })
            ->when($request->query('category'), function ($qurey, $category) {
                return $qurey->where('category_id', $category);
            })
            ->when($request->query('favorites'), function ($qurey) use ($request) {
                return $qurey->wherehas('favorite', function ($q) use ($request) {
                    return $q->where('customer_id', $request->get('favorites'));
                });
            })
            ->get();
        $newData = ProductResource::collection($data);
        return response()->json([
            'status' => true,
            'message' => 'OK',
            'data' => $data
        ]);
    }
    function update(ProductRequest $request, $id)
    {
        $data = $request->validated();
        $object = Product::find($id);
        $object->update($data);
        return response()->json([
            'status' => true,
            'message' => 'OK',
            'data' => $object
        ]);
    }
    function delete(Request $request, $id)
    {
        $object = Product::find($id);
        $object->delete();
        return response()->json([
            'status' => true,
            'message' => 'OK'
        ]);
    }
}
