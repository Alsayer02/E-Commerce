<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductOederResource extends JsonResource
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
            'prduct' => 
            [
                'order_id' => $this->id,
                'customer_id' => $this->order->customer_id,
                'addres_id' => $this->order->adders_id,
                'status_of_order' => $this->Order->status_of_order,
                'ُEvaluate' => $this->Order->Evaluate
            ],
        ];
    }
}
