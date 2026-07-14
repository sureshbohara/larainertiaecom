<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id'    => $this->id,
            'name'  => $this->name,
            'slug'  => $this->slug,
            'font_icon' => $this->font_icon,
            'image_url' => $this->image_url,
            'meta_keywords'      => $this->meta_keywords,
            'meta_description'      => $this->meta_description,
        ];
    }
}
