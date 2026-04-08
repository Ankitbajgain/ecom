<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WishlistResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'share_token' => $this->share_token,
            'items' => WishlistItemResource::collection($this->whenLoaded('items')),
        ];
    }
}