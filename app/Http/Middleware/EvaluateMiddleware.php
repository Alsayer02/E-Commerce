<?php

namespace App\Http\Middleware;

use App\Models\Order;
use App\Models\ProductOrder;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EvaluateMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();
        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'you have to login'
            ]);
        }

        $exists = Order::whereHas('products',function($q) use ($request){
            $q->where('id',$request->get('product_id'));
        })->where('customer_id',$user->id)->exists();       
        /* $order=Order::where('customer_id', auth()->user()->id)->get();
        foreach ($order as $elemnt){
            $idProd=$request->get('product_id');

        //$orderPoduct=ProductOrder::where('odred_id',$elemnt['id'])->where('product_id',$idProd)->exists();
        } 
        */
        if($exists){
            return $next($request);
        }
        return response()->json([
            'status' => false,
            'message' => 'you have to order'
        ]);

        // if ($user->id != 'product_id') {
        //     return response()->json([
        //         'status' => false,
        //         'message' => 'you are not allowed'
        //     ]);
        // }
        
    }
}
