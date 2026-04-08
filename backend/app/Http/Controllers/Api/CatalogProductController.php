<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CatalogProductController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $products = Product::query()
            ->with(['brand', 'category', 'variants'])
            ->when($request->string('category')->isNotEmpty(), function ($query) use ($request): void {
                $query->whereHas('category', function ($categoryQuery) use ($request): void {
                    $categoryQuery->where('slug', $request->string('category')->value());
                });
            })
            ->when($request->string('brand')->isNotEmpty(), function ($query) use ($request): void {
                $query->whereHas('brand', function ($brandQuery) use ($request): void {
                    $brandQuery->where('slug', $request->string('brand')->value());
                });
            })
            ->when($request->boolean('featured'), fn ($query) => $query->where('is_featured', true))
            ->where('is_available', true)
            ->orderByDesc('is_featured')
            ->orderBy('name')
            ->paginate(12);

        return ProductResource::collection($products);
    }

    public function show(Product $product): ProductResource
    {
        $product->load(['brand', 'category.parent', 'category.children', 'variants']);

        return new ProductResource($product);
    }
}