<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\AddCartItemRequest;
use App\Http\Requests\Api\UpdateCartItemRequest;
use App\Http\Resources\CartResource;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request): CartResource
    {
        $cart = $this->resolveCart($request)->load(['items.product.brand', 'items.product.category', 'items.variant']);

        return new CartResource($cart);
    }

    public function store(AddCartItemRequest $request): CartResource
    {
        $cart = $this->resolveCart($request);
        $product = Product::query()->findOrFail($request->integer('product_id'));
        $variant = $request->filled('product_variant_id')
            ? ProductVariant::query()->where('product_id', $product->id)->findOrFail($request->integer('product_variant_id'))
            : null;

        $item = CartItem::query()->firstOrNew([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'product_variant_id' => $variant?->id,
        ]);

        $item->quantity = ($item->exists ? $item->quantity : 0) + $request->integer('quantity');
        $item->unit_price = $variant?->price ?? $product->base_price;
        $item->save();

        return new CartResource($cart->fresh()->load(['items.product.brand', 'items.product.category', 'items.variant']));
    }

    public function update(UpdateCartItemRequest $request, CartItem $item): CartResource
    {
        abort_unless($item->cart->user_id === $request->user()->id, 403);

        $item->update([
            'quantity' => $request->integer('quantity'),
        ]);

        return new CartResource($item->cart->fresh()->load(['items.product.brand', 'items.product.category', 'items.variant']));
    }

    public function destroy(Request $request, CartItem $item): JsonResponse
    {
        abort_unless($item->cart->user_id === $request->user()->id, 403);

        $item->delete();

        return response()->json(['message' => 'Cart item removed.']);
    }

    protected function resolveCart(Request $request): Cart
    {
        return Cart::query()->firstOrCreate(
            ['user_id' => $request->user()->id],
            ['currency' => 'USD'],
        );
    }
}