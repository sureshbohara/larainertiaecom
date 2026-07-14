<?php

namespace App\Repositories;

use App\Models\Setting;
use App\Services\ImageUploadService;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class SettingRepository
{
    protected $imageUploadService;

    public function __construct(ImageUploadService $imageUploadService){
        $this->imageUploadService = $imageUploadService;
    }

    public function findOrCreate(): Setting
    {
        return Setting::first() ?? Setting::create([]);
    }

    public function updateData(array $data): Setting
    {
        $setting = $this->findOrCreate();

        $imageFields = [
            'logo', 'favicon', 'loader', 'bg_image', 'footer_gateway_img',
            'breadcrumb', 'image1', 'image2', 'image3'
        ];
        foreach ($imageFields as $field) {
            if (isset($data[$field])) {
                $data[$field] = $this->imageUploadService->updateImage(
                    $data[$field],
                    'images',
                    $setting,
                    $field
                );
            }
        }

        if (isset($data['process_item']) && is_array($data['process_item'])) {
            $data['process_item'] = array_values($data['process_item']);
        } else {
            $data['process_item'] = null;
        }

        $setting->update($data);

        return $setting;
    }
}