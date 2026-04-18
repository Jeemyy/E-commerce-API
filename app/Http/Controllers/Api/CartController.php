<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cart\AddToCartRequest;
use App\Http\Requests\Cart\UpdateCartItemRequest;
use App\Http\Resources\CartResource;
use App\Models\CartItem;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(protected CartService $service) {}

    public function show(Request $request)
    {
        $cart = $this->service->getOrCreateCart($request->user(), $request->session()->getId());
        $cart->load('items.product.images', 'items.variant');
        return $this->success(new CartResource($cart));
    }

    public function add(AddToCartRequest $request)
    {
        $cart = $this->service->getOrCreateCart($request->user(), $request->session()->getId());
        $this->service->addItem($cart, $request->product_id, $request->quantity, $request->variant_id);
        $cart->load('items.product.images', 'items.variant');
        return $this->success(new CartResource($cart), 'Item added to cart', 201);
    }

    public function update(UpdateCartItemRequest $request, CartItem $item)
    {
        $this->authorizeItem($request, $item);
        $this->service->updateItem($item, $request->quantity);
        $cart = $item->cart->fresh('items.product.images');
        return $this->success(new CartResource($cart), 'Cart updated');
    }

    public function remove(Request $request, CartItem $item)
    {
        $this->authorizeItem($request, $item);
        $cart = $item->cart;
        $this->service->removeItem($item);
        return $this->success(new CartResource($cart->fresh('items.product.images')), 'Item removed');
    }

    public function clear(Request $request)
    {
        $cart = $this->service->getOrCreateCart($request->user(), $request->session()->getId());
        $this->service->clear($cart);
        return $this->success(new CartResource($cart->fresh('items')), 'Cart cleared');
    }

    private function authorizeItem(Request $request, CartItem $item): void
    {
        $cart = $item->cart;
        $isOwner = $request->user()
            ? $cart->user_id === $request->user()->id
            : $cart->session_id === $request->session()->getId();
        abort_unless($isOwner, 403);
    }
}
