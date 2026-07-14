<?php

namespace App\Repositories;

use App\Http\Requests\BrandRequest;
use App\Models\Brand;
use App\Services\ImageUploadService;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BrandRepository
{
    protected $imageUploadService;

    public function __construct(ImageUploadService $imageUploadService){
        $this->imageUploadService = $imageUploadService;
    }

    public function all(): \Illuminate\Pagination\LengthAwarePaginator
    {
        try {
            return Brand::getRecords();
        } catch (QueryException $e) {
            Log::error('Database error while retrieving data', ['error' => $e->getMessage()]);
            throw new \Exception('Database error occurred while retrieving data.', 0, $e);
        } catch (\Exception $e) {
            Log::error('Failed to retrieve data', ['error' => $e->getMessage()]);
            throw new \Exception('Error retrieving data.', 0, $e);
        }
    }

   public function store(BrandRequest $request): Brand
    {
        return DB::transaction(function () use ($request) {
            try {
                $data = $request->validated();

                if ($request->hasFile('image')) {
                    $data['image'] = $this->imageUploadService->uploadImage($request->file('image'));
                }
                $this->setDefaultMetaFields($data);
                return Brand::create($data);
            } catch (QueryException $e) {
                Log::error('Database error while creating data', [
                    'error' => $e->getMessage(),
                    'data' => $request->except('image')
                ]);
                throw new \Exception('Failed to store data.', 500, $e);
            }
        });
    }

    public function update(Brand $brand, BrandRequest $request): Brand
    {
        return DB::transaction(function () use ($brand, $request) {
            try {
                $data = $request->validated();
                if ($request->hasFile('image')) {
                    $data['image'] = $this->imageUploadService->updateImage($request->file('image'), $brand->image);
                }
                $this->setDefaultMetaFields($data);
                $brand->update($data);
                return $brand->refresh();
            } catch (QueryException $e) {
                Log::error('Database error while updating data', [
                    'error' => $e->getMessage(),
                    'brand_id' => $brand->id
                ]);
                throw new \Exception('Database error occurred while updating data.', 0, $e);
            } catch (\Exception $e) {
                Log::error('Failed to update data', ['error' => $e->getMessage(), 'brand_id' => $brand->id]);
                throw new \Exception('Error updating data data.', 0, $e);
            }
        });
    }

    public function delete(Brand $brand): void
    {
        DB::transaction(function () use ($brand) {
            try {

                if ($brand->image) {
                    $this->imageUploadService->deleteImage($brand->image);
                }
                $brand->delete();
            } catch (\Exception $e) {
                Log::error('Failed to delete data', ['error' => $e->getMessage(), 'brand_id' => $brand->id]);
                throw new \Exception('Error deleting data.', 0, $e);
            }
        });
    }

    public function find(int $id): Brand
    {
        try {
            return Brand::findOrFail($id);
        } catch (QueryException $e) {
            Log::error('Database error while finding data', ['brand_id' => $id, 'error' => $e->getMessage()]);
            throw new \Exception('Failed to find data with ID ' . $id, 500, $e);
        }
    }


    private function setDefaultMetaFields(array &$data){
        $data['order_level'] = $data['order_level'] ?? 0;
        $data['meta_title'] = $data['meta_title'] ?? $data['name'];
        $data['meta_description'] = $data['meta_description'] ?? $data['name'];
    }
    
    
}