@extends('layouts.app')
@section('title', 'Category')
@section('content')
<main class="page-content">
    <x-breadcrumb :title="'Category'" :subTitle="isset($category) ? 'Update Category' : 'Create Category'" :breadcrumbItems="['Dashboard', 'Category']" />

    <div class="card mb-1">
        <div class="card-header bg-custom text-light d-flex align-items-center justify-content-between btn-add py-1">
            <h6 class="mb-0 text-light">{{ isset($category) ? 'Update Category' : 'Create Category' }}</h6>
            <a class="mb-0 btn btn-light" href="{{ route('admin.category.index') }}">
                <i class="bi bi-table"></i> View All Data
            </a>
        </div>

        <div class="card-body w-100 bg-light p-2">
            <form id="categoryForm" method="POST" enctype="multipart/form-data" action="{{ isset($category) ? route('admin.category.update', $category->id) : route('admin.category.store') }}">
                @csrf
                @if(isset($category))
                @method('PUT')
                @endif
                <div class="row">
                    <div class="col-12 col-lg-8">
                        <div class="card border shadow-none h-100">
                            <div class="card-body">
                                <div class="row">
                                    <x-input-field 
                                    type="text" 
                                    name="name" 
                                    label="Category Name" 
                                    :value="old('name', isset($category) ? $category->name : '')"  
                                    cols="col-6"
                                    required
                                    placeholder="Enter Category Name"
                                    />

                                    <div class="col-6">
                                        <label class="form-label" for="parent_id">Parent Category</label>
                                        <select class="form-control" name="parent_id" id="parent_id">
                                            <option value="" {{ old('parent_id', isset($category) ? $category->parent_id : '') == '' ? 'selected' : '' }}>--- Select Parent Category ---</option>
                                            @foreach($getCategories as $cat)
                                            <option value="{{ $cat->id }}" {{ old('parent_id', isset($category) ? $category->parent_id : '') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                            @if($cat->children->isNotEmpty())
                                            @foreach($cat->children as $subCat)
                                            <option value="{{ $subCat->id }}" {{ old('parent_id', isset($category) ? $category->parent_id : '') == $subCat->id ? 'selected' : '' }}>&nbsp;&nbsp;↳ {{ $subCat->name }}</option>
                                            @if($subCat->children->isNotEmpty())
                                            @foreach($subCat->children as $subSubCat)
                                            <option value="{{ $subSubCat->id }}" {{ old('parent_id', isset($category) ? $category->parent_id : '') == $subSubCat->id ? 'selected' : '' }}>&nbsp;&nbsp;&nbsp;&nbsp;↳ {{ $subSubCat->name }}</option>
                                            @endforeach
                                            @endif
                                            @endforeach
                                            @endif
                                            @endforeach
                                        </select>
                                    </div>

                                    <x-input-field 
                                    type="textarea" 
                                    name="excerpt" 
                                    label="Category Info" 
                                    :value="old('excerpt', isset($category) ? $category->excerpt : '')" 
                                    cols="col-12"
                                    rows="5"
                                    placeholder="Enter Category Info"
                                    />

                                    <div class="col-12">
                                        <h5>SEO Settings</h5>
                                    </div>

                                    <x-input-field 
                                    type="text" 
                                    name="meta_keywords" 
                                    label="Meta Keywords" 
                                    :value="old('meta_keywords', isset($category) ? $category->meta_keywords : '')"  
                                    cols="col-12"
                                    placeholder="e.g., category, content, SEO, keywords"
                                    />

                                    <x-input-field 
                                    type="textarea" 
                                    name="meta_description" 
                                    label="Meta Description" 
                                    :value="old('meta_description', isset($category) ? $category->meta_description : '')"  
                                    cols="col-12"
                                    rows="3" 
                                    placeholder="e.g., Short SEO description for search engines"
                                    />
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-lg-4">
                        <div class="card border shadow-none h-100">
                            <div class="card-body">
                                <div class="row">
                                    <x-input-field 
                                    type="select" 
                                    name="category_type" 
                                    label="Category Type" 
                                    :options="[
                                    'default' => 'Default',
                                    'product' => 'Product',
                                    'service' => 'Service',
                                    'blogs'  => 'Blogs',
                                    ]" 
                                    :value="old('category_type', isset($category) ? $category->category_type : '')" 
                                    extraClass="form-select" 
                                    cols="col-md-12"
                                    required
                                    placeholder="Choose a Type"
                                    />

                                    <x-input-field 
                                    type="text" 
                                    name="font_icon" 
                                    label="Font Icon" 
                                    :value="old('font_icon', isset($category) ? $category->font_icon : '')"  
                                    cols="col-12"
                                    placeholder="e.g., bi bi-shop"
                                    />

                                    <x-input-field 
                                    type="number" 
                                    name="order_level" 
                                    label="Order Level" 
                                    :value="old('order_level', isset($category) ? $category->order_level : '0')"  
                                    cols="col-12"
                                    min="0"
                                    placeholder="Enter Order Level"
                                    />

                                    <x-input-field 
                                    type="file" 
                                    name="image" 
                                    label="Category Image" 
                                    cols="col-md-12"
                                    accept="image/*"
                                    placeholder="Choose an Image"
                                    />

                                    <div class="col-md-12 mt-3">
                                        <img src="{{ isset($category) && $category->image_url ? $category->image_url : asset('default/noimage.png') }}" alt="Category Image" class="img-fluid rounded preview" style="max-width: 150px;">
                                    </div>

                                    <x-input-field 
                                    type="select" 
                                    name="display_on" 
                                    label="Display On" 
                                    :options="[
                                    'default' => 'Default',
                                    'header' => 'Header',
                                    'footer' => 'Footer',
                                    'home' => 'Home',
                                    ]" 
                                    :value="old('display_on', isset($category) ? $category->display_on : '')" 
                                    extraClass="form-select" 
                                    cols="col-md-12"
                                    required
                                    placeholder="Choose a Display Location"
                                    />


                                    <div class="col-md-12 mt-3">
                                        <button type="submit" class="btn btn-primary">{{ isset($category) ? 'Save & Update' : 'Create & Save' }} Category</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script type="text/javascript">
    $(document).ready(function() {
        $('#categoryForm').on('submit', function(e) {
            e.preventDefault();
            $('.text-danger').remove(); 
            let formData = new FormData(this);
            let url = $(this).attr('action');
            $.ajax({
                type: 'POST',
                url: url,
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                    toastr.success(response.message);
                    setTimeout(() => {
                        window.location.href = '{{ route("admin.category.index") }}';
                    }, 1000);
                },
                error: function(xhr) {
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        $.each(xhr.responseJSON.errors, function(field, errors) {
                            $('[name="' + field + '"]').after('<span class="text-danger">' + errors.join(', ') + '</span>');
                        });
                        toastr.error('Please correct the form errors.');
                    } else {
                        toastr.error(xhr.responseJSON?.message || 'Failed to process the request');
                    }
                }
            });
        });
    });
</script>
@endpush