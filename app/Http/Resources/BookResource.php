<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'                  => $this->book_id ?? $this->id,
            'title'               => $this->title,
            'description'         => $this->description,
            'publication_year'    => $this->publication_year,
            'language'            => $this->language,

            'cover_image' => $this->buildCoverUrl($this->cover_image),

            'avg_rating'          => round((float)($this->book_ratings_avg_rating_value ?? 0), 1),
            'book_ratings_count'  => $this->book_ratings_count ?? 0,
            'favorites_count'     => $this->favorite_count ?? 0,

            'authors'             => AuthorResource::collection($this->whenLoaded('authors')),
            'categories'          => CategoryResource::collection($this->whenLoaded('categories')),
            'publishers'          => PublisherResource::collection($this->whenLoaded('publishers')),
        ];
    }

    private function buildCoverUrl(?string $cover): ?string
    {
        if (!$cover) return null;

        // رابط كامل — نُعيده مباشرة
        if (str_starts_with($cover, 'http')) return $cover;

        // أزل public/ من البداية إن وجدت (مثال: public/images/book1.jpg → images/book1.jpg)
        $cover = preg_replace('#^public/#', '', $cover);

        // صورة من public/images/
        if (str_starts_with($cover, 'images/')) return url($cover);

        // صورة رفعها ناشر عبر storage
        return url('storage/' . $cover);
    }
}