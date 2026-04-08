<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\UpdateAdminOrderStatusRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class AdminOrderController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        abort_unless($request->user()?->isStaff(), 403);

        $orders = Order::query()
            ->with(['user', 'address', 'items', 'statusHistory.staffUser'])
            ->orderByDesc('created_at')
            ->paginate(20);

        return OrderResource::collection($orders);
    }

    public function show(Request $request, Order $order): OrderResource
    {
        abort_unless($request->user()?->isStaff(), 403);

        return new OrderResource($order->load(['user', 'address', 'items', 'statusHistory.staffUser']));
    }

    public function update(UpdateAdminOrderStatusRequest $request, Order $order): OrderResource
    {
        abort_unless($request->user()?->isStaff(), 403);

        $fromStatus = $order->status;

        $order->update([
            'status' => $request->string('status')->value(),
            'notes' => $request->input('notes'),
        ]);

        if ($fromStatus !== $order->status) {
            OrderStatusHistory::query()->create([
                'order_id' => $order->id,
                'staff_user_id' => $request->user()->id,
                'from_status' => $fromStatus,
                'to_status' => $order->status,
                'notes' => $request->input('notes'),
            ]);
        }

        return new OrderResource($order->fresh()->load(['user', 'address', 'items', 'statusHistory.staffUser']));
    }
}