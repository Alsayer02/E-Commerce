<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return
            [
                'product_id' => $this->id,
                'name' => $this->name,
                'description' => $this->description,
                'price' => $this->price,
                'discount_value' => $this->discount_value,
                'discount_type' => $this->discount_type,
                'price_after_discount' => $this->priceAfterDiscount(),
                'brand' =>
                [
                    'id' => $this->brand_id,
                    'name' => $this->brand->name
                ],
                'category' =>
                [
                    'id' => $this->category_id,
                    'name' => $this->category->name
                ]
            ];
    }
}
