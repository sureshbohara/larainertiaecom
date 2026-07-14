<div class="col-12 col-lg-6 mb-2">
  <div class="card shadow-none  border">
    <form id="addItems" method="post">@csrf
      <div class="card-body row">
        <div class="col-md-12 col-8 mb-3">
          <label class="form-label">Select Product <span class="text-danger">*</span></label>
          <select name="product_id" class="form-control" required>
            <option value="" disabled selected>Select a product</option>
            @foreach($products as $data)
            <option value="{{ $data->id }}">{{ $data->name }} - Current Price : ( {{ $data->sales_price }})</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-6 col-2 mb-3">
          <label class="form-label">Flash Sale Price <span class="text-danger">*</span></label>
          <input type="number" name="flash_sale_price" class="form-control" step="0.01" required>
        </div>
        <div class="col-md-6 col-2 mb-3 d-flex align-items-end">
          <button type="submit" class="btn btn-primary">Add Product</button>
        </div>
      </div>
    </form>

    <table class="table align-middle table-striped">
      <thead>
        <tr>
          <th scope="col">Product Name</th>
          <th scope="col">Offered ($.)</th>
          <th scope="col">Action</th>
        </tr>
      </thead>
      <tbody>

        @foreach($getData as $data)
        <tr>
          <td>{{ $data->product->name }}</td>
          <td>
            <input type="number" name="flash_sale_price" data-id="{{ $data->id }}" class="update-price-input form-control" value="{{ $data->flash_sale_price }}" step="0.01">
          </td>


          <td>
            <div class="btn-group" role="group">

              <button type="button"
              class="btn btn-sm btn-danger"
              data-bs-toggle="tooltip" data-bs-placement="top" title="Delete"
              onclick="confirmDelete(event, 'deleteForm{{ $data['id'] }}')">
              <i class="bi bi-trash"></i>
            </button>

            <form action="{{ route('admin.flash.sales.delete', $data['id']) }}" method="POST" id="deleteForm{{ $data['id'] }}" style="display: none;">
              @csrf
              @method('DELETE')
            </form>



          </div>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>
</div>