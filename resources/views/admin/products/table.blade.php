<div class="col-12">
    <table class="table align-middle table-striped table-bordered">
        <thead>
            <tr>
                <th> Image</th>
                <th> Product</th>
                <th> Category</th>
                <th> Sale Price</th>
                 <th>Stock</th>
                <th> Section</th>
                <th> Status</th>
                <th> Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($products as $data)
            <tr>
                <td>
                    <img src="{{ $data->image_url }}" alt="{{ $data->name }}" style="width: 50px; height: auto;" class="img-fluid">
                </td>

                <td><a href="{{route('front.product.details',$data->slug)}}" target="_blank"> {{ $data->name }} </a></td>

                <td>{{ $data->category ? $data->category->name : 'No Category' }}</td>

                

                <td>
                    {{ $data->sales_price ? '$' . number_format($data->sales_price, 2) : 'N/A' }}
                </td>

                <td>{{ $data->stock }}</td>



                 <td>
                     <select class="form-control section-type" name="is_section" data-section-id="{{$data['id']}}">
                        <option value="Default" {{ $data->is_section == 'Default' ? 'selected' : '' }}> Default </option>
                      <option value="Best Selling" {{ $data->is_section == 'Best Selling' ? 'selected' : '' }}> Best Selling </option>
                      <option value="New Arrivals" {{ $data->is_section == 'New Arrivals' ? 'selected' : '' }}> New Arrivals </option>
                    </select>
                  </td>


                <td>

                    <form id="status-form-{{ $data->id }}" action="{{ route('admin.products.status') }}" method="POST">
                        @csrf
                        <input type="hidden" name="status_id" value="{{ $data->id }}">
                        <input type="checkbox" name="status" value="1" {{ $data->status ? 'checked' : '' }} data-toggle="toggle" data-width="80" data-on="On" data-off="Of" class="status-toggle">
                    </form>

                </td>

                <td>
                    <div class="btn-group" role="group" aria-label="Actions">
                        <!-- Edit Button -->
                        <a href="{{ route('admin.products.edit', $data->id) }}"
                         class="btn btn-sm btn-default"
                         data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
                         <i class="bi bi-pencil-square"></i>

                     </a>


                     

                     

                     <!-- Delete Button -->
                     <button type="button"
                     class="btn btn-sm btn-danger"
                     data-bs-toggle="tooltip" data-bs-placement="top" title="Delete"
                     onclick="confirmDelete(event, 'deleteForm{{ $data->id }}')">
                     <i class="bi bi-trash"></i>
                 </button>

                 <form action="{{ route('admin.products.destroy', $data->id) }}" method="POST" id="deleteForm{{ $data->id }}" style="display: none;">
                    @csrf
                    @method('DELETE')
                </form>
                           
                <a href="{{ route('admin.products.attributes.variants', $data->id) }}"
                 class="btn btn-sm btn-default"
                 data-bs-toggle="tooltip" data-bs-placement="top" title="Product Variants">
                 <i class="bi bi-boxes"></i>
             </a>
          

         </div>
     </td>
 </tr>
 @endforeach
</tbody>
</table>

<nav class="float-end mt-0" aria-label="Page navigation">
    {{ $products->appends(request()->except('page'))->links() }}
</nav>
</div>

