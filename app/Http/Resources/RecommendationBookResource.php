<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RecommendationBookResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->id,
            'title'            => $this->title,
            'description'      => $this->description,
            'publication_year' => $this->publication_year,
            'language'         => $this->language,
            'cover_image'      => $this->cover_image
                                    ? '/storage/' . ltrim($this->cover_image, '/')
                                    : null,

            // التقييم
            'avg_rating'                    => round($this->book_ratings_avg_rating_value ?? 0, 1),
            'book_ratings_avg_rating_value' => round($this->book_ratings_avg_rating_value ?? 0, 1),
            'book_ratings_count'            => $this->book_ratings_count ?? 0,

            // المؤلفون
            'authors' => $this->authors->map(fn($a) => [
                'id'   => $a->id,
                'name' => $a->name,
            ]),

            // التصنيفات
            'categories' => $this->categories->map(fn($c) => [
                'id'   => $c->id,
                'name' => $c->name,
            ]),

            // دور النشر
            'publishers' => $this->publishers->map(fn($p) => [
                'id'          => $p->id,
                'arabic_name' => $p->arabic_name,
                'english_name'=> $p->english_name,
            ]),
        ];
    }
}