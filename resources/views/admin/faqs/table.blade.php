<div class="col-12">
    <table class="table align-middle table-striped table-bordered">
        <thead>
           <tr>
                <th> FAQ Question</th>
                <th> Display On</th>
                <th> Order Level</th>
                <th> Status</th>
                <th> Actions</th>
            </tr>

        </thead>
        <tbody>
            @foreach($faqs as $key => $data)
            <tr>
                <td>{{ $data->question }}</td>

                 <td>
                     <select class="form-control faqs-type" name="display_on" data-type-id="{{$data['id']}}">
                      <option value="Home" {{ $data->display_on == 'Home' ? 'selected' : '' }}> Home Home</option>
                      <option value="Faqs" {{ $data->display_on == 'Faqs' ? 'selected' : '' }}> Faqs Page</option>
                    </select>
                  </td>

                <td>
                    <input type="number" name="order_level" value="{{ $data->order_level }}" data-id="{{ $data->id }}" class="order-level-input form-control">
                </td>
                <td>
                    <form id="status{{ $data->id }}" action="{{ route('admin.faqs.status') }}" method="post">
                        @csrf
                        <input type="hidden" value="{{ $data->id }}" name="status_id">
                        <div id="checkbox{{ $data->id }}">
                            <input type="checkbox" {{ $data->status == 1 ? 'checked' : '' }} data-toggle="toggle" data-width="30">
                        </div>
                    </form>
                </td>
                <td>
                    <div class="btn-group" role="group" aria-label="Actions">
                      
                        <a href="{{ route('admin.faqs.edit', $data->id) }}"
                           class="btn btn-sm btn-default"
                           data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                        <button type="button"
                                class="btn btn-sm btn-danger"
                                data-bs-toggle="tooltip" data-bs-placement="top" title="Delete"
                                onclick="confirmDelete(event, 'deleteForm{{ $data->id }}')">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                    <form action="{{ route('admin.faqs.destroy', $data->id) }}" method="POST" id="deleteForm{{ $data->id }}" style="display: none;">
                        @csrf
                        @method('DELETE')
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <nav class="float-end mt-0" aria-label="Page navigation">
        @if($faqs instanceof \Illuminate\Pagination\LengthAwarePaginator)
            {{ $faqs->appends(\Illuminate\Support\Facades\Request::except('page'))->links() }}
        @endif
    </nav>
</div>