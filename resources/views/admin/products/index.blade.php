@extends('layouts.app')
@section('title', 'Products')
@section('content')
<main class="page-content">
    <x-breadcrumb :title="'Products Manage'" :subTitle="'Products List'" :breadcrumbItems="['Dashboard', 'Products']" />

    <div class="card mb-1">

        <div class="card-header bg-custom text-light d-flex align-items-center justify-content-between py-1">
            <h6 class="mb-0 text-light">Products List</h6>
             <a class="mb-0 btn btn-light" href="{{route('admin.products.create')}}">
              <i class="bi bi-pencil-square"></i> Create New Data
           </a>
        </div>
        
        <div class="card-body w-100 bg-light p-2">

            <div class="row">
              @include('admin.products.search')
            </div>
            
            <div class="row">
                  @include('admin.products.table')  
            </div>
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script>
  $(document).ready(function() {
    $('input[type="checkbox"]').on('change', function() {
      var checkbox = $(this);
      var statusId = checkbox.closest('form').find('input[name="status_id"]').val();
      $.ajax({
        url: "{{ route('admin.products.status') }}",
        method: "POST",
        data: {
          _token: $('meta[name="csrf-token"]').attr('content'),
          status_id: statusId,
        },
        success: function(response) {
          toastr.success(response.message);
        },
        error: function(xhr, status, error) {
          toastr.error('An error occurred while updating the status');
        }
      });
    });
  });
</script>



<script>
$(document).ready(function() {
    $('.section-type').change(function() {
        var sectionTypeId = $(this).data('section-id');
        var sectionType = $(this).val(); 
        $.ajax({
            url: '{{ route("admin.products.section") }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                id: sectionTypeId,
                is_section: sectionType
            },
            success: function(response) {
                if (response.success) {
                    toastr.success('Section updated successfully!');
                } else {
                    toastr.error('Failed to update Section.');
                }
            },
            error: function(xhr) {
                console.error('Error: ' + xhr.statusText);
                toastr.error('Error updating Section.');
            }
        });
    });
});

</script>

<script>
$(document).ready(function() {
    $('#productType, #categoryId, #searchInput, #statusSelect,#vendorId').on('change', function() {
        $('#filterForm').submit();
    });
});
</script>


@endpush

