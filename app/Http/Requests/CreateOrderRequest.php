<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return
            [
                // 'customer_id'  => 'required|exists:customers,id',
                'adders_id' => 'required|exists:addresses,id',
                // 'status_of_order' => 'in:Delivered,Accepted,Rejected,wait',//del
                // 'Evaluate' => 'string',
                // 'product' => 'required|array',
                'product' => 'required|array',
            // 'product.*.prodcut_id' => 'required|exists:products,id'
            'product.*.product_id' => 'required|exists:products,id',
                // 'product.*.product_id' => 'required|exists:products,id'
            ];
    }
}
