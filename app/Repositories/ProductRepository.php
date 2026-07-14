<?php

namespace App\Repositories;

use App\Http\Requests\ProductRequest;
use App\Models\Product;
use App\Services\ImageUploadService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class ProductRepository
{
    protected ImageUploadService $imageUploadService;

    public function __construct(ImageUploadService $imageUploadService)
    {
        $this->imageUploadService = $imageUploadService;
    }

    public function all(){
        $query = Product::query()->withCount([
            'promotionRules' => function ($query) {
                $query->active();
            },
            'freeInPromotions' => function ($query) {
                $query->active();
            }
        ])->whereDoesntHave('freeInPromotions', function ($query) {
            $query->active();
        });
        if (request()->filled('status')) {
            $query->where('status', request('status'));
        }
        if (request()->filled('type')) {
            $query->where('type', request('type'));
        }
        if (request()->filled('name')) {
            $query->where('name', 'LIKE', '%' . request('name') . '%');
        }
        if (request()->filled('category_id') && is_numeric(request('category_id'))) {
            $query->where('category_id', request('category_id'));
        }
        
         if (request()->filled('admin_id') && is_numeric(request('admin_id'))) {
            $query->where('admin_id', request('admin_id'));
        }
        
      return $query->orderBy('id', 'desc')->paginate(15);
    }
    

    public function find($id)
    {
        return Product::findOrFail($id);
    }

    public function store(ProductRequest $request): Product
    {
        return DB::transaction(function () use ($request) {
            $data = $request->validated();
            $data['created_by'] = auth('admin')->id();

            $data['image'] = $request->hasFile('image')
            ? $this->imageUploadService->uploadImage($request->file('image'))
            : null;

            $data['gallery'] = $request->hasFile('gallery')
            ? collect($request->file('gallery'))->map(fn($file) => $this->imageUploadService->uploadImage($file))->toArray()
            : null;

            $data['faqs'] = !empty($data['faqs']) && is_array($data['faqs'])
            ? array_values(array_filter($data['faqs'], fn($faq) => !empty($faq['question']) && !empty($faq['answer'])))
            : null;


            $data['specifications'] = !empty($data['specifications']) && is_array($data['specifications'])
            ? array_values(array_filter($data['specifications'], fn($spec) => !empty($spec['label']) && !empty($spec['value'])))
            : null;



            $this->setDefaultMetaFields($data);

           

            return Product::create($data);
        });
    }

    public function update(Product $product, ProductRequest $request): Product
    {
        return DB::transaction(function () use ($product, $request) {
            $data = $request->validated();
            $data['updated_by'] = auth('admin')->id();

            if ($request->hasFile('image')) {
                $data['image'] = $this->imageUploadService->updateImage($request->file('image'), $product->image);
            }

               // Merge old + new gallery images
            if ($request->hasFile('gallery')) {
                $newImages = [];
                foreach ($request->file('gallery') as $image) {
                    $newImages[] = $this->imageUploadService->uploadImage($image);
                }
                $existingImages = $product->gallery ?? [];
                $data['gallery'] = array_merge($existingImages, $newImages);
            }

            $data['faqs'] = !empty($data['faqs']) && is_array($data['faqs'])
            ? array_values(array_filter($data['faqs'], fn($faq) => !empty($faq['question']) && !empty($faq['answer'])))
            : null;

            $data['specifications'] = !empty($data['specifications']) && is_array($data['specifications'])
            ? array_values(array_filter($data['specifications'], fn($spec) => !empty($spec['label']) && !empty($spec['value'])))
            : null;


            $this->setDefaultMetaFields($data);
            

            $product->update($data);
            return $product;
        });
    }

    public function delete(Product $product): void
    {
        DB::transaction(function () use ($product) {
            if ($product->image) {
                $this->imageUploadService->deleteImage($product->image);
            }

            foreach ($product->gallery ?? [] as $image) {
                $this->imageUploadService->deleteImage($image);
            }

             $product->variants()->delete();

             $product->delete();
        });
    }

    public function deleteGallery(Request $request, int $productId): void
    {
        DB::transaction(function () use ($request, $productId) {
            $product = Product::findOrFail($productId);
            $imageName = $request->input('image');
            if (!in_array($imageName, $product->gallery ?? [])) {
                throw new \Exception('Image not found in gallery.', 404);
            }
            $updatedGallery = array_values(array_filter($product->gallery, fn($img) => $img !== $imageName));
            $this->imageUploadService->deleteImage($imageName);
            $product->update(['gallery' => $updatedGallery]);
        });
    }


    private function setDefaultMetaFields(array &$data): void
    {
        $data['meta_keywords'] = $data['meta_keywords'] ?? $data['name'] ?? '';
        $data['meta_description'] = $data['meta_description'] ?? $data['excerpt'] ?? $data['name'] ?? '';
    }
}

