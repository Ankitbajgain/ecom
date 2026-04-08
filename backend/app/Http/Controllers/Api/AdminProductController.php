<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreAdminProductRequest;
use App\Http\Requests\Api\UpdateAdminProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminProductController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        abort_unless($request->user()?->isStaff(), 403);

        $products = Product::query()
            ->with(['brand', 'category', 'variants'])
            ->orderByDesc('created_at')
            ->paginate(20);

        return ProductResource::collection($products);
    }

    public function store(StoreAdminProductRequest $request): ProductResource
    {
        abort_unless($request->user()?->isStaff(), 403);

        $product = Product::create($this->payload($request, $request->validated()));

        return new ProductResource($product->load(['brand', 'category', 'variants']));
    }

    public function update(UpdateAdminProductRequest $request, Product $product): ProductResource
    {
        abort_unless($request->user()?->isStaff(), 403);

        $product->update($this->payload($request, $request->validated(), $product));

        return new ProductResource($product->fresh()->load(['brand', 'category', 'variants']));
    }

    public function destroy(Request $request, Product $product): JsonResponse
    {
        abort_unless($request->user()?->isStaff(), 403);

        if ($product->image_path) {
            Storage::disk('public')->delete($product->image_path);
        }

        $product->delete();

        return response()->json(['message' => 'Product deleted successfully.']);
    }

    private function payload(Request $request, array $validated, ?Product $product = null): array
    {
        unset($validated['image']);
        $slugSource = $validated['slug'] ?: $validated['name'];
        $validated['slug'] = $this->uniqueSlug($slugSource, $product?->id);
        $validated['currency'] = strtoupper($validated['currency'] ?? 'USD');
        $validated['is_available'] = (bool) ($validated['is_available'] ?? false);
        $validated['is_featured'] = (bool) ($validated['is_featured'] ?? false);
        $validated['rating'] = $validated['rating'] ?? 0;
        $validated['review_count'] = $validated['review_count'] ?? 0;

        if ($request->hasFile('image')) {
            if ($product?->image_path) {
                Storage::disk('public')->delete($product->image_path);
            }

            $validated['image_path'] = $request->file('image')->store('products', 'public');
        }

        return $validated;
    }

    private function uniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($source) ?: Str::random(8);
        $slug = $baseSlug;
        $suffix = 2;

        while (Product::query()
            ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
            ->where('slug', $slug)
            ->exists()) {
            $slug = "{$baseSlug}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }
}