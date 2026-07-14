@extends('layouts.app')
@section('title', 'Collection')
@section('content')
<main class="page-content">
    <x-breadcrumb :title="'Collection Manage'" :subTitle="'Flash Sale'" :breadcrumbItems="['Dashboard', 'Flash Sale']" />

    <div class="card mb-1">
        <div class="card-header bg-custom text-light d-flex align-items-center justify-content-between py-1">
            <h6 class="mb-0 text-light">Flash Sale List</h6>
            <a class="mb-0 btn btn-light" href="{{ route('admin.products.index') }}">
                <i class="bi bi-table"></i> View All Product
            </a>
        </div>

        <div class="card-body w-100 bg-light p-2">
            <div class="row">
                @include('admin.flash_sales.form')
                @include('admin.flash_sales.table')
            </div>
        </div>
    </div>
</main>
@endsection

@push('scripts')

<script type="text/javascript">
    $(document).ready(function() {
        $('#addItems').submit(function(e) {
            e.preventDefault();
            $('.text-danger').remove();
            let formData = new FormData(this);
            $.ajax({
                type: 'POST',
                url: "{{ route('admin.flash.sales.add') }}",
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                    toastr.success(response.msg);
                    window.location.reload();
                },
                error: function(response) {
                    $.each(response.responseJSON.errors, function(field_name, error) {
                        $('[name="' + field_name + '"]').after('<span class="text-danger">' + error + '</span>');
                    });
                    toastr.error('Failed to add product.');
                }
            });
        });


        $('.update-price-input').on('change', function() {
            var input = $(this);
            var productId = input.data('id');
            var discountPrice = input.val();
            var csrfToken = $('meta[name="csrf-token"]').attr('content');
            $.ajax({
                url: '{{ route("admin.flash.sales.price.update") }}',
                type: 'POST',
                data: {
                    _token: csrfToken,
                    id: productId,
                    flash_sale_price: discountPrice
                },
                success: function(response) {
                    if (response.success) {
                        toastr.success('Price updated successfully!');
                    } else {
                        toastr.error('Failed to update price.');
                    }
                },
                error: function() {
                    toastr.error('Failed to update price.');
                }
            });
        });


    });
</script>
@endpush