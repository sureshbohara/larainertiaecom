<?php

namespace App\Repositories;

use App\Http\Requests\BannerRequest;
use App\Models\Banner;
use App\Services\ImageUploadService;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BannerRepository
{
    protected $imageUploadService;

    public function __construct(ImageUploadService $imageUploadService){
        $this->imageUploadService = $imageUploadService;
    }

    public function all(): \Illuminate\Pagination\LengthAwarePaginator
    {
        try {
            return Banner::getRecords();
        } catch (QueryException $e) {
            Log::error('Database error while retrieving banners', ['error' => $e->getMessage()]);
            throw new \Exception('Database error occurred while retrieving banner data.', 0, $e);
        } catch (\Exception $e) {
            Log::error('Failed to retrieve banners', ['error' => $e->getMessage()]);
            throw new \Exception('Error retrieving banner data.', 0, $e);
        }
    }

   public function store(BannerRequest $request): Banner
    {
        return DB::transaction(function () use ($request) {
            try {
                $data = $request->validated();

                if ($request->hasFile('image')) {
                    $data['image'] = $this->imageUploadService->uploadImage($request->file('image'));
                }

                return Banner::create($data);
            } catch (QueryException $e) {
                Log::error('Database error while creating banner', [
                    'error' => $e->getMessage(),
                    'data' => $request->except('image')
                ]);
                throw new \Exception('Failed to store banner.', 500, $e);
            }
        });
    }

    public function update(Banner $banner, BannerRequest $request): Banner
    {
        return DB::transaction(function () use ($banner, $request) {
            try {
                $data = $request->validated();

                if ($request->hasFile('image')) {
                    $data['image'] = $this->imageUploadService->updateImage($request->file('image'), $banner->image);
                }

                $banner->update($data);
                return $banner->refresh();
            } catch (QueryException $e) {
                Log::error('Database error while updating banner', [
                    'error' => $e->getMessage(),
                    'banner_id' => $banner->id
                ]);
                throw new \Exception('Database error occurred while updating banner data.', 0, $e);
            } catch (\Exception $e) {
                Log::error('Failed to update banner', ['error' => $e->getMessage(), 'banner_id' => $banner->id]);
                throw new \Exception('Error updating banner data.', 0, $e);
            }
        });
    }

    public function delete(Banner $banner): void
    {
        DB::transaction(function () use ($banner) {
            try {

                if ($banner->image) {
                    $this->imageUploadService->deleteImage($banner->image);
                }
                $banner->delete();
            } catch (\Exception $e) {
                Log::error('Failed to delete banner', ['error' => $e->getMessage(), 'banner_id' => $banner->id]);
                throw new \Exception('Error deleting banner data.', 0, $e);
            }
        });
    }

    public function find(int $id): Banner
    {
        try {
            return Banner::findOrFail($id);
        } catch (QueryException $e) {
            Log::error('Database error while finding banner', ['banner_id' => $id, 'error' => $e->getMessage()]);
            throw new \Exception('Failed to find banner with ID ' . $id, 500, $e);
        }
    }
    
}