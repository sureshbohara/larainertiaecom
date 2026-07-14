<div class="col-12">
    <table class="table align-middle table-striped table-bordered">
        <thead>
            <tr>
                <th> Image</th>
                <th> Category</th>
                <th> Parent/Subcategories</th>
                <th> Order Level</th>
                <th> Status</th>
                <th> Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($category as $data)
            <tr>
                <td>
                    <img src="{{ $data->image_url }}" alt="{{ $data->name }}" style="width: 50px; height: auto;" class="img-fluid">
                </td>
                <td>{{ $data->name }} - [{{$data['display_on']}}]</td>
                <td>
                    @if ($data->parent)
                    Parent: {{ $data->parent->name }}
                    @elseif ($data->children->isNotEmpty())
                    Subcategories: {{ $data->children->pluck('name')->implode(', ') }}
                    @else
                    <b>Main Category</b>
                    @endif
                </td>
                <td>
                    <input type="number" name="order_level" value="{{ $data->order_level }}" data-id="{{ $data->id }}" class="order-level-input form-control" style="width: 100px;">
                </td>
                <td>

                   <form id="status{{ $data->id }}" action="{{ route('admin.category.status') }}" method="post">
                      @csrf
                      <input type="hidden" value="{{ $data->id }}" name="status_id">
                      <div id="checkbox{{ $data->id }}">
                          <input type="checkbox" {{ $data->status == 1 ? 'checked' : '' }} data-toggle="toggle" data-width="30">
                      </div>
                  </form>
              </td>
              <td>
                <div class="btn-group" role="group" aria-label="Actions">
                    
                    <a href="{{ route('admin.category.edit', $data->id) }}"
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
             
             
             <form action="{{ route('admin.category.destroy', $data['id']) }}" method="POST" id="deleteForm{{ $data['id'] }}" style="display: none;">
                @csrf
                @method('DELETE')
            </form>
        </div>
    </td>
</tr>
@endforeach
</tbody>
</table>


<nav class="float-end mt-0" aria-label="Page navigation">
 {{ $category->appends(request()->except('page'))->links() }}
</nav>

</div>

