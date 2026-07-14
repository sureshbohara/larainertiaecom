@extends('layouts.app')
@section('title', 'Free Promotion')
@section('content')
<main class="page-content">
  <x-breadcrumb :title="'Products Manage'" :subTitle="'Free Promotion List'" :breadcrumbItems="['Dashboard', 'Free Promotion']" />

  <!-- Select2 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

  <div class="card mb-1">
    <div class="card-header bg-custom text-light d-flex align-items-center justify-content-between py-1">
      <h6 class="mb-0 text-light">Free Promotion Product</h6>
      <a class="mb-0 btn btn-light" href="{{ route('admin.products.index') }}">
        <i class="bi bi-table"></i> View All Data
      </a>
    </div>

    <div class="card-body w-100 bg-light p-2">

      <div class="row">
        @include('admin.products.promotion_form')
      </div>
      <br>
      <div class="row">
        @include('admin.products.promotion_table')
      </div>

    </div>
  </div>
</main>
@endsection

@push('scripts')
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script type="text/javascript">
$(document).ready(function() {
  $('#buyProducts').select2({
    placeholder: "Select buy products",
    allowClear: true,
    width: '100%'
  });

  $('#freeProduct').select2({
    placeholder: "Select free product",
    allowClear: true,
    width: '100%'
  });

  $('#productForm').on('submit', function(e) {
    e.preventDefault();
    $('.text-danger').remove();
    let formData = new FormData(this);
    let url = $(this).attr('action');
    let $btn = $(this).find('button[type="submit"]');
    $btn.prop('disabled', true);

    $.ajax({
      type: 'POST',
      url: url,
      data: formData,
      contentType: false,
      processData: false,
      success: function(response) {
        toastr.success(response.message);
        location.reload();
      },
      error: function(xhr) {
        if (xhr.responseJSON && xhr.responseJSON.errors) {
          $.each(xhr.responseJSON.errors, function(field, errors) {
            if(field.includes('product_id')) {
              $('[name="product_id[]"]').after('<span class="text-danger">' + errors.join(', ') + '</span>');
            } else {
              $('[name="' + field + '"]').after('<span class="text-danger">' + errors.join(', ') + '</span>');
            }
          });
          toastr.error('Please correct the form errors.');
        } else {
          toastr.error(xhr.responseJSON?.message || 'Failed to process the request');
        }
        $btn.prop('disabled', false);
      }
    });
  });

  $('.buy_qty-input, .free_qty-input').on('change', function() {
    var row = $(this).closest('tr');
    var ruleId = $(this).data('id');
    var buyQty = row.find('.buy_qty-input').val();
    var freeQty = row.find('.free_qty-input').val();
    var csrfToken = $('meta[name="csrf-token"]').attr('content');

    $.ajax({
      url: '{{ route("admin.products.free.qty") }}',
      type: 'POST',
      data: {
        _token: csrfToken,
        id: ruleId,
        buy_qty: buyQty,
        free_qty: freeQty
      },
      success: function(response) {
        if (response.success) {
          toastr.success('Quantities updated successfully!');
        } else {
          toastr.error('Failed to update quantities.');
        }
      },
      error: function(xhr) {
        console.error('Error: ' + xhr.statusText);
        toastr.error('Error updating quantities.');
      }
    });
  });

});

</script>
@endpush
