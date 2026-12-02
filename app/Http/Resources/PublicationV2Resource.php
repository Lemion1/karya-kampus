<?php

namespace App\Http\Resources;

use App\Models\Publication;
use App\Support\ReadingTime;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Publication
 */
class PublicationV2Resource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'category' => $this->category->value,
            'category_label' => $this->category->label(),
            'status' => $this->status->value,
            'views_count' => $this->views_count,
            'published_at' => $this->published_at?->toIso8601String(),
            'reading_time' => (new ReadingTime($this->body))->minutes.' menit baca',
            'comments_count' => $this->whenCounted('comments', fn () => $this->comments_count, 0),
            'faculty' => $this->whenLoaded('user', fn () => $this->user->faculty ? [
                'id' => $this->user->faculty->id,
                'name' => $this->user->faculty->name,
                'code' => $this->user->faculty->code,
            ] : null),
            'author' => $this->whenLoaded('user', fn () => [
                'id' => $this->user->id,
                'name' => $this->user->name,
            ]),
            'topics' => $this->whenLoaded('topics', fn () => $this->topics->pluck('name')->values()),
        ];
    }
}
