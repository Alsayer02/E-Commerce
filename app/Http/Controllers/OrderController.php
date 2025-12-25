<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\User;
use App\Models\Admin;
use App\Models\Order;
use App\Models\Product;
use App\Models\Customer;
use App\Models\ProductOrder;
use Firebase\JWT\Key;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use App\Http\Resources\oredrResource;
use App\Http\Resources\ProductResource;
use App\Http\Resources\UserShowResoruce;
use App\Http\Requests\CreateOrderRequest;
use App\Http\Requests\UpdateOrderRequest;
use App\Http\Resources\ProductOederResource;
use Firebase\JWT\JWT;

class OrderController extends Controller
{
    function create(CreateOrderRequest $request)
    {
        $data = $request->validated();
        $user = auth()->user();
        $sum = 0;
        $custmoer = Customer::where('user_id', $user->id)->first();
        try {
            $data['customer_id'] = $custmoer->id;
            $data['status_of_order'] = 'wait';
            $productIds = collect($request->product)->pluck('product_id');
            $products = Product::whereIn('id', $productIds)->get()->keyBy('id');
            DB::beginTransaction();
            $object = Order::create($data);
            foreach ($data['product']  as $product) {
                $order_product = ProductOrder::create(
                    [
                        'odred_id' => $object->id,
                        'product_id' => $product['product_id']
                    ]
                );
            }
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => 'sorry somthing went wrong try again later',
                'error' => $e->getMessage()
            ], 400);
        }

        $service_type = "A book";
        $order_id = $object->id;
        $redirection_url = url('/paymentCallback');


        $data = [
            'amount'  => 10000,
            'serviceType'  => $service_type,
            'msisdn'  => env('ZAIN_CASH_MSISDN'), // Your wallet phone number
            'orderId'  => $order_id,
            'redirectUrl'  => $redirection_url,
            'iat'  => time(),
            'exp'  => time() + 60 * 60 * 4
        ];

        //Encoding Token
        $newtoken = JWT::encode(
            $data,      //Data to be encoded in the JWT
            env('ZAIN_CASH_Merchant_Secret'),
            'HS256' // secret is requested from ZainCash
        );

        $tUrl = 'https://test.zaincash.iq/transaction/init';
        $rUrl = 'https://test.zaincash.iq/transaction/pay?id=';

        //POSTing data to ZainCash API
        $data_to_post = array();
        $data_to_post['token'] = urlencode($newtoken);
        $data_to_post['merchantId'] = env('ZAIN_CASH_Merchant_ID'); // Your merchant ID is requested from ZainCash
        $data_to_post['lang'] = 'ar';
        $options = array(
            'http' => array(
                'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
                'method'  => 'POST',
                'content' => http_build_query($data_to_post),
            ),
        );
        $context  = stream_context_create($options);
        $response = file_get_contents($tUrl, false, $context);

        //Parsing response
        $array = json_decode($response, true);
        $transaction_id = $array['id'];
        $newurl = $rUrl . $transaction_id;
        // header('Location: ' . $newurl);
        return response()->json([
            'status' => true,
            'message' => 'OK',
            'data' => $newurl
        ]);
    }
    function read()
    {
        $data = Order::with('customer', 'address')->get();
        $newData = oredrResource::collection($data);
        return response()->json([
            'status' => true,
            'message' => 'OK',
            'data' => $newData
        ]);
    }
    function showUserOrder()
    {
        $id = auth()->user()->id;
        $data = Order::where('customer_id', $id)
            ->with('customer', 'address')
            ->get();
        $newData = UserShowResoruce::collection($data);
        return response()->json([
            'status' => true,
            'message' => 'OK',
            'data' => $newData
        ]);
    }
    function show(request $request, $id)
    {
        $order = Order::with([
            'customer.user',
            'address',
            'products'
        ])->find($id);
        $productsCount = $order->products->count();
        $totalAmount = $order->products->sum('price');
        $newData = new oredrResource($order);
        $new = ProductResource::collection($order->products);
        return response()->json([
            'status' => true,
            'message' => 'OK',
            'data' => [
                'productsCount' => $productsCount,
                'totalAmount' => $totalAmount,
                'data' => $newData,
                'product' => $new,
            ]
        ]);
    }
    function update(UpdateOrderRequest $request, $id)
    {
        $data = $request->validated();
        $object = Order::find($id);
        $object->update($data);
        return response()->json([
            'status' => true,
            'message' => 'OK',
            'data' => $object
        ]);
    }
    function delete(Request $request, $id)
    {
        $object = Order::find($id);
        $object->delete();
        return response()->json([
            'status' => true,
            'message' => 'OK'
        ]);
    }
    function Request_status_changed(Request $request, $id)
    {
        $data = $request->validate([
            'status_of_order' => 'required|in:Delivered,Accepted,Rejected',
        ]);
        $order = Order::with('customer.user')->find($id);
        $admin = Admin::where('user_id', auth()->user()->id)->first();
        $adminUser = User::where('id', $admin['user_id'])->first();
        $user = $order->customer->user;
        if ($order->status_of_order == 'wait' && $data['status_of_order'] == 'Accepted') {
            $user->wallet -= $order->totalAmount;
            $user->panding_wallet -= $order->totalAmount;
            $user->save();
            $order->status_of_order = 'Accepted';
            $adminUser->wallet += $order->totalAmount;
            $adminUser->save();
        }
        $order->update($data);
        return response()->json([
            'status' => true,
            'message' => 'OK',
            'data' => $data
        ]);
    }
    function paymentCallback(request $request)
    {
        $token = $request->get('token');
        $data = JWT::decode($token, new Key(env('ZAIN_CASH_Merchant_Secret'), 'HS256'));
        if ($data->status == "sucsses") {
            Order::where('id', $data->orderid)->update([
                'status' => 'paid'
            ]);
            return response()->json([
                'status' => true,
                'message' => 'ok'
            ]);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'someting went wrong' . $data->msg
            ]);
        }
    }
}
