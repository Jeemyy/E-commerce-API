<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Coupon\ApplyCouponRequest;
use App\Http\Requests\Coupon\StoreCouponRequest;
use App\Models\Coupon;
use App\Services\CartService;
use App\Services\CouponService;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function __construct(
        protected CouponService $service,
        protected CartService $carts,
    ) {}

    public function apply(ApplyCouponRequest $request)
    {
        $cart = $this->carts->getOrCreateCart($request->user());
        $cart->load('items');
        $subtotal = $cart->subtotal();
        $coupon = $this->service->validateForUser($request->code, $request->user(), $subtotal);
        $discount = $coupon->discountFor($subtotal);
        return $this->success([
            'coupon'   => $coupon->only(['code','type','value']),
            'subtotal' => $subtotal,
            'discount' => $discount,
            'total'    => max(0, $subtotal - $discount),
        ], 'Coupon valid');
    }

    // Admin
    public function index()       { return $this->success(Coupon::latest()->paginate(20)); }
    public function show(Coupon $coupon) { return $this->success($coupon); }

    public function store(StoreCouponRequest $request)
    {
        return $this->success(Coupon::create($request->validated()), 'Coupon created', 201);
    }

    public function update(Request $request, Coupon $coupon)
    {
        $data = $request->validate([
            'type'                  => ['sometimes','in:percent,fixed'],
            'value'                 => ['sometimes','numeric','min:0'],
            'min_subtotal'          => ['nullable','numeric','min:0'],
            'usage_limit_per_user'  => ['nullable','integer','min:1'],
            'total_usage_limit'     => ['nullable','integer','min:1'],
            'starts_at'             => ['nullable','date'],
            'expires_at'            => ['nullable','date'],
            'is_active'             => ['boolean'],
        ]);
        $coupon->update($data);
        return $this->success($coupon, 'Coupon updated');
    }

    public function destroy(Coupon $coupon)
    {
        $coupon->delete();
        return $this->success(null, 'Coupon deleted');
    }
}
