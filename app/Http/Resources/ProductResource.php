<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'                => $this->id,
            'name'              => $this->name,
            'slug'              => $this->slug,
            'sku'               => $this->sku,
            'short_description' => $this->short_description,
            'description'       => $this->description,
            'price'             => (float) $this->price,
            'compare_price'     => $this->compare_price ? (float) $this->compare_price : null,
            'stock'             => $this->stock,
            'rating'            => (float) $this->rating,
            'reviews_count'     => $this->reviews_count,
            'is_active'         => $this->is_active,
            'is_featured'       => $this->is_featured,
            'category'          => $this->whenLoaded('category', fn () => [
                'id'   => $this->category?->id,
                'name' => $this->category?->name,
                'slug' => $this->category?->slug,
            ]),
            'images'   => $this->whenLoaded('images', fn () => $this->images->map(fn ($i) => [
                'id' => $i->id, 'url' => $i->url, 'alt' => $i->alt, 'position' => $i->position,
            ])),
            'variants' => $this->whenLoaded('variants', fn () => $this->variants->map(fn ($v) => [
                'id' => $v->id, 'name' => $v->name, 'sku' => $v->sku,
                'price' => $v->price ? (float) $v->price : null,
                'stock' => $v->stock, 'attributes' => $v->attributes,
            ])),
        ];
    }
}
