<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ShippingMethod;
use Illuminate\Http\Request;

class ShippingMethodController extends Controller
{
    public function index()
    {
        return $this->success(ShippingMethod::where('is_active', true)->get());
    }

    // Admin
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'           => ['required','string','max:255'],
            'code'           => ['required','string','max:50','unique:shipping_methods,code'],
            'cost'           => ['required','numeric','min:0'],
            'free_above'     => ['nullable','numeric','min:0'],
            'estimated_days' => ['nullable','integer','min:0'],
            'is_active'      => ['boolean'],
        ]);
        return $this->success(ShippingMethod::create($data), 'Shipping method created', 201);
    }

    public function update(Request $request, ShippingMethod $shipping_method)
    {
        $data = $request->validate([
            'name'           => ['sometimes','string','max:255'],
            'cost'           => ['sometimes','numeric','min:0'],
            'free_above'     => ['nullable','numeric','min:0'],
            'estimated_days' => ['nullable','integer','min:0'],
            'is_active'      => ['boolean'],
        ]);
        $shipping_method->update($data);
        return $this->success($shipping_method, 'Updated');
    }

    public function destroy(ShippingMethod $shipping_method)
    {
        $shipping_method->delete();
        return $this->success(null, 'Deleted');
    }
}
