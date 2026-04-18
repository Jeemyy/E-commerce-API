<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index(Request $request)
    {
        $items = $request->user()->wishlist()->with('product.images')->get()
            ->map(fn ($w) => $w->product);
        return $this->success($items);
    }

    public function store(Request $request)
    {
        $data = $request->validate(['product_id' => ['required','exists:products,id']]);
        Wishlist::firstOrCreate([
            'user_id'    => $request->user()->id,
            'product_id' => $data['product_id'],
        ]);
        return $this->success(null, 'Added to wishlist', 201);
    }

    public function destroy(Request $request, Product $product)
    {
        $request->user()->wishlist()->where('product_id', $product->id)->delete();
        return $this->success(null, 'Removed from wishlist');
    }
}
