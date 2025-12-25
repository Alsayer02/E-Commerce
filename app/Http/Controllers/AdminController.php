<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateAdminRequest;
use App\Http\Requests\UpdateAdminRequest;
use App\Http\Resources\AdminResource;
use App\Models\Admin;
use App\Models\Order;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    function create(CreateAdminRequest $request)
    {
        $data = $request->validated();
        try {
            $data['password'] = Hash::make($data['password']);
            $data['role'] = 'admin';
            DB::beginTransaction();
            $user = User::create($data);
            $admin = Admin::create([
                'user_id' => $user->id,
                'address' => $data['address']
            ]);
            DB::commit();
            return response()->json([
                'status' => true,
                'message' => 'OK'
            ]);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => 'sorry somthing went wrong try again later',
                'error' => $e->getMessage()
            ], 400);
        }
    }
    function read()
    {
        $data = Admin::with('user')->get();
        $foremattedData = AdminResource::collection($data);
        return response()->json([
            'status' => true,
            'message' => 'OK',
            'data' => $foremattedData
        ]);
    }
    function update(UpdateAdminRequest $request, $id)
    {
        $data = $request->validated();
        try {
            DB::beginTransaction();
            $admin = Admin::find($id);
            $admin->update($data);
            $user = $admin->user;
            $user->update($data);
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
    function delete(Request $request, $id)
    {
        try {
            DB::beginTransaction();
            $admin = Admin::find($id);
            $admin->user()->delete();
            $admin->delete();
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack(); //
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
}
