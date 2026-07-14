@extends('layouts.app')
@section('title', 'Shipping')
@section('content')
<main class="page-content">
    <x-breadcrumb :title="'System Shipping'" :subTitle="'Shipping List'" :breadcrumbItems="['Dashboard', 'Shipping']" />

    <div class="card mb-1">
        <div class="card-header bg-custom text-light d-flex align-items-center justify-content-between py-1">
            <h6 class="mb-0 text-light">Shipping List</h6>
            <a class="mb-0 btn btn-light" href="#">
                <i class="bi bi-pencil-square"></i> Create New Data
            </a>
        </div>
        
        <div class="card-body w-100 bg-light p-2">
            <div class="row">
                <div class="col-12 col-lg-4">
                    <div class="card border shadow-none h-100">
                        <div class="card-body">
                            <div class="row">
                                @include('admin.shippings.form')
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-8">
                    <div class="card border shadow-none h-100">
                        <div class="card-body">
                            <div class="row">
                                @include('admin.shippings.table')
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#shippingForm').on('submit', function(e) {
            e.preventDefault();
            $('.text-danger').remove();
            let $submitButton = $(this).find('button[type="submit"]');
            $submitButton.prop('disabled', true);
            let formData = new FormData(this); 
            $.ajax({
                type: 'POST',
                url: "{{ route('admin.shipping.store') }}",
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                    if (response && response.status === 200 && response.message) {
                        toastr.success(response.message);
                        $('#shippingForm')[0].reset();
                        setTimeout(() => {
                            window.location.reload();
                        }, 1000);
                    } else {
                        toastr.error('Unexpected response from server');
                    }
                },
                error: function(xhr) {
                    let errorMessage = 'Failed to process the request';
                    if (xhr.responseJSON) {
                        if (xhr.responseJSON.errors) {
                            $.each(xhr.responseJSON.errors, function(field_name, error) {
                                $('[name="' + field_name + '"]').after('<span class="text-danger">' + error + '</span>');
                            });
                            errorMessage = 'Please correct the form errors.';
                        } else if (xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }
                    }
                    toastr.error(errorMessage);
                },
                complete: function() {
                    $submitButton.prop('disabled', false);
                }
            });
        });
    });
</script>
@endpush