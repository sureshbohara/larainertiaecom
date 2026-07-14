@extends('layouts.app')
@section('title', 'Products')
@section('content')
<main class="page-content">
  <x-breadcrumb 
    :title="'Products Manage'" 
    :subTitle="'Product Stock Out'" 
    :breadcrumbItems="['Dashboard', 'Products']" 
  />

  <div class="card mb-3">

    <div class="card-header bg-custom text-light d-flex align-items-center justify-content-between py-2">
      <h6 class="mb-0 text-light">📦 Product Stock Out</h6>
    </div>

    <div class="card-body bg-light p-2">
      <div class="row">
        <div class="col-12">
          <table class="table align-middle table-striped table-bordered">
            <thead>
              <tr>
                <th> SKU</th>
                <th> Product</th>
                <th> Category</th>
                <th> Brand</th>
                <th> Price</th>
                <th> Qty</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($stockOutProducts as $data)
                <tr>
                  <td>{{ $data->sku }}</td>
                  <td>{{ $data->name }}</td>
                  <td>{{ $data->category ? $data->category->name : 'No Category' }}</td>
                  <td>{{ $data->brand ? $data->brand->name : 'No Brand' }}</td>
                  <td>{{ $data->sales_price ? '$' . number_format($data->sales_price, 2) : 'N/A' }}</td>
                  <td>
                    <input 
                      type="number" 
                      name="stock" 
                      value="{{ $data->stock }}" 
                      data-id="{{ $data->id }}" 
                      class="stock-input form-control"
                      min="0"
                    >
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>

          <nav class="float-end mt-2" aria-label="Page navigation">
            {{ $stockOutProducts->appends(request()->except('page'))->links() }}
          </nav>
        </div>
      </div>
    </div>
  </div>
</main>
@endsection

@push('scripts')
<script type="text/javascript">
$(document).ready(function() {
  $('.stock-input').on('change', function() {
    var input = $(this);
    var productId = input.data('id');
    var stock = input.val();
    var csrfToken = $('meta[name="csrf-token"]').attr('content');
    $.ajax({
      url: '{{ route("admin.products.updateStock") }}',
      type: 'POST',
      data: {
        _token: csrfToken,
        id: productId,
        stock: stock
      },
      success: function(response) {
        if (response.success) {
          toastr.success('Stock updated successfully!');
        } else {
          toastr.error('Failed to update stock.');
        }
      },
      error: function(xhr) {
        console.error('Error: ' + xhr.statusText);
        toastr.error('Error updating stock.');
      }
    });
  });
});
</script>
@endpush
