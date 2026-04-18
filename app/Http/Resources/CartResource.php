<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CartResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'    => $this->id,
            'items' => $this->items->map(fn ($i) => [
                'id'         => $i->id,
                'product_id' => $i->product_id,
                'variant_id' => $i->variant_id,
                'name'       => $i->product?->name,
                'image'      => $i->product?->images->first()?->url,
                'quantity'   => $i->quantity,
                'unit_price' => (float) $i->unit_price,
                'line_total' => (float) $i->unit_price * $i->quantity,
            ]),
            'subtotal' => $this->subtotal(),
        ];
    }
}
