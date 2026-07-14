<?php
namespace App\Repositories;

use App\Http\Requests\ReviewRequest;
use App\Models\Review;
use App\Services\ImageUploadService;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ReviewRepository
{
    protected $imageUploadService;

    public function __construct(ImageUploadService $imageUploadService){
        $this->imageUploadService = $imageUploadService;
    }

    public function all(): \Illuminate\Pagination\LengthAwarePaginator
    {
        try {
            return Review::getRecords();
        } catch (\Exception $e) {
            Log::error('Failed to retrieve data', ['error' => $e->getMessage()]);
            throw new \Exception('Error retrieving data data.', 500, $e);
        }
    }

    public function store(ReviewRequest $request): Review
    {
        return DB::transaction(function () use ($request) {
            try {
                $data = $request->validated();
                if ($request->hasFile('image')) {
                    $data['image'] = $this->imageUploadService->uploadImage($request->file('image'));
                }
                return Review::create($data);
            } catch (\Exception $e) {
                Log::error('Failed to store data', ['error' => $e->getMessage(), 'data' => $request->except('image')]);
                throw new \Exception('Failed to store data.', 500, $e);
            }
        });
    }

    public function update(Review $review, ReviewRequest $request): Review
    {
        return DB::transaction(function () use ($review, $request) {
            try {
                $data = $request->validated();
                if ($request->hasFile('image')) {
                    $data['image'] = $this->imageUploadService->updateImage($request->file('image'), $review->image);
                }
                $review->update($data);
                return $review;
            } catch (\Exception $e) {
                Log::error('Failed to update data', ['error' => $e->getMessage(), 'review_id' => $review->id]);
                throw new \Exception('Failed to update data.', 500, $e);
            }
        });
    }

    public function delete(Review $review): void
    {
        DB::transaction(function () use ($review) {
            try {
                if ($review->image) {
                    $this->imageUploadService->deleteImage($review->image);
                }
                $review->delete();
            } catch (\Exception $e) {
                Log::error('Failed to delete data', ['error' => $e->getMessage(), 'review_id' => $review->id]);
                throw new \Exception('Failed to data review.', 500, $e);
            }
        });
    }

    public function find(int $id): Review
    {
        try {
            return Review::findOrFail($id);
        } catch (\Exception $e) {
            Log::error('Failed to find data', ['data_id' => $id, 'error' => $e->getMessage()]);
            throw new \Exception('Failed to find data with ID ' . $id, 500, $e);
        }
    }
}