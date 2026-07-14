@extends('layouts.app')
@section('title', 'System Coupons')
@section('content')
<main class="page-content">
    <x-breadcrumb :title="'System Coupons'" :subTitle="'Coupon Create'" :breadcrumbItems="['Dashboard', 'Coupons']" />

    <div class="card mb-1">
        <div class="card-header bg-custom text-light d-flex align-items-center justify-content-between btn-add py-1">
            <h6 class="mb-0 text-light">{{ isset($coupon) ? 'Update Coupon' : 'Create Coupon' }}</h6>
            <a class="mb-0 btn btn-light" href="{{ route('admin.coupon.index') }}">
                <i class="bi bi-table"></i> View All Data
            </a>
        </div>

        <div class="card-body w-100 bg-light p-2">
            <form id="couponForm" method="POST" enctype="multipart/form-data" action="{{ isset($coupon) ? route('admin.coupon.update', $coupon->id) : route('admin.coupon.store') }}">
                @csrf
                @if(isset($coupon))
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
                                    label="Coupon Name" 
                                    :value="old('name', isset($coupon) ? $coupon->name : '')"  
                                    cols="col-12"
                                    placeholder="Enter Coupon Name"
                                    required
                                    />

                                    <x-input-field 
                                    type="text" 
                                    name="coupon_code" 
                                    label="Coupon Code" 
                                    :value="old('coupon_code', isset($coupon) ? $coupon->coupon_code : '')"  
                                    cols="col-12"
                                    placeholder="Enter Coupon Code"
                                    required
                                    />

                                    <x-input-field 
                                    type="number" 
                                    name="usage_limit" 
                                    label="Usage Limit" 
                                    :value="old('usage_limit', isset($coupon) ? $coupon->usage_limit : '')"  
                                    cols="col-12"
                                    placeholder="Enter Usage Limit"
                                    />

                                    <x-input-field 
                                    type="number" 
                                    name="max_uses_per_user" 
                                    label="Max Uses Per User" 
                                    :value="old('max_uses_per_user', isset($coupon) ? $coupon->max_uses_per_user : '')"  
                                    cols="col-12"
                                    placeholder="Enter Max Uses Per User"
                                    />

                                    <x-input-field 
                                    type="select" 
                                    name="discount_type" 
                                    label="Discount Type" 
                                    :options="[
                                    'percentage' => 'Percentage',
                                    'fixed' => 'Fixed Amount',
                                    ]" 
                                    value="{{ old('discount_type', isset($coupon) ? $coupon->discount_type : '') }}" 
                                    extraClass="form-select" 
                                    cols="col-md-12"
                                    required
                                    placeholder="Choose a Discount Type"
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
                                    '0' => 'Inactive',
                                    ]" 
                                    value="{{ old('status', isset($coupon) ? $coupon->status : '') }}" 
                                    extraClass="form-select" 
                                    cols="col-md-12"
                                    required
                                    placeholder="Choose a Status"
                                    />

                                    <x-input-field 
                                    type="number" 
                                    name="discount_price" 
                                    label="Discount Amount" 
                                    :value="old('discount_price', isset($coupon) ? $coupon->discount_price : '')"  
                                    cols="col-12"
                                    required
                                    placeholder="Enter Discount Amount"
                                    />

                                    <x-input-field 
                                    type="number" 
                                    name="min_order_amount" 
                                    label="Minimum Order Amount" 
                                    :value="old('min_order_amount', isset($coupon) ? $coupon->min_order_amount : '')"  
                                    cols="col-12"
                                    placeholder="Enter Minimum Order Amount"
                                    />

                                    <x-input-field 
                                    type="date" 
                                    name="start_date" 
                                    label="Start Date" 
                                    :value="old('start_date', isset($coupon) ? $coupon->start_date : '')"  
                                    cols="col-12"
                                    placeholder="Select Start Date"
                                    />

                                    <x-input-field 
                                    type="date" 
                                    name="exp_date" 
                                    label="Expiration Date" 
                                    :value="old('exp_date', isset($coupon) ? $coupon->exp_date : '')"  
                                    cols="col-12"
                                    required
                                    placeholder="Select Expiration Date"
                                    />

                                    <div class="col-md-12 mt-3">
                                        <button type="submit" class="btn btn-primary">
                                            {{ isset($coupon) ? 'Save & Update' : 'Create & Save' }} Coupon
                                        </button>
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
        $('#couponForm').on('submit', function(e) {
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
                    window.location.href = "{{ route('admin.coupon.index') }}";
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