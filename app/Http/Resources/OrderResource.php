<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'            => $this->id,
            'order_number'  => $this->order_number,
            'status'        => $this->status->value,
            'subtotal'      => (float) $this->subtotal,
            'discount'      => (float) $this->discount,
            'shipping_cost' => (float) $this->shipping_cost,
            'tax'           => (float) $this->tax,
            'total'         => (float) $this->total,
            'placed_at'     => $this->placed_at,
            'shipped_at'    => $this->shipped_at,
            'delivered_at'  => $this->delivered_at,
            'cancelled_at'  => $this->cancelled_at,
            'items'         => $this->whenLoaded('items', fn () => $this->items->map(fn ($i) => [
                'id'         => $i->id,
                'product_id' => $i->product_id,
                'name'       => $i->product_name,
                'sku'        => $i->product_sku,
                'quantity'   => $i->quantity,
                'unit_price' => (float) $i->unit_price,
                'line_total' => (float) $i->line_total,
            ])),
            'shipping_address' => $this->shipping_address_snapshot,
            'created_at'       => $this->created_at,
        ];
    }
}
