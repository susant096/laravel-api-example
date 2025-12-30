<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // return parent::toArray($request);
        return [
            'nama_lengkap' => $this->name,
            'email' => $this->email,
            'dibuat' => $this->created_at?->format('Y-m-d'),
            'daftar_posts' => PostResource::collection($this->whenLoaded('posts'))
        ];
    }
}
