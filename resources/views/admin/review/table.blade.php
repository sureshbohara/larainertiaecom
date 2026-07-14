<div class="col-12">
          <table class="table align-middle table-striped table-bordered">
          <thead>
            <tr>
              <th> Image</th>
              <th> Name</th>
              <th> Rating</th>
              <th> Order Level</th>
              <th> Display On</th>
              <th> Status</th>
              <th> Action</th>
            </tr>

          </thead>
          <tbody>
            @foreach($review as $key => $data)
            <tr>
              <td><img src="{{$data['image_url']}}" alt="{{$data['name']}}" style="width: 50px;"></td>
              <td>{{$data['name']}}</td>
              <td>
                @for($i = 1; $i <= 5; $i++)
                  <span class="bi {{ $data->rating >= $i ? 'bi-star-fill' : 'bi-star' }}" style="font-size: 1.5rem; color: #4f8f4f;"></span>
                @endfor
              </td>
              
              <td><input type="number" name="order_level" value="{{ $data->order_level }}" data-id="{{ $data->id }}" class="order-level-input form-control"></td>

               <td>
                     <select class="form-control review-type" name="display_on" data-type-id="{{$data['id']}}">
                      <option value="Home" {{ $data->display_on == 'Home' ? 'selected' : '' }}> Home Page</option>
                      <option value="Review" {{ $data->display_on == 'Review' ? 'selected' : '' }}> Review Page</option>
                    </select>
                  </td>

              <td>
                <form id="status{{ $data->id }}" action="{{ route('admin.review.status') }}" method="post">
                  @csrf
                  <input type="hidden" value="{{ $data->id }}" name="status_id">
                  <div id="checkbox{{ $data->id }}">
                      <input type="checkbox" {{ $data->status == 1 ? 'checked' : '' }} data-toggle="toggle" data-width="30">
                  </div>
              </form>
              </td>
             <td>
                  <div class="btn-group" role="group" aria-label="Actions">
                    <a href="{{ route('admin.review.edit', $data['id']) }}"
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
                  <form action="{{ route('admin.review.destroy', $data['id']) }}" method="POST" id="deleteForm{{ $data['id'] }}" style="display: none;">
                    @csrf
                    @method('DELETE')
                  </form>

                </td>
            </tr>
            @endforeach

          </tbody>
        </table>

      <nav class="float-end mt-0" aria-label="Page navigation">
        @if($review instanceof \Illuminate\Pagination\LengthAwarePaginator)
         {{ $review->appends(Illuminate\Support\Facades\Request::except('page'))->links() }}
        @endif
      </nav>
   


</div>