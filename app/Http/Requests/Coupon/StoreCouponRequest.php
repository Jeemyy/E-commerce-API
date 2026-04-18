<?php

namespace App\Http\Requests\Coupon;

use Illuminate\Foundation\Http\FormRequest;

class StoreCouponRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()?->isAdmin() === true; }
    public function rules(): array
    {
        return [
            'code'                  => ['required','string','max:50','unique:coupons,code'],
            'type'                  => ['required','in:percent,fixed'],
            'value'                 => ['required','numeric','min:0'],
            'min_subtotal'          => ['nullable','numeric','min:0'],
            'usage_limit_per_user'  => ['nullable','integer','min:1'],
            'total_usage_limit'     => ['nullable','integer','min:1'],
            'starts_at'             => ['nullable','date'],
            'expires_at'            => ['nullable','date','after_or_equal:starts_at'],
            'is_active'             => ['boolean'],
        ];
    }
}
