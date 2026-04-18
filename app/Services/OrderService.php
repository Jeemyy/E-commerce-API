<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\Address;
use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ShippingMethod;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderService
{
    public function __construct(
        protected CouponService $coupons,
    ) {}

    public function createFromCart(
        User $user,
        Cart $cart,
        Address $address,
        ?ShippingMethod $shippingMethod = null,
        ?string $couponCode = null,
        ?string $notes = null,
    ): Order {
        if ($cart->items->isEmpty()) {
            abort(422, 'Cart is empty');
        }

        return DB::transaction(function () use ($user, $cart, $address, $shippingMethod, $couponCode, $notes) {
            $subtotal = (float) $cart->subtotal();
            $discount = 0.0;
            $coupon   = null;

            if ($couponCode) {
                $coupon   = $this->coupons->validateForUser($couponCode, $user, $subtotal);
                $discount = $coupon->discountFor($subtotal);
            }
            $shippingCost = $shippingMethod ? $shippingMethod->calculateCost($subtotal) : 0.0;
            $tax   = 0.0;
            $total = max(0, $subtotal - $discount + $shippingCost + $tax);

            $order = Order::create([
                'order_number'              => 'ORD-' . strtoupper(Str::random(10)),
                'user_id'                   => $user->id,
                'address_id'                => $address->id,
                'shipping_method_id'        => $shippingMethod?->id,
                'coupon_id'                 => $coupon?->id,
                'status'                    => OrderStatus::Pending,
                'subtotal'                  => $subtotal,
                'discount'                  => $discount,
                'shipping_cost'             => $shippingCost,
                'tax'                       => $tax,
                'total'                     => $total,
                'shipping_address_snapshot' => $address->toArray(),
                'notes'                     => $notes,
                'placed_at'                 => now(),
            ]);

            foreach ($cart->items as $item) {
                $product = $item->product;
                OrderItem::create([
                    'order_id'     => $order->id,
                    'product_id'   => $product?->id,
                    'variant_id'   => $item->variant_id,
                    'product_name' => $product?->name ?? 'Unknown',
                    'product_sku'  => $product?->sku ?? '',
                    'quantity'     => $item->quantity,
                    'unit_price'   => $item->unit_price,
                    'line_total'   => $item->unit_price * $item->quantity,
                ]);
                if ($product) {
                    $product->decrement('stock', $item->quantity);
                }
            }

            if ($coupon) {
                $this->coupons->recordUsage($coupon, $user);
            }

            $cart->items()->delete();

            return $order->load('items');
        });
    }

    public function updateStatus(Order $order, OrderStatus $status): Order
    {
        $order->status = $status;
        match ($status) {
            OrderStatus::Shipped   => $order->shipped_at   = now(),
            OrderStatus::Delivered => $order->delivered_at = now(),
            OrderStatus::Cancelled => $order->cancelled_at = now(),
            default                => null,
        };
        $order->save();
        return $order;
    }

    public function cancel(Order $order): Order
    {
        if (in_array($order->status, [OrderStatus::Shipped, OrderStatus::Delivered, OrderStatus::Cancelled], true)) {
            abort(422, 'Order cannot be cancelled in its current state');
        }
        DB::transaction(function () use ($order) {
            foreach ($order->items as $item) {
                if ($item->product_id) {
                    Product::where('id', $item->product_id)->increment('stock', $item->quantity);
                }
            }
            $this->updateStatus($order, OrderStatus::Cancelled);
        });
        return $order->fresh('items');
    }

    public function buildInvoice(Order $order): array
    {
        $order->loadMissing(['items','user','address','shippingMethod','payment','coupon']);
        return [
            'invoice_number' => 'INV-' . $order->order_number,
            'issued_at'      => $order->placed_at?->toIso8601String() ?? $order->created_at->toIso8601String(),
            'order' => [
                'number' => $order->order_number,
                'status' => $order->status->value,
            ],
            'customer' => [
                'name'  => $order->user->name,
                'email' => $order->user->email,
            ],
            'shipping_address' => $order->shipping_address_snapshot,
            'shipping_method'  => $order->shippingMethod?->only(['name','code','estimated_days']),
            'items' => $order->items->map(fn ($i) => [
                'name'      => $i->product_name,
                'sku'       => $i->product_sku,
                'quantity'  => $i->quantity,
                'unit_price'=> (float) $i->unit_price,
                'line_total'=> (float) $i->line_total,
            ]),
            'totals' => [
                'subtotal'      => (float) $order->subtotal,
                'discount'      => (float) $order->discount,
                'shipping_cost' => (float) $order->shipping_cost,
                'tax'           => (float) $order->tax,
                'total'         => (float) $order->total,
            ],
            'coupon'  => $order->coupon?->only(['code','type','value']),
            'payment' => $order->payment ? [
                'gateway'        => $order->payment->gateway,
                'transaction_id' => $order->payment->transaction_id,
                'status'         => $order->payment->status->value,
                'amount'         => (float) $order->payment->amount,
                'currency'       => $order->payment->currency,
            ] : null,
        ];
    }
}
