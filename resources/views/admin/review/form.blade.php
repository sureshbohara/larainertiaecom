@extends('layouts.app')
@section('title', 'System Review')
@section('content')
<main class="page-content">
    <x-breadcrumb :title="'System Review'" :subTitle="'Review Create'" :breadcrumbItems="['Dashboard', 'Review']" />
    <div class="card mb-1">
        <div class="card-header bg-custom text-light d-flex align-items-center justify-content-between py-1">
            <h6 class="mb-0 text-light">{{ isset($review) ? 'Update Review' : 'Create Review' }}</h6>
            <a class="mb-0 btn btn-light" href="{{ route('admin.review.index') }}">
                <i class="bi bi-table"></i> View All Data
            </a>
        </div>
        <div class="card-body w-100 bg-light p-2">
            <form id="reviewForm" method="POST" enctype="multipart/form-data" data-review-id="{{ $review->id ?? '' }}">@csrf
                @if(isset($review))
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
                                        label="Name" 
                                        :value="old('name', isset($review) ? $review->name : '')"  
                                        cols="col-12"
                                        required
                                        placeholder="Enter Full Name"
                                    />
                                    <x-input-field 
                                        type="email" 
                                        name="email" 
                                        label="Email" 
                                        :value="old('email', isset($review) ? $review->email : '')"  
                                        cols="col-12"
                                        placeholder="Enter Email"
                                    />
                                    <x-input-field 
                                        type="text" 
                                        name="address" 
                                        label="Address" 
                                        :value="old('address', isset($review) ? $review->address : '')"  
                                        cols="col-12"
                                        placeholder="Enter Address"
                                    />
                                    <x-input-field 
                                        type="number" 
                                        name="rating" 
                                        label="Rating" 
                                        :value="old('rating', isset($review) ? $review->rating : '')"  
                                        cols="col-12"
                                        placeholder="Enter Rating (e.g., 1-5)"
                                        min="1"
                                        max="5"
                                        required
                                    />
                                    <x-input-field 
                                        type="textarea" 
                                        name="review" 
                                        label="Review Short" 
                                        :value="old('review', isset($review) ? $review->review : '')"  
                                        cols="col-12"
                                        placeholder="Enter Review Text"
                                        required
                                    />
                                    <x-input-field 
                                        type="textarea" 
                                        name="content" 
                                        label="Review Long" 
                                        :value="old('content', isset($review) ? $review->content : '')"  
                                        cols="col-12"
                                        placeholder="Enter Additional Content"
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
                                        :options="['' => 'Choose a Status', '1' => 'Active', '0' => 'In Active']" 
                                        :value="old('status', isset($review) ? $review->status : '')" 
                                        extraClass="form-select" 
                                        cols="col-md-12"
                                        required
                                    />
                                    <x-input-field 
                                        type="select" 
                                        name="display_on" 
                                        label="Display On" 
                                        :options="['Home' => 'Home Page', 'Review' => 'Review Page']" 
                                        :value="old('display_on', isset($review) ? $review->display_on : '')" 
                                        extraClass="form-select" 
                                        cols="col-md-12"
                                        required
                                    />
                                    <x-input-field 
                                        type="number" 
                                        name="order_level" 
                                        label="Order Level" 
                                        :value="old('order_level', isset($review) ? $review->order_level : '')"  
                                        cols="col-12"
                                        required
                                        placeholder="Enter Numeric Order Level"
                                    />
                                    <x-input-field 
                                        type="file" 
                                        name="image" 
                                        label="Review Image" 
                                        cols="col-md-12"
                                        accept="image/*"
                                    />
                                    <div class="col-md-12">
                                        <small class="form-text text-muted">Upload an image file (e.g., PNG, JPG).</small>
                                    </div>
                                    <div class="col-md-12 mt-3">
                                        <img src="{{ isset($review) && $review->image_url ? $review->image_url : asset('default/noimage.png') }}" alt="Profile" class="img-fluid rounded preview" style="max-width: 150px;">
                                    </div>
                                    <div class="col-md-12 mt-3">
                                        <button type="submit" class="btn btn-primary">{{ isset($review) ? 'Save & Update' : 'Create & Save' }} Review</button>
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
    $('#reviewForm').on('submit', function(e) {
        e.preventDefault();
        $('.text-danger').remove();
        const formData = new FormData(this);
        const url = $(this).data('review-id') 
            ? "{{ route('admin.review.update', ':id') }}".replace(':id', $(this).data('review-id')) 
            : "{{ route('admin.review.store') }}";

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