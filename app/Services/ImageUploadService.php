<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ImageUploadService
{
    public function uploadImage(UploadedFile $file): string
    {
        return $file->store('images', 'public'); 
    }

    public function updateImage(UploadedFile $file, ?string $oldImagePath): string
    {
        if ($oldImagePath) {
            $this->deleteImage($oldImagePath);
        }
        return $this->uploadImage($file);
    }

    public function deleteImage(?string $imagePath): void
    {
        if ($imagePath && Storage::disk('public')->exists($imagePath)) {
            Storage::disk('public')->delete($imagePath);
        }
    }
}