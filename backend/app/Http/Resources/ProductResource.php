<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'sku' => $this->sku,
            'short_description' => $this->short_description,
            'description' => $this->description,
            'seo_title' => $this->seo_title,
            'seo_description' => $this->seo_description,
            'image_url' => $this->image_url,
            'status' => $this->status?->value,
            'is_available' => $this->is_available,
            'is_featured' => $this->is_featured,
            'base_price' => $this->base_price,
            'compare_at_price' => $this->compare_at_price,
            'currency' => $this->currency,
            'rating' => $this->rating,
            'review_count' => $this->review_count,
            'stock_quantity' => $this->stock_quantity,
            'brand' => new BrandResource($this->whenLoaded('brand')),
            'category' => new CategoryResource($this->whenLoaded('category')),
            'variants' => ProductVariantResource::collection($this->whenLoaded('variants')),
        ];
    }
}