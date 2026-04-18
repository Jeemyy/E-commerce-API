<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\StoreProductRequest;
use App\Http\Requests\Product\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct(protected ProductRepositoryInterface $repo) {}

    public function index(Request $request)
    {
        $perPage  = (int) $request->query('per_page', 15);
        $paginator = $this->repo->search($request->only([
            'search','category','min_price','max_price','min_rating','sort','vendor_id',
        ]), $perPage);

        return response()->json([
            'success' => true,
            'message' => 'OK',
            'data'    => ProductResource::collection($paginator)->response()->getData(true),
        ]);
    }

    public function show(int $id)
    {
        return $this->success(new ProductResource($this->repo->findById($id)));
    }

    public function store(StoreProductRequest $request)
    {
        $data = $request->validated();
        $images   = $data['images']   ?? [];
        $variants = $data['variants'] ?? [];
        unset($data['images'], $data['variants']);

        $data['vendor_id'] = $request->user()->isVendor() ? $request->user()->id : ($data['vendor_id'] ?? null);
        $product = $this->repo->create($data);

        foreach ($images as $i => $img) {
            $product->images()->create([
                'url' => $img['url'], 'alt' => $img['alt'] ?? null, 'position' => $i,
            ]);
        }
        foreach ($variants as $v) {
            $product->variants()->create($v);
        }

        return $this->success(new ProductResource($product->fresh(['category','images','variants'])), 'Product created', 201);
    }

    public function update(UpdateProductRequest $request, int $product)
    {
        $existing = Product::findOrFail($product);
        if ($request->user()->isVendor() && $existing->vendor_id !== $request->user()->id) {
            abort(403, 'You can only update your own products');
        }
        $updated = $this->repo->update($product, $request->validated());
        return $this->success(new ProductResource($updated), 'Product updated');
    }

    public function destroy(Request $request, int $product)
    {
        $existing = Product::findOrFail($product);
        if ($request->user()->isVendor() && $existing->vendor_id !== $request->user()->id) {
            abort(403);
        }
        $this->repo->delete($product);
        return $this->success(null, 'Product deleted');
    }
}
