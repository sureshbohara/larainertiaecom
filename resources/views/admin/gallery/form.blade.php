@extends('layouts.app')
@section('title', 'System Gallery')
@section('content')
<main class="page-content">
    <x-breadcrumb :title="'System Gallery'" :subTitle="'Gallery Create'" :breadcrumbItems="['Dashboard', 'Gallery']" />
    <div class="card mb-1">
        <div class="card-header bg-custom text-light d-flex align-items-center justify-content-between py-1">
            <h6 class="mb-0 text-light">{{ isset($gallery) ? 'Update Gallery' : 'Create Gallery' }}</h6>
            <a class="mb-0 btn btn-light" href="{{ route('admin.gallery.index') }}">
                <i class="bi bi-table"></i> View All Data
            </a>
        </div>
        <div class="card-body w-100 bg-light p-2">
            <form id="galleryForm" method="POST" enctype="multipart/form-data" data-gallery-id="{{ $gallery->id ?? '' }}">@csrf
                @if(isset($gallery))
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
                                        label="Gallery Title" 
                                        :value="old('name', isset($gallery) ? $gallery->name : '')"  
                                        cols="col-12"
                                        required
                                        placeholder="Enter Gallery Title"
                                    />
                                    <x-input-field 
                                        type="text" 
                                        name="alt" 
                                        label="Gallery Alt" 
                                        value="{{ old('alt', isset($gallery) ? $gallery->alt : '') }}" 
                                        cols="col-12"
                                        placeholder="Enter Image Alt Text"
                                    />
                                    <x-input-field 
                                        type="select" 
                                        name="status" 
                                        label="Status" 
                                        :options="['' => 'Choose a Status', '1' => 'Active', '0' => 'In Active']" 
                                        value="{{ old('status', isset($gallery) ? $gallery->status : '') }}" 
                                        extraClass="form-select" 
                                        cols="col-md-12"
                                        required
                                    />
                                    <x-input-field 
                                        type="select" 
                                        name="display_on" 
                                        label="Display On" 
                                        :options="['Home' => 'Home Page', 'Gallery' => 'Gallery Page']" 
                                        value="{{ old('display_on', isset($gallery) ? $gallery->display_on : '') }}" 
                                        extraClass="form-select" 
                                        cols="col-md-12"
                                        required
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
                                        type="number" 
                                        name="order_level" 
                                        label="Order Level" 
                                        :value="old('order_level', isset($gallery) ? $gallery->order_level : '')"  
                                        cols="col-12"
                                        required
                                        placeholder="Enter Numeric Order Level"
                                    />
                                    <x-input-field 
                                        type="file" 
                                        name="image" 
                                        label="Gallery Image" 
                                        cols="col-md-12"
                                        accept="image/*"
                                    />
                                    <div class="col-md-12">
                                        <small class="form-text text-muted">Upload an image file (e.g., PNG, JPG).</small>
                                    </div>
                                    <div class="col-md-12 mt-3">
                                        <img src="{{ isset($gallery) && $gallery->image_url ? $gallery->image_url : asset('default/noimage.png') }}" alt="Profile" class="img-fluid rounded preview" style="max-width: 150px;">
                                    </div>
                                    <div class="col-md-12 mt-3">
                                        <button type="submit" class="btn btn-primary">{{ isset($gallery) ? 'Save & Update' : 'Create & Save' }} Gallery</button>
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
<script>
$(document).ready(function() {
    $('#galleryForm').on('submit', function(e) {
        e.preventDefault();
        $('.text-danger').remove();
        const formData = new FormData(this);
        const url = $(this).data('gallery-id') 
            ? "{{ route('admin.gallery.update', ':id') }}".replace(':id', $(this).data('gallery-id')) 
            : "{{ route('admin.gallery.store') }}";

        $.ajax({
            type: 'POST',
            url: url,
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                toastr.success(response.message);
            },
            error: function(response) {
                const errors = response.responseJSON?.errors;
                if (errors) {
                    $.each(errors, function(field, error) {
                        $('[name="' + field + '"]').after('<span class="text-danger">' + error + '</span>');
                    });
                    toastr.error('Please correct the form errors.');
                } else {
                    toastr.error(response.responseJSON?.message || 'Failed to process the request');
                }
            }
        });
    });
});
</script>
@endpush