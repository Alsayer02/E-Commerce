<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductOrder extends Model
{
    use HasFactory;
    
    protected $fillable=
    [
        'odred_id',
        'product_id',
    ];
    function order(){
        return $this->belongsTo(Order::class,'odred_id');
    }
    function product(){
        return $this->belongsTo(Product::class,'product_id');
    }
}
