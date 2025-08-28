<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'                => $this->id,
            'title_post'        => $this->title_post,
            'content_post'      => $this->content_post,
            
            'category' => $this->whenLoaded('category', function () {
                return [
                    'id'            => $this->category->id,
                    'category_name' => $this->category->category_name,
                ];
            }),

            'author' => $this->whenLoaded('user', function () {
                return [
                    'id'   => $this->user->id,
                    'name' => $this->user->name,
                ];
            }),

            'cover_url'         => $this->getFirstMediaUrl('cover'),
            'created_at'        => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at->toDateTimeString(),
        ];
    }
}
