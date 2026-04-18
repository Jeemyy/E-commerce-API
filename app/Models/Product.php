<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id','vendor_id','name','slug','short_description','description',
        'sku','price','compare_price','stock','rating','reviews_count','is_active','is_featured',
    ];
    protected $casts = [
        'price'        => 'decimal:2',
        'compare_price'=> 'decimal:2',
        'rating'       => 'decimal:2',
        'is_active'    => 'boolean',
        'is_featured'  => 'boolean',
    ];

    public function category(): BelongsTo { return $this->belongsTo(Category::class); }
    public function vendor(): BelongsTo   { return $this->belongsTo(User::class, 'vendor_id'); }
    public function images(): HasMany     { return $this->hasMany(ProductImage::class)->orderBy('position'); }
    public function variants(): HasMany   { return $this->hasMany(ProductVariant::class); }
}
