<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Order\CreateOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\Address;
use App\Models\Order;
use App\Models\ShippingMethod;
use App\Services\CartService;
use App\Services\OrderService;
use App\Services\PaymentService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(
        protected OrderService $orders,
        protected CartService $carts,
        protected PaymentService $payments,
    ) {}

    public function index(Request $request)
    {
        $orders = $request->user()->orders()->with('items')->latest()->paginate(15);
        return response()->json([
            'success' => true,
            'message' => 'OK',
            'data'    => OrderResource::collection($orders)->response()->getData(true),
        ]);
    }

    public function show(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id || $request->user()->isAdmin(), 403);
        return $this->success(new OrderResource($order->load('items')));
    }

    public function store(CreateOrderRequest $request)
    {
        $address = Address::where('user_id', $request->user()->id)->findOrFail($request->address_id);
        $shipping = $request->shipping_method_id
            ? ShippingMethod::where('is_active', true)->findOrFail($request->shipping_method_id)
            : null;

        $cart = $this->carts->getOrCreateCart($request->user());
        $cart->load('items.product');

        $order = $this->orders->createFromCart(
            $request->user(),
            $cart,
            $address,
            $shipping,
            $request->coupon_code,
            $request->notes,
        );

        // Auto-process mock payment for demo
        $this->payments->processMock($order);

        return $this->success(new OrderResource($order->fresh('items')), 'Order placed', 201);
    }

    public function cancel(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 403);
        $order = $this->orders->cancel($order);
        return $this->success(new OrderResource($order), 'Order cancelled');
    }

    public function invoice(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id || $request->user()->isAdmin(), 403);
        return $this->success($this->orders->buildInvoice($order));
    }
}
