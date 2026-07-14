<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BannerResource extends JsonResource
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
            'banner_title' => $this->banner_title,
            'banner_sub_title' => $this->banner_sub_title,
            'description' => $this->description,
            'image_url' => $this->image_url,
            'banner_link' => $this->banner_link,
            'banner_text' => $this->banner_text,
            'order_level' => $this->order_level,
            'status' => $this->status,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at->toDateTimeString(),
        ];
    }
}