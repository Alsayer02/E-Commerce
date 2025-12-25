<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use function PHPUnit\Framework\returnSelf;

class Product extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'description',
        'price',
        'discount_type',
        'discount_value',
        'brand_id',
        'category_id',
    ];
    function brand()
    {
        return $this->belongsTo(Brand::class, 'brand_id');
    }
    function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
    function priceAfterDiscount()
    {
        if (!$this->discount_value || !$this->discount_type) return null;
        switch ($this->discount_type) {
            case 'percentage':
                return round($this->price - ($this->price * $this->discount_value) / 100, 2);
                break;
            case 'constant':
                return max($this->price - $this->discount_value, 0);
                break;
            case 'assign':
                return $this->discount_value;
        }
    }
    function evaluate()
    {
        return $this->hasMany(Evaluate::class, 'product_id');
    }
    function favorite()
    {
        return $this->hasMany(Favorite::class, 'product_id');
    }
    public function orders()
    {
        return $this->belongsToMany(Order::class, 'product_orders', 'product_id', 'odred_id');
    }
    public function customers()
    {
        return $this->belongsToMany(Customer::class, 'favorites', 'product_id', 'customer_id');
    }
}
