<?php

namespace App\Http\Controllers;

use App\Http\Requests\EvaluateRequest;
use App\Http\Requests\UserRequest;
use App\Models\Address;
use App\Models\Customer;
use App\Models\Evaluate;
use App\Models\Favorite;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    function register(UserRequest $request)
    {
        $data = $request->validated();
        try {
            DB::beginTransaction();
            $data['password'] = Hash::make($data['password']);
            $data['role'] = 'customer';
            $user = User::create($data);
            $customer = Customer::create([
                'user_id' => $user->id,
                'age'     => $data['age']
            ]);
            $address = Address::create([
                'customer_id' => $customer->id,
                'address'     => $data['address']  //error
            ]);
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => 'sorry somthing went wrong try again later',
                'error' => $e->getMessage()
            ], 400);
        }
        return response()->json([
            'status' => true,
            'message' => 'OK'
        ]);
    }
    function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);
        $user = User::where('email', $data['email'])->first();
        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'wrong'
            ]);
        }
        if (Hash::check($data['password'], $user->password)) {
            $token = $user->createToken('myToken');
            return response()->json([
                'status'  => true,
                'message' => 'ok',
                'data'    => [
                    'user'  => $user,
                    'token' => $token->plainTextToken
                    ]
                ]);
            } 
            else {
            return response()->json([
                'status'  => false,
                'message' => 'wrong'
            ]);
        }
    }
    function evaluate(EvaluateRequest $request)
    {
        $data = $request->validated();
        $data['customer_id']=auth()->user()->id;
        $evaluate = Evaluate::create($data);
        return response()->json([
            'status' => true,
            'message' => 'OK'
        ]);
    }
    function Favorite(request $request)
    {
        $data = $request->validate([
            "product_id" => 'required|integer'
        ]);
        $data['customer_id'] = auth()->user()->id;
        $favorite = Favorite::create($data);
        return response()->json([
            'status' => true,
            'message' => 'OK'
        ]);
    }
    function deletefavorite(request $request,$id)
    {
        $data = $request->validate([
            "product_id" => 'required|integer'
        ]);
        $data['customer_id'] = auth()->user()->id;
        Favorite::where('product_id',$data['product_id'])
        ->where('customer_id',$data['data[ customer_id'])
        ->delete();
        return response()->json([
            'status' => true,
            'message' => 'OK'
        ]);
    }
    function myProfile(Request $request)
    {
        $user = auth()->user();
    }
}
