<?php

namespace App\Http\Requests\Order;

use Illuminate\Foundation\Http\FormRequest;

class CreateOrderRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array
    {
        return [
            'address_id'         => ['required','exists:addresses,id'],
            'shipping_method_id' => ['nullable','exists:shipping_methods,id'],
            'coupon_code'        => ['nullable','string'],
            'notes'              => ['nullable','string','max:1000'],
        ];
    }
}
