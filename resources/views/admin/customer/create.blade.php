@extends('layouts.app')
@section('title', 'System User')
@section('content')
<main class="page-content">
    <x-breadcrumb :title="'System User'" :subTitle="'User Create'" :breadcrumbItems="['Dashboard', 'User']" />

    <div class="card mb-1">
        <div class="card-header bg-custom text-light d-flex align-items-center justify-content-between btn-add py-1">
            <h6 class="mb-0 text-light">{{ isset($admin) ? 'Update System User' : 'Create System User' }}</h6>
            <a class="mb-0 btn btn-light" href="{{ route('admin.users.index') }}">
                <i class="bi bi-table"></i> View All Data
            </a>
        </div>

        <div class="card-body w-100 bg-light p-2">
            @include('admin.customer.form')
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script type="text/javascript">
    $(document).ready(function() {
        $('#customerForm').on('submit', function(e) {
            e.preventDefault();
            $('.text-danger').remove();
            let formData = new FormData(this);
            let url = $(this).data('customer-id') 
                ? "{{ route('admin.customer.update', ':id') }}".replace(':id', $(this).data('customer-id')) 
                : "{{ route('admin.customer.store') }}";

            $.ajax({
                type: 'POST',
                url: url,
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                     toastr.success(response.message);
                     setTimeout(() => {
                        window.location.href = '{{ route("admin.customer.index") }}';
                    }, 1000);
                },
                error: function(response) {
                    if (response.responseJSON && response.responseJSON.errors) {
                        $.each(response.responseJSON.errors, function(field_name, error) {
                            $('[name="' + field_name + '"]').after('<span class="text-danger">' + error + '</span>');
                        });
                    } else {
                         toastr.error(response.error || 'Failed to update');
                    }
                }
            });
        });

    });
</script>
@endpush