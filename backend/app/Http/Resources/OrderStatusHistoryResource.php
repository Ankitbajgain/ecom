<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderStatusHistoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'from_status' => $this->from_status,
            'to_status' => $this->to_status,
            'notes' => $this->notes,
            'created_at' => $this->created_at?->toIso8601String(),
            'staff_user' => $this->whenLoaded('staffUser', fn (): array => [
                'id' => $this->staffUser->id,
                'name' => $this->staffUser->name,
                'email' => $this->staffUser->email,
            ]),
        ];
    }
}