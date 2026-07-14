@extends('layouts.app')
@section('title', 'Brand')
@section('content')
<main class="page-content">
    <x-breadcrumb :title="'Brand'" :subTitle="isset($brand) ? 'Update Brand' : 'Create Brand'" :breadcrumbItems="['Dashboard', 'Brand']" />

    <div class="card mb-1">
        <div class="card-header bg-custom text-light d-flex align-items-center justify-content-between btn-add py-1">
            <h6 class="mb-0 text-light">{{ isset($brand) ? 'Update Brand' : 'Create Brand' }}</h6>
            <a class="mb-0 btn btn-light" href="{{ route('admin.brand.index') }}">
                <i class="bi bi-table"></i> View All Data
            </a>
        </div>

        <div class="card-body w-100 bg-light p-2">
            <form id="brandForm" method="POST" enctype="multipart/form-data" action="{{ isset($brand) ? route('admin.brand.update', $brand->id) : route('admin.brand.store') }}">
                @csrf
                @if(isset($brand))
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
                                    label="Brand Name" 
                                    :value="old('name', isset($brand) ? $brand->name : '')"  
                                    cols="col-12"
                                    required
                                    placeholder="Enter Brand Name"
                                    />
                                    <x-input-field 
                                    type="textarea" 
                                    name="excerpt" 
                                    label="Brand Info" 
                                    :value="old('excerpt', isset($brand) ? $brand->excerpt : '')" 
                                    cols="col-12"
                                    rows="5"
                                    placeholder="Enter Brand Info"
                                    />

                                    <div class="col-12">
                                        <h5>SEO Settings</h5>
                                    </div>

                                    <x-input-field 
                                    type="text" 
                                    name="meta_keywords" 
                                    label="Meta Keywords" 
                                    :value="old('meta_keywords', isset($brand) ? $brand->meta_keywords : '')"  
                                    cols="col-12"
                                    placeholder="e.g., brand, content, SEO, keywords"
                                    />

                                    <x-input-field 
                                    type="textarea" 
                                    name="meta_description" 
                                    label="Meta Description" 
                                    :value="old('meta_description', isset($brand) ? $brand->meta_description : '')"  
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
                                  type="text" 
                                  name="font_icon" 
                                  label="Font Icon" 
                                  :value="old('font_icon', isset($brand) ? $brand->font_icon : '')"  
                                  cols="col-12"
                                  placeholder="e.g., bi bi-shop"
                                  />

                                  <x-input-field 
                                  type="number" 
                                  name="order_level" 
                                  label="Order Level" 
                                  :value="old('order_level', isset($brand) ? $brand->order_level : '0')"  
                                  cols="col-12"
                                  min="0"
                                  placeholder="Enter Order Level"
                                  />

                                  <x-input-field 
                                  type="file" 
                                  name="image" 
                                  label="Brand Image" 
                                  cols="col-md-12"
                                  accept="image/*"
                                  placeholder="Choose an Image"
                                  />

                                  <div class="col-md-12 mt-3">
                                    <img src="{{ isset($brand) && $brand->image_url ? $brand->image_url : asset('default/noimage.png') }}" alt="Brand Image" class="img-fluid rounded preview" style="max-width: 150px;">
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
                                :value="old('display_on', isset($brand) ? $brand->display_on : '')" 
                                extraClass="form-select" 
                                cols="col-md-12"
                                required
                                placeholder="Choose a Display Location"
                                />

                                
                                <div class="col-md-12 mt-3">
                                    <button type="submit" class="btn btn-primary">{{ isset($brand) ? 'Save & Update' : 'Create & Save' }} Brand</button>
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
        $('#brandForm').on('submit', function(e) {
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
                        window.location.href = '{{ route("admin.brand.index") }}';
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