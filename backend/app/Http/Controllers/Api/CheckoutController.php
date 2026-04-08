<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\CreateCheckoutRequest;
use App\Http\Resources\OrderResource;
use App\Models\Cart;
use App\Models\CustomerAddress;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function store(CreateCheckoutRequest $request): JsonResponse
    {
        $user = $request->user();
        $cart = Cart::query()->with(['items.product', 'items.variant'])->where('user_id', $user->id)->firstOrFail();

        abort_if($cart->items->isEmpty(), 422, 'Cart is empty.');

        $order = DB::transaction(function () use ($request, $user, $cart): Order {
            $address = $request->filled('customer_address_id')
                ? CustomerAddress::query()->where('user_id', $user->id)->findOrFail($request->integer('customer_address_id'))
                : CustomerAddress::query()->create([
                    'user_id' => $user->id,
                    ...$request->validated('shipping_address'),
                    'country_code' => strtoupper((string) $request->input('shipping_address.country_code')),
                    'is_default' => (bool) $request->boolean('save_address'),
                ]);

            $subtotal = $cart->items->sum(fn ($item) => $item->quantity * (float) $item->unit_price);
            $shipping = $subtotal >= 200 ? 0.0 : 15.0;
            $tax = round($subtotal * 0.1, 2);
            $total = round($subtotal + $shipping + $tax, 2);

            $order = Order::query()->create([
                'user_id' => $user->id,
                'customer_address_id' => $address->id,
                'order_number' => 'ECOM-'.strtoupper(str()->random(10)),
                'status' => 'pending',
                'currency' => $cart->currency,
                'subtotal_amount' => $subtotal,
                'discount_amount' => 0,
                'shipping_amount' => $shipping,
                'tax_amount' => $tax,
                'total_amount' => $total,
                'notes' => $request->string('notes')->value(),
            ]);

            foreach ($cart->items as $item) {
                $order->items()->create([
                    'product_id' => $item->product_id,
                    'product_variant_id' => $item->product_variant_id,
                    'name' => $item->product->name,
                    'sku' => $item->variant?->sku ?? $item->product->sku,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                    'line_total' => round($item->quantity * (float) $item->unit_price, 2),
                ]);
            }

            OrderStatusHistory::query()->create([
                'order_id' => $order->id,
                'staff_user_id' => null,
                'from_status' => null,
                'to_status' => 'pending',
                'notes' => 'Order created during checkout.',
            ]);

            $cart->items()->delete();

            return $order->load(['address', 'items']);
        });

        return response()->json([
            'message' => 'Checkout created successfully.',
            'order' => new OrderResource($order),
        ], 201);
    }
}