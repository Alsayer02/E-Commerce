<?php

use App\Http\Controllers\AddressController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BrandController;
use App\Models\Constant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CarController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\FirstConroller;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductOrderController;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Route::middleware('check_admin')->group(function(){

Route::prefix('/brand')->group(function () {
    Route::post('/create', [BrandController::class, 'create']);
    Route::get('/read', [BrandController::class, 'read']);
    Route::post('/update/{id}', [BrandController::class, 'update']);
    Route::post('/delete/{id}', [BrandController::class, 'delete']);
});

Route::prefix('/category')->group(function () {
        Route::post('/create', [CategoryController::class, 'create']);
        Route::get('/read', [CategoryController::class, 'read']);
        Route::post('/update/{id}', [CategoryController::class, 'update']);
        Route::post('/delete/{id}', [CategoryController::class, 'delete']);
    }
);
Route::prefix('/product')->group(function () {
    Route::post('/create', [ProductController::class, 'create']);
    Route::get('/read', [ProductController::class, 'read']);
    Route::get('/readWithRati/{id}', [ProductController::class, 'readWithRati']);
    Route::get('/readserch', [ProductController::class, 'readserch']);
    Route::post('/update/{id}', [ProductController::class, 'update']);
    Route::post('/delete/{id}', [ProductController::class, 'delete']);
    Route::post('/shworead/{id}', [ProductController::class, 'shworead']);
});
Route::prefix('/admin')->middleware('check_admin')->group(function () {
    Route::post('/create', [AdminController::class, 'create']);
    Route::get('/read', [AdminController::class, 'read']);
    Route::post('/update/{id}', [AdminController::class, 'update']);
    Route::post('/delete/{id}', [AdminController::class, 'delete']);
});

Route::get('productOrder/read', [ProductOrderController::class, 'read']);

Route::prefix('/address')->group(function () {
Route::post('/create', [AddressController::class, 'create'])->middleware('check_login');
Route::get('/read', [AddressController::class, 'read']);
Route::post('/update/{id}', [AddressController::class, 'update']);
Route::post('/delete/{id}', [AddressController::class, 'delete']);
});
Route::prefix('/order')->group(function () {
    Route::post('/create', [OrderController::class, 'create']);
    Route::get('/read', [OrderController::class, 'read'])->middleware('check_admin');;
    Route::get('/showUserOrder/{id}', [OrderController::class, 'showUserOrder'])->middleware('check_login');
    Route::get('/show/{id}', [OrderController::class, 'show']);
    Route::post('/update/{id}', [OrderController::class, 'update']);
    Route::post('/Request_status_changed/{id}', [OrderController::class, 'Request_status_changed'])->middleware('check_admin');
    Route::post('/delete/{id}', [OrderController::class, 'delete']);
});

Route::prefix('/user')->group(function () {
Route::get('/read', [CustomerController::class, 'read']);
Route::get('/evaluate', [AuthController::class, 'evaluate'])->middleware('check_shop');
Route::get('/favorite', [AuthController::class, 'Favorite']);
});


Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

Route::post('paymentCallback', [orderController::class, 'paymentCallback']);