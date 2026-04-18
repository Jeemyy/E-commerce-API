<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CartService
{
    public function getOrCreateCart(?User $user, ?string $sessionId = null): Cart
    {
        if ($user) {
            return Cart::firstOrCreate(['user_id' => $user->id]);
        }
        return Cart::firstOrCreate(['session_id' => $sessionId]);
    }

    public function addItem(Cart $cart, int $productId, int $quantity, ?int $variantId = null): CartItem
    {
        return DB::transaction(function () use ($cart, $productId, $quantity, $variantId) {
            $product = Product::where('is_active', true)->findOrFail($productId);
            $price = $product->price;
            $stock = $product->stock;

            if ($variantId) {
                $variant = ProductVariant::where('product_id', $product->id)->findOrFail($variantId);
                $price   = $variant->price ?? $price;
                $stock   = $variant->stock;
            }
            if ($quantity > $stock) {
                abort(422, 'Requested quantity exceeds stock');
            }

            $item = CartItem::firstOrNew([
                'cart_id'    => $cart->id,
                'product_id' => $product->id,
                'variant_id' => $variantId,
            ]);
            $item->quantity   = ($item->exists ? $item->quantity : 0) + $quantity;
            $item->unit_price = $price;
            $item->save();
            return $item;
        });
    }

    public function updateItem(CartItem $item, int $quantity): CartItem
    {
        if ($quantity <= 0) { $item->delete(); return $item; }
        $item->update(['quantity' => $quantity]);
        return $item;
    }

    public function removeItem(CartItem $item): void { $item->delete(); }
    public function clear(Cart $cart): void          { $cart->items()->delete(); }
}
