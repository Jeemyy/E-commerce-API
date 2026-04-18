<?php

namespace App\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        $u = $this->user();
        return $u && ($u->isAdmin() || $u->isVendor());
    }

    public function rules(): array
    {
        return [
            'category_id'       => ['nullable','exists:categories,id'],
            'name'              => ['required','string','max:255'],
            'slug'              => ['required','string','max:255','unique:products,slug'],
            'short_description' => ['nullable','string','max:500'],
            'description'       => ['nullable','string'],
            'sku'               => ['required','string','max:100','unique:products,sku'],
            'price'             => ['required','numeric','min:0'],
            'compare_price'     => ['nullable','numeric','min:0'],
            'stock'             => ['required','integer','min:0'],
            'is_active'         => ['boolean'],
            'is_featured'       => ['boolean'],
            'images'            => ['nullable','array'],
            'images.*.url'      => ['required_with:images','string'],
            'images.*.alt'      => ['nullable','string'],
            'variants'          => ['nullable','array'],
            'variants.*.name'   => ['required_with:variants','string'],
            'variants.*.sku'    => ['required_with:variants','string'],
            'variants.*.price'  => ['nullable','numeric','min:0'],
            'variants.*.stock'  => ['required_with:variants','integer','min:0'],
            'variants.*.attributes' => ['nullable','array'],
        ];
    }
}
