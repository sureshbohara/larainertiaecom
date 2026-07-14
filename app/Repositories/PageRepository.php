<?php

namespace App\Repositories;

use App\Http\Requests\PageRequest;
use App\Models\Page;
use App\Services\ImageUploadService;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PageRepository
{
    protected $imageUploadService;

    public function __construct(ImageUploadService $imageUploadService){
        $this->imageUploadService = $imageUploadService;
    }

    public function all(): \Illuminate\Pagination\LengthAwarePaginator
    {
        try {
            return Page::getRecords();
        } catch (\Exception $e) {
            Log::error('Failed to retrieve pages', ['error' => $e->getMessage()]);
            throw new \Exception('Error retrieving pages.', 500, $e);
        }
    }

       public function store(PageRequest $request): Page
    {
        return DB::transaction(function () use ($request) {
            try {
                $data = $request->validated();
                $this->handleFaqs($data);
                $this->handleHighlightKeys($data);
                if ($request->hasFile('image')) {
                    $data['image'] = $this->imageUploadService->uploadImage($request->file('image'));
                }
                return Page::create($data);
            } catch (\Exception $e) {
                DB::rollBack();
                Log::error('Failed to store page', [
                    'error' => $e->getMessage(),
                    'data' => $request->except('image')
                ]);
                throw new \Exception('Failed to store page.', 500, $e);
            }
        });
    }

     public function update(Page $page, PageRequest $request): Page
    {
        return DB::transaction(function () use ($page, $request) {
            try {
                $data = $request->validated();
                $this->handleFaqs($data);
                $this->handleHighlightKeys($data);
                if ($request->hasFile('image')) {
                    $data['image'] = $this->imageUploadService->updateImage($request->file('image'), $page->image);
                }
                $page->update($data);
                return $page;
            } catch (\Exception $e) {
                DB::rollBack();
                Log::error('Failed to update page', ['error' => $e->getMessage(), 'page_id' => $page->id]);
                throw new \Exception('Failed to update page.', 500, $e);
            }
        });
    }

    public function delete(Page $page): void
    {
        DB::transaction(function () use ($page) {
            try {
                if ($page->image) {
                    $this->imageUploadService->deleteImage($page->image);
                }
                $page->delete();
            } catch (\Exception $e) {
                DB::rollBack();
                Log::error('Failed to delete page', ['error' => $e->getMessage(), 'page_id' => $page->id]);
                throw new \Exception('Failed to delete page.', 500, $e);
            }
        });
    }


      public function find(int $id): Page
    {
        try {
            return Page::findOrFail($id);
        } catch (\Exception $e) {
            Log::error('Failed to find page', ['page_id' => $id, 'error' => $e->getMessage()]);
            throw new \Exception('Failed to find page with ID ' . $id, 500, $e);
        }
    }

     private function handleHighlightKeys(array &$data){
        if (isset($data['feature_list']) && is_array($data['feature_list'])) {
            $highlightKeys = array_filter(array_map('trim', $data['feature_list']));
            $json = json_encode(array_values($highlightKeys));
            if (json_last_error() !== JSON_ERROR_NONE) {
                Log::error('Failed to encode feature list', ['error' => json_last_error_msg()]);
                throw new \Exception('Failed to encode feature list.', 500);
            }
            $data['feature_list'] = $json;
        } else {
            $data['feature_list'] = json_encode([]);
        }
    }

    private function handleFaqs(array &$data){
        if (isset($data['faqs'])) {
            if (is_string($data['faqs'])) {
                $data['faqs'] = json_decode($data['faqs'], true) ?? [];
            }

            if (is_array($data['faqs'])) {
                $faqs = array_filter($data['faqs'], function ($faq) {
                    return !empty($faq['label']) || !empty($faq['detail']);
                });
                
                $faqs = array_map(function ($faq) {
                    return [
                        'label' => !empty($faq['label']) ? trim(htmlspecialchars_decode($faq['label'])) : null,
                        // FIX: Decode HTML entities in FAQ details
                        'detail' => !empty($faq['detail']) ? trim(htmlspecialchars_decode($faq['detail'])) : null,
                    ];
                }, $faqs);

                $json = json_encode(array_values($faqs));
                if (json_last_error() !== JSON_ERROR_NONE) {
                    Log::error('Failed to encode FAQs', ['error' => json_last_error_msg()]);
                    throw new \Exception('Failed to encode FAQs.', 500);
                }
                $data['faqs'] = $json;
            } else {
                $data['faqs'] = json_encode([]);
            }
        } else {
            $data['faqs'] = json_encode([]);
        }
    }
}