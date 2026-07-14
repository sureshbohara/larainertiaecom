@extends('layouts.app')
@section('title', 'FAQS')
@section('content')
<main class="page-content">
    <x-breadcrumb :title="'System Manage'" :subTitle="'FAQS List'" :breadcrumbItems="['Dashboard', 'FAQS']" />

    <div class="card mb-1">
        <div class="card-header bg-custom text-light d-flex align-items-center justify-content-between py-1">
            <h6 class="mb-0 text-light">FAQ's List</h6>
            <a class="mb-0 btn btn-light" href="{{ route('admin.faqs.create') }}">
                <i class="bi bi-pencil-square"></i> Create New Data
            </a>
        </div>
        
        <div class="card-body w-100 bg-light p-2">
            <div class="row">
                @include('admin.faqs.table')
            </div>
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Status toggle
    $('input[type="checkbox"]').on('change', function() {
        var checkbox = $(this);
        var statusId = checkbox.closest('form').find('input[name="status_id"]').val();
        checkbox.prop('disabled', true);
        $.ajax({
            url: "{{ route('admin.faqs.status') }}",
            method: "POST",
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                status_id: statusId,
            },
            success: function(response) {
                checkbox.prop('disabled', false);
                if (response.status === 200) {
                    toastr.success(response.message);
                } else {
                    toastr.error(response.error || 'Failed to update status');
                }
            },
            error: function(xhr, status, error) {
                checkbox.prop('disabled', false);
                toastr.error('An error occurred while updating the status');
            }
        });
    });

    // Order level update
    $('.order-level-input').on('change', function() {
        var input = $(this);
        var faqsId = input.data('id');
        var value = input.val();
        var csrfToken = $('meta[name="csrf-token"]').attr('content');
        $.ajax({
            url: '{{ route("admin.faqs.order-level") }}',
            type: 'POST',
            data: {
                _token: csrfToken,
                id: faqsId,
                order_level: value
            },
            success: function(response) {
                toastr.success(response.message || 'Updated successfully!');
            },
            error: function(xhr) {
                let errorMessage = 'Error updating order level.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                }
                toastr.error(errorMessage);
                console.error('Error:', xhr);
            }
        });
    });
});
</script>


<script>
$(document).ready(function() {
    $('.faqs-type').change(function() {
        var reviewTypeId = $(this).data('type-id');
        var reviewType = $(this).val(); 
        $.ajax({
            url: '{{ route("admin.faqs.type") }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                id: reviewTypeId,
                display_on: reviewType
            },
            success: function(response) {
                if (response.success) {
                    toastr.success('Display On updated successfully!');
                } else {
                    toastr.error('Failed to update Display On.');
                }
            },
            error: function(xhr) {
                console.error('Error: ' + xhr.statusText);
                toastr.error('Error updating Display On.');
            }
        });
    });
});

</script>

@endpush