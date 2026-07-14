<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attribute;
use App\Models\AttributeOption;
use App\Http\Requests\AttributeRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AttributeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('can:read-attributes')->only('index');
        $this->middleware('can:create-attributes')->only(['create', 'store']);
        $this->middleware('can:update-attributes')->only(['edit', 'update']);
        $this->middleware('can:delete-attributes')->only('destroy');
    }

    public function index()
    {
        $attributes = Attribute::with('options')->latest()->paginate(15);
        return view('admin.attributes.index', compact('attributes'));
    }

    public function create()
    {
        return view('admin.attributes.form');
    }

    public function store(AttributeRequest $request)
    {
        try {
            $data = $request->validated();
            $terms = $data['terms'] ?? [];
            unset($data['terms']);
            $data['slug'] = Str::slug($data['name']);

            $attribute = DB::transaction(function () use ($data, $terms) {
                $attribute = Attribute::create($data);
                foreach ($terms as $term) {
                    if (!empty($term['name'])) {
                        $attribute->options()->create([
                            'name' => $term['name'],
                            'slug' => Str::slug($term['name']),
                        ]);
                    }
                }
                return $attribute;
            });
            return response()->json([
                'message' => 'Attribute created successfully.',
                'data' => $attribute->load('options'),
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to create attribute: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function edit(Attribute $attribute)
    {
        $attribute->load('options');
        return view('admin.attributes.form', compact('attribute'));
    }

    public function update(AttributeRequest $request, Attribute $attribute)
    {
        try {
            $data = $request->validated();
            $terms = $data['terms'] ?? [];
            unset($data['terms']);
            $data['slug'] = Str::slug($data['name']);

            $attribute = DB::transaction(function () use ($attribute, $data, $terms) {
                $attribute->update($data);
                $existingTermNames = $attribute->options->pluck('name')->toArray();
                $newTermNames = array_column($terms, 'name');
                $termsToDelete = array_diff($existingTermNames, $newTermNames);

                if ($termsToDelete) {
                    $attribute->options()->whereIn('name', $termsToDelete)->delete();
                }

                foreach ($terms as $term) {
                    if (!empty($term['name']) && !in_array($term['name'], $existingTermNames)) {
                        $attribute->options()->create([
                            'name' => $term['name'],
                            'slug' => Str::slug($term['name']),
                        ]);
                    }
                }
                return $attribute->fresh();
            });

            return response()->json([
                'message' => 'Attribute updated successfully.',
                'data' => $attribute->load('options'),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to update attribute: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function destroy(Attribute $attribute)
    {
        try {
            $attribute->delete();
             return redirect()->back()->with('success', 'Attribute deleted successfully.');
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to delete attribute.'], 500);
        }
    }
}