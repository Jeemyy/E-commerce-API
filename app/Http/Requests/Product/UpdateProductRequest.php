<?php

namespace App\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        $u = $this->user();
        return $u && ($u->isAdmin() || $u->isVendor());
    }
    public function rules(): array
    {
        $id = $this->route('product');
        return [
            'category_id'       => ['nullable','exists:categories,id'],
            'name'              => ['sometimes','string','max:255'],
            'slug'              => ['sometimes','string','max:255', Rule::unique('products','slug')->ignore($id)],
            'short_description' => ['nullable','string','max:500'],
            'description'       => ['nullable','string'],
            'sku'               => ['sometimes','string','max:100', Rule::unique('products','sku')->ignore($id)],
            'price'             => ['sometimes','numeric','min:0'],
            'compare_price'     => ['nullable','numeric','min:0'],
            'stock'             => ['sometimes','integer','min:0'],
            'is_active'         => ['boolean'],
            'is_featured'       => ['boolean'],
        ];
    }
}
