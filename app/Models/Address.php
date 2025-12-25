<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    use HasFactory;
    protected $fillable = [
        'customer_id',
        'address'
    ];
    function customer(){
        return $this->belongsTo(Customer::class,'customer_id');
    }
    function order(){
        return $this->hasMany(Order::class,'order_id');
    }
}
