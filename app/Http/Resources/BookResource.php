<?php

namespace App\Http\Resources;

use App\Services\BookCoverStorageService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Book */
class BookResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'category_id' => $this->category_id,
            'category' => $this->whenLoaded('category', fn (): array => [
                'id' => $this->category->id,
                'category_name' => $this->category->category_name,
            ]),
            'title' => $this->title,
            'author' => $this->author,
            'publisher' => $this->publisher,
            'publication_year' => $this->publication_year,
            'isbn' => $this->isbn,
            'description' => $this->description,
            'cover_image' => $this->cover_image,
            'cover_url' => BookCoverStorageService::url($this->cover_image),
            'total_stock' => $this->total_stock,
            'available_stock' => $this->available_stock,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
