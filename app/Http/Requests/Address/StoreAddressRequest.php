<?php

namespace App\Http\Requests\Address;

use Illuminate\Foundation\Http\FormRequest;

class StoreAddressRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array
    {
        return [
            'label'       => ['nullable','string','max:50'],
            'full_name'   => ['required','string','max:255'],
            'phone'       => ['required','string','max:30'],
            'line1'       => ['required','string','max:255'],
            'line2'       => ['nullable','string','max:255'],
            'city'        => ['required','string','max:120'],
            'state'       => ['nullable','string','max:120'],
            'postal_code' => ['required','string','max:20'],
            'country'     => ['required','string','max:120'],
            'is_default'  => ['boolean'],
        ];
    }
}
