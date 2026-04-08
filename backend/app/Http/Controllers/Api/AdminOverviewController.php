<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\WishlistItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminOverviewController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        abort_unless($request->user()?->isStaff(), 403);

        $activeProducts = Product::query()->where('is_available', true)->count();
        $lowStockCount = Product::query()->where('stock_quantity', '<=', 10)->count();
        $openOrders = Order::query()->whereIn('status', ['pending', 'processing'])->count();
        $wishlistDemand = WishlistItem::query()->count();

        return response()->json([
            'metrics' => [
                [
                    'label' => 'Active products',
                    'value' => (string) $activeProducts,
                    'detail' => 'Products currently visible to customers.',
                ],
                [
                    'label' => 'Low stock alerts',
                    'value' => (string) $lowStockCount,
                    'detail' => 'Products with stock quantity at or below 10.',
                ],
                [
                    'label' => 'Open orders',
                    'value' => (string) $openOrders,
                    'detail' => 'Orders awaiting fulfillment action.',
                ],
                [
                    'label' => 'Wishlist demand',
                    'value' => (string) $wishlistDemand,
                    'detail' => 'Wishlist entries currently saved by customers.',
                ],
            ],
        ]);
    }
}