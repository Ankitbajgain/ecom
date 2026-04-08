<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreWishlistItemRequest;
use App\Http\Resources\WishlistResource;
use App\Models\Product;
use App\Models\Wishlist;
use App\Models\WishlistItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index(Request $request): WishlistResource
    {
        $wishlist = $this->resolveWishlist($request)->load(['items.product.brand', 'items.product.category', 'items.product.variants']);

        return new WishlistResource($wishlist);
    }

    public function store(StoreWishlistItemRequest $request): WishlistResource
    {
        $wishlist = $this->resolveWishlist($request);
        $product = Product::query()->findOrFail($request->integer('product_id'));

        WishlistItem::query()->firstOrCreate([
            'wishlist_id' => $wishlist->id,
            'product_id' => $product->id,
        ]);

        return new WishlistResource($wishlist->fresh()->load(['items.product.brand', 'items.product.category', 'items.product.variants']));
    }

    public function destroy(Request $request, WishlistItem $item): JsonResponse
    {
        abort_unless($item->wishlist->user_id === $request->user()->id, 403);

        $item->delete();

        return response()->json(['message' => 'Wishlist item removed.']);
    }

    protected function resolveWishlist(Request $request): Wishlist
    {
        return Wishlist::query()->firstOrCreate(
            ['user_id' => $request->user()->id],
            ['share_token' => str()->random(32)],
        );
    }
}