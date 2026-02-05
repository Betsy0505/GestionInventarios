<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nombre' => $this->name,
            'sku' => $this->sku,
            'stock' => $this->stock,
            'precio' => (float) $this->price,

            'categoria' => $this->WhenLoaded('category', function() {
                return $this->category->name;
            }),
            'category_id' => $this->category_id,
            'fecha_registro' => $this->created_at->format('d-m-Y'),
        ];
    }
}
