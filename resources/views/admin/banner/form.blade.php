@extends('layouts.app')
@section('title', 'System Banner')
@section('content')
<main class="page-content">
    <x-breadcrumb :title="'System Banner'" :subTitle="'Banner Create'" :breadcrumbItems="['Dashboard', 'Banner']" />

    <div class="card mb-1">
        <div class="card-header bg-custom text-light d-flex align-items-center justify-content-between btn-add py-1">
            <h6 class="mb-0 text-light">{{ isset($banner) ? 'Update Banner' : 'Create Banner' }}</h6>
            <a class="mb-0 btn btn-light" href="{{ route('admin.banner.index') }}">
                <i class="bi bi-table"></i> View All Data
            </a>
        </div>

        <div class="card-body w-100 bg-light p-2">
            <form id="bannerForm" method="POST" enctype="multipart/form-data" data-banner-id="{{ $banner->id ?? '' }}">@csrf
                @if(isset($banner))
                    @method('PUT')
                @endif
                <div class="row">
                    <div class="col-12 col-lg-8">
                        <div class="card border shadow-none h-100">
                            <div class="card-body">
                                <div class="row">
                                    <x-input-field 
                                        type="text" 
                                        name="banner_title" 
                                        label="Banner Title" 
                                        :value="old('banner_title', isset($banner) ? $banner->banner_title : '')"  
                                        cols="col-12"
                                        required
                                        placeholder="Enter Banner Title"
                                    />

                                    <x-input-field 
                                        type="text" 
                                        name="banner_sub_title" 
                                        label="Banner Sub Title" 
                                        value="{{ old('banner_sub_title', isset($banner) ? $banner->banner_sub_title : '') }}" 
                                        cols="col-12"
                                        placeholder="Enter Banner Sub Title"
                                    />

                                    <x-input-field 
                                        type="text" 
                                        name="banner_link" 
                                        label="Banner Link" 
                                        :value="old('banner_link', isset($banner) ? $banner->banner_link : '')"  
                                        cols="col-12"
                                        placeholder="Enter Banner Link"
                                    />

                                    <x-input-field 
                                        type="text" 
                                        name="banner_text" 
                                        label="Banner Text" 
                                        :value="old('banner_text', isset($banner) ? $banner->banner_text : '')"  
                                        cols="col-12"
                                        placeholder="Enter Banner Text"
                                    />

                                    <x-input-field 
                                        type="textarea" 
                                        name="description" 
                                        label="Banner Description" 
                                        placeholder="Enter Banner Description" 
                                        value="{{ old('description', isset($banner) ? $banner->description : '') }}" 
                                        rows="5" 
                                        cols="col-12"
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
                                        name="status" 
                                        label="Status" 
                                        :options="[
                                            '1' => 'Active',
                                            '0' => 'In Active',
                                        ]" 
                                        value="{{ old('status', isset($banner) ? $banner->status : '') }}" 
                                        extraClass="form-select" 
                                        cols="col-md-12"
                                        required
                                        placeholder="Choose a Status"
                                    />

                                    <x-input-field 
                                        type="text" 
                                        name="order_level" 
                                        label="Order Level" 
                                        :value="old('order_level', isset($banner) ? $banner->order_level : '')"  
                                        cols="col-12"
                                        required
                                        placeholder="Enter Order Level"
                                    />

                                    <x-input-field 
                                        type="file" 
                                        name="image" 
                                        label="Banner Image" 
                                        cols="col-md-12"
                                        accept="image/*"
                                        placeholder="Choose an Image"
                                    />

                                    <div class="col-md-12 mt-3">
                                        <img src="{{ isset($banner) && $banner->image_url ? $banner->image_url : asset('default/noimage.png') }}" alt="Profile" class="img-fluid rounded preview" style="max-width: 150px;">
                                    </div>

                                    <div class="col-md-12 mt-3">
                                        <button type="submit" class="btn btn-primary">{{ isset($banner) ? 'Save & Update' : 'Create & Save' }} Banner</button>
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
        $('#bannerForm').on('submit', function(e) {
            e.preventDefault();
            $('.text-danger').remove();
            let formData = new FormData(this);
            let url = $(this).data('banner-id') 
                ? "{{ route('admin.banner.update', ':id') }}".replace(':id', $(this).data('banner-id')) 
                : "{{ route('admin.banner.store') }}";

            $.ajax({
                type: 'POST',
                url: url,
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                    toastr.success(response.message);
                    $('#bannerForm')[0].reset();
                },
                error: function(response) {
                    if (response.responseJSON && response.responseJSON.errors) {
                        $.each(response.responseJSON.errors, function(field_name, error) {
                            $('[name="' + field_name + '"]').after('<span class="text-danger">' + error + '</span>');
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