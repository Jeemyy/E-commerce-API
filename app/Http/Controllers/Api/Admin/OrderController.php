<?php

namespace App\Http\Controllers\Api\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(protected OrderService $service) {}

    public function index(Request $request)
    {
        $q = Order::with('user:id,name,email','items');
        if ($status = $request->query('status')) $q->where('status', $status);
        return response()->json([
            'success' => true,
            'message' => 'OK',
            'data'    => OrderResource::collection($q->latest()->paginate(20))->response()->getData(true),
        ]);
    }

    public function show(Order $order)
    {
        return $this->success(new OrderResource($order->load('items','user','payment')));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate(['status' => ['required','in:pending,processing,shipped,delivered,cancelled']]);
        $order = $this->service->updateStatus($order, OrderStatus::from($data['status']));
        return $this->success(new OrderResource($order), 'Status updated');
    }
}
