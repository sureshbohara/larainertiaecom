<?php

namespace App\Repositories;

use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use App\Services\ImageUploadService;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CategoryRepository
{
    protected $imageUploadService;

    public function __construct(ImageUploadService $imageUploadService){
        $this->imageUploadService = $imageUploadService;
    }

    public function all(): \Illuminate\Pagination\LengthAwarePaginator
    {
        try {
            return Category::getRecords();
        } catch (QueryException $e) {
            Log::error('Database error while retrieving data', ['error' => $e->getMessage()]);
            throw new \Exception('Database error occurred while retrieving data.', 0, $e);
        } catch (\Exception $e) {
            Log::error('Failed to retrieve data', ['error' => $e->getMessage()]);
            throw new \Exception('Error retrieving data.', 0, $e);
        }
    }

   public function store(CategoryRequest $request): Category
    {
        return DB::transaction(function () use ($request) {
            try {
                $data = $request->validated();

                if ($request->hasFile('image')) {
                    $data['image'] = $this->imageUploadService->uploadImage($request->file('image'));
                }
                $this->setDefaultMetaFields($data);
                return Category::create($data);
            } catch (QueryException $e) {
                Log::error('Database error while creating data', [
                    'error' => $e->getMessage(),
                    'data' => $request->except('image')
                ]);
                throw new \Exception('Failed to store data.', 500, $e);
            }
        });
    }

    public function update(Category $category, CategoryRequest $request): Category
    {
        return DB::transaction(function () use ($category, $request) {
            try {
                $data = $request->validated();
                if ($request->hasFile('image')) {
                    $data['image'] = $this->imageUploadService->updateImage($request->file('image'), $category->image);
                }
                $this->setDefaultMetaFields($data);
                $category->update($data);
                return $category->refresh();
            } catch (QueryException $e) {
                Log::error('Database error while updating data', [
                    'error' => $e->getMessage(),
                    'category_id' => $category->id
                ]);
                throw new \Exception('Database error occurred while updating data.', 0, $e);
            } catch (\Exception $e) {
                Log::error('Failed to update data', ['error' => $e->getMessage(), 'category_id' => $category->id]);
                throw new \Exception('Error updating data data.', 0, $e);
            }
        });
    }

    public function delete(Category $category): void
    {
        DB::transaction(function () use ($category) {
            try {

                if ($category->image) {
                    $this->imageUploadService->deleteImage($category->image);
                }
                $category->delete();
            } catch (\Exception $e) {
                Log::error('Failed to delete data', ['error' => $e->getMessage(), 'category_id' => $category->id]);
                throw new \Exception('Error deleting data.', 0, $e);
            }
        });
    }

    public function find(int $id): Category
    {
        try {
            return Category::findOrFail($id);
        } catch (QueryException $e) {
            Log::error('Database error while finding data', ['banner_id' => $id, 'error' => $e->getMessage()]);
            throw new \Exception('Failed to find data with ID ' . $id, 500, $e);
        }
    }


    private function setDefaultMetaFields(array &$data){
        $data['order_level'] = $data['order_level'] ?? 0;
        $data['meta_title'] = $data['meta_title'] ?? $data['name'];
        $data['meta_description'] = $data['meta_description'] ?? $data['name'];
    }
    
    
}