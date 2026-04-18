<?php

namespace App\Http\Controllers\Api;

use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\PaymentService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct(protected PaymentService $service) {}

    public function checkout(Request $request)
    {
        $data = $request->validate([
            'order_id' => ['required','exists:orders,id'],
            'gateway'  => ['nullable','in:mock,stripe,paypal'],
        ]);
        $order = Order::findOrFail($data['order_id']);
        abort_unless($order->user_id === $request->user()->id, 403);
        $payment = $this->service->processMock($order, $data['gateway'] ?? 'mock');
        return $this->success($payment, 'Payment processed', 201);
    }

    public function webhook(Request $request)
    {
        $data = $request->validate([
            'transaction_id' => ['required','string'],
            'status'         => ['required','in:pending,succeeded,failed,refunded'],
        ]);
        $payment = $this->service->markFromWebhook(
            $data['transaction_id'],
            PaymentStatus::from($data['status']),
            $request->all(),
        );
        return $payment
            ? $this->success($payment, 'Webhook processed')
            : $this->error('Transaction not found', 404);
    }
}
