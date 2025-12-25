<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'wallet',
        'age',
        
    ];
    function user(){
        return $this->belongsTo(User::class,'user_id');
    }
    function address(){
        return $this->hasMany(Address::class,'cuforeignKey: stomer_id');
    }

    function admin(){
        return $this->hasMany(Admin::class,'custoforeignKey: mer_id');
    }
    function order(){
        return $this->hasMany(Order::class,'customer_id');
    }
    function evaluate(){
        return $this->hasMany(Evaluate::class,'evaluate_id');
    }
    function favorite(){
        return $this->hasMany(Favorite::class, 'customer_id');
    }
    function productorder(){
        return $this->hasMany(ProductOrder::class,'productorder_id');
    }
    public function products()
    {
        return $this->belongsToMany(Product::class, 'favtable', 'customer_id', 'product_id');
    }


    
}
