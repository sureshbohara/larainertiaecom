<?php
namespace App\Repositories;

use App\Http\Requests\GalleryRequest;
use App\Models\Gallery;
use App\Services\ImageUploadService;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class GalleryRepository
{
    protected $imageUploadService;

    public function __construct(ImageUploadService $imageUploadService){
        $this->imageUploadService = $imageUploadService;
    }

    public function all(): \Illuminate\Pagination\LengthAwarePaginator
    {
        try {
            return Gallery::getRecords();
        } catch (\Exception $e) {
            Log::error('Failed to retrieve gallery', ['error' => $e->getMessage()]);
            throw new \Exception('Error retrieving gallery data.', 500, $e);
        }
    }

    public function store(GalleryRequest $request): Gallery
    {
        return DB::transaction(function () use ($request) {
            try {
                $data = $request->validated();
                if ($request->hasFile('image')) {
                    $data['image'] = $this->imageUploadService->uploadImage($request->file('image'));
                }
                return Gallery::create($data);
            } catch (\Exception $e) {
                Log::error('Failed to store gallery', ['error' => $e->getMessage(), 'data' => $request->except('image')]);
                throw new \Exception('Failed to store gallery.', 500, $e);
            }
        });
    }

    public function update(Gallery $gallery, GalleryRequest $request): Gallery
    {
        return DB::transaction(function () use ($gallery, $request) {
            try {
                $data = $request->validated();
                if ($request->hasFile('image')) {
                    $data['image'] = $this->imageUploadService->updateImage($request->file('image'), $gallery->image);
                }
                $gallery->update($data);
                return $gallery;
            } catch (\Exception $e) {
                Log::error('Failed to update gallery', ['error' => $e->getMessage(), 'gallery_id' => $gallery->id]);
                throw new \Exception('Failed to update gallery.', 500, $e);
            }
        });
    }

    public function delete(Gallery $gallery): void
    {
        DB::transaction(function () use ($gallery) {
            try {
                if ($gallery->image) {
                    $this->imageUploadService->deleteImage($gallery->image);
                }
                $gallery->delete();
            } catch (\Exception $e) {
                Log::error('Failed to delete gallery', ['error' => $e->getMessage(), 'gallery_id' => $gallery->id]);
                throw new \Exception('Failed to delete gallery.', 500, $e);
            }
        });
    }

    public function find(int $id): Gallery
    {
        try {
            return Gallery::findOrFail($id);
        } catch (\Exception $e) {
            Log::error('Failed to find gallery', ['gallery_id' => $id, 'error' => $e->getMessage()]);
            throw new \Exception('Failed to find gallery with ID ' . $id, 500, $e);
        }
    }
}