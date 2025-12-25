<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;
    protected $fillable = [
        'customer_id',
        'adders_id',
        'status_of_order',
        'totalAmount'
    ];
    function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }
    function address()
    {
        return $this->belongsTo(Address::class, 'adders_id');
    }
    public function products()
    {
        return $this->belongsToMany(Product::class, 'product_orders', 'odred_id', 'product_id');
    }
}
