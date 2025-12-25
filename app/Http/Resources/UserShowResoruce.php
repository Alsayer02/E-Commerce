<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserShowResoruce extends JsonResource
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
                'customer_id' => $this->customer->id,
                'name' => $this->customer->user->name,
                'addres' => $this->address->address,
            ];
    }
}
