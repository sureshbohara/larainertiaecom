<div class="col-12">
    <table class="table align-middle table-striped table-bordered">
        <thead>
            <tr>
                <th> Image</th>
                <th> Brand Name</th>
                <th> Order Level</th>
                 <th>Display On</th>
                <th> Status</th>
                <th> Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($brand as $data)
            <tr>
                <td>
                    <img src="{{ $data->image_url }}" alt="{{ $data->name }}" style="width: 50px; height: auto;" class="img-fluid">
                </td>
                <td>{{ $data->name }}</td>
                <td>
                    <input type="number" name="order_level" value="{{ $data->order_level }}" data-id="{{ $data->id }}" class="order-level-input form-control" style="width: 100px;">
                </td>

                <td>{{ $data->display_on }}</td>

                <td>
                    <form id="status-form-{{ $data->id }}" action="{{ route('admin.brand.status') }}" method="POST">
                        @csrf
                        <input type="hidden" name="status_id" value="{{ $data->id }}">
                        <input type="checkbox" name="status" value="1" {{ $data->status ? 'checked' : '' }} data-toggle="toggle" data-width="80" data-on="On" data-off="Of" class="status-toggle">
                    </form>
                </td>

                <td>
                    <div class="btn-group" role="group" aria-label="Actions">
                        
                        <a href="{{ route('admin.brand.edit', $data->id) }}"
                         class="btn btn-sm btn-default"
                         data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
                         <i class="bi bi-pencil-square"></i>
                     </a>

                     <button type="button"
                     class="btn btn-sm btn-danger"
                     data-bs-toggle="tooltip" data-bs-placement="top" title="Delete"
                     onclick="confirmDelete(event, 'deleteForm{{ $data['id'] }}')">
                     <i class="bi bi-trash"></i>
                 </button>
             </div>
         </div>
         <form action="{{ route('admin.brand.destroy', $data['id']) }}" method="POST" id="deleteForm{{ $data['id'] }}" style="display: none;">
            @csrf
            @method('DELETE')
        </form>
    </td>
</tr>
@endforeach
</tbody>
</table>


<nav class="float-end mt-0" aria-label="Page navigation">
 {{ $brand->appends(request()->except('page'))->links() }}
</nav>

</div>

