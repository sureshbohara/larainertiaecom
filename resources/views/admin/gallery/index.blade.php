@extends('layouts.app')
@section('title', 'Gallery')
@section('content')
<main class="page-content">
    <x-breadcrumb :title="'System Manage'" :subTitle="'Gallery List'" :breadcrumbItems="['Dashboard', 'Gallery']" />

    <div class="card mb-1">
        <div class="card-header bg-custom text-light d-flex align-items-center justify-content-between py-1">
            <h6 class="mb-0 text-light">Gallery List</h6>
            <a class="mb-0 btn btn-light" href="{{ route('admin.gallery.create') }}">
                <i class="bi bi-pencil-square"></i> Create New Data
            </a>
        </div>
        
        <div class="card-body w-100 bg-light p-2">
            <div class="row">
                @include('admin.gallery.table')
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
        const checkbox = $(this);
        const statusId = checkbox.closest('form').find('input[name="status_id"]').val();
        checkbox.prop('disabled', true);
        $.ajax({
            url: "{{ route('admin.gallery.status') }}",
            method: "POST",
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                status_id: statusId,
            },
            success: function(response) {
                checkbox.prop('disabled', false);
                toastr[response.status === 200 ? 'success' : 'error'](response.message || 'Failed to update status');
            },
            error: function() {
                checkbox.prop('disabled', false);
                toastr.error('An error occurred while updating the status');
            }
        });
    });

    // Order level update
    $('.order-level-input').on('change', function() {
        const input = $(this);
        $.ajax({
            url: '{{ route("admin.gallery.order-level") }}',
            type: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                id: input.data('id'),
                order_level: input.val()
            },
            success: function(response) {
                toastr.success(response.message || 'Updated successfully!');
            },
            error: function(xhr) {
                toastr.error(xhr.responseJSON?.message || 'Error updating order level.');
            }
        });
    });

    // Gallery type update
    $('.gallery-type').on('change', function() {
        $.ajax({
            url: '{{ route("admin.gallery.type") }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                id: $(this).data('type-id'),
                display_on: $(this).val()
            },
            success: function(response) {
                toastr[response.success ? 'success' : 'error']('Display On ' + (response.success ? 'updated successfully!' : 'failed to update.'));
            },
            error: function() {
                toastr.error('Error updating Display On.');
            }
        });
    });
});
</script>
@endpush