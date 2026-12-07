<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the product model into an API JSON array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'                => $this->id,
            'name'              => $this->name,
            'slug'              => $this->slug,
            'sku'               => $this->sku,
            'thumbnail'         => $this->thumbnail,
            'short_description' => $this->short_description,
            'description'       => $this->when($request->routeIs('products.show'), $this->description),
            'price'             => $this->price,
            'sale_price'        => $this->sale_price,
            'stock'             => $this->stock,
            'sold_count'        => $this->sold_count,
            'is_featured'       => $this->is_featured,
            'category'          => new CategoryResource($this->whenLoaded('category')),
            'brand'             => new BrandResource($this->whenLoaded('brand')),
            'images'            => ProductImageResource::collection($this->whenLoaded('images')),
        ];
    }
}

