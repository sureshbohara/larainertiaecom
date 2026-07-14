<div class="col-12">
          <table class="table align-middle table-striped table-bordered">
          <thead>
            <tr>
              <th> Gallery Image</th>
              <th> Gallery Title</th>
              <th> Order Level</th>
              <th> Display On</th>
              <th> Status</th>
              <th> Action</th>
            </tr>

          </thead>
          <tbody>
            @foreach($gallery as $key => $data)
            <tr>
              <td><img src="{{$data['image_url']}}" alt="{{$data['name']}}" style="width: 50px;"></td>
              <td>{{$data['name']}}</td>
              
              <td><input type="number" name="order_level" value="{{ $data->order_level }}" data-id="{{ $data->id }}" class="order-level-input form-control"></td>

               <td>
                     <select class="form-control gallery-type" name="display_on" data-type-id="{{$data['id']}}">
                      <option value="Home" {{ $data->display_on == 'Home' ? 'selected' : '' }}> Home Home</option>
                      <option value="Gallery" {{ $data->display_on == 'Gallery' ? 'selected' : '' }}> Gallery Page</option>
                    </select>
                  </td>

              <td>
                <form id="status{{ $data->id }}" action="{{ route('admin.gallery.status') }}" method="post">
                  @csrf
                  <input type="hidden" value="{{ $data->id }}" name="status_id">
                  <div id="checkbox{{ $data->id }}">
                      <input type="checkbox" {{ $data->status == 1 ? 'checked' : '' }} data-toggle="toggle" data-width="30">
                  </div>
              </form>
              </td>
             <td>
                  <div class="btn-group" role="group" aria-label="Actions">
                    <a href="{{ route('admin.gallery.edit', $data['id']) }}"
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
                  <form action="{{ route('admin.gallery.destroy', $data['id']) }}" method="POST" id="deleteForm{{ $data['id'] }}" style="display: none;">
                    @csrf
                    @method('DELETE')
                  </form>

                </td>
            </tr>
            @endforeach

          </tbody>
        </table>

      <nav class="float-end mt-0" aria-label="Page navigation">
        @if($gallery instanceof \Illuminate\Pagination\LengthAwarePaginator)
         {{ $gallery->appends(Illuminate\Support\Facades\Request::except('page'))->links() }}
        @endif
      </nav>
   


</div>