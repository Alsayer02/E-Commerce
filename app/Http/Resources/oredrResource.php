<?php

namespace App\Http\Resources;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class oredrResource extends JsonResource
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
                'id' => $this->id,
                'status_of_order' => $this->status_of_order,
                'Evaluate' => $this->Evaluate,
                'customer' => 
                [
                    'customer_id' => $this->customer->id,
                    'name' => $this->customer->user->name
                ],
                'addres' =>
                [
                    'id' => $this->id,
                    'name' => $this->address->address
                ]
            ];
    }
}
