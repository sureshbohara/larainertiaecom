<?php

namespace App\Traits;

use Illuminate\Support\Str;

trait Slugable
{
    public function setNameAttribute($value): void
    {
        $this->attributes['name'] = $value;
        $this->attributes['slug'] = $this->generateUniqueSlug($value);
    }

    protected function generateUniqueSlug($value, $column = 'slug'): string
    {
        $slug = Str::slug($value);
        $originalSlug = $slug;
        $count = 1;

        while (static::where($column, $slug)
            ->where('id', '!=', $this->id)
            ->when($this->attribute_id ?? null, fn($query) => $query->where('attribute_id', $this->attribute_id))
            ->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }

        return $slug;
    }
}