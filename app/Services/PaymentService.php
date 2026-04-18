<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Str;

class PaymentService
{
    /**
     * Mock payment gateway. Replace with Stripe/PayPal in production.
     * Returns a Payment with status = succeeded for amounts > 0.
     */
    public function processMock(Order $order, string $gateway = 'mock'): Payment
    {
        $payment = Payment::create([
            'order_id'       => $order->id,
            'gateway'        => $gateway,
            'transaction_id' => strtoupper($gateway) . '-' . Str::upper(Str::random(16)),
            'status'         => $order->total > 0 ? PaymentStatus::Succeeded : PaymentStatus::Failed,
            'amount'         => $order->total,
            'currency'       => 'USD',
            'payload'        => ['note' => 'Mock payment processed'],
        ]);

        if ($payment->status === PaymentStatus::Succeeded) {
            $order->update(['status' => OrderStatus::Processing]);
        }
        return $payment;
    }

    public function markFromWebhook(string $transactionId, PaymentStatus $status, array $payload = []): ?Payment
    {
        $payment = Payment::where('transaction_id', $transactionId)->first();
        if (! $payment) return null;
        $payment->update(['status' => $status, 'payload' => $payload]);
        if ($status === PaymentStatus::Succeeded) {
            $payment->order->update(['status' => OrderStatus::Processing]);
        }
        return $payment;
    }
}
