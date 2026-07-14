<div class="col-12">
    <table class="table align-middle table-striped table-bordered">
        <thead>
            <tr>
                <th> Name</th>
                <th> Description</th>
                <th> Rate</th>
                <th> Region</th>
                <th> Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($taxes as $data)
            <tr>
                <td>{{ $data->name }}</td>
                <td>{{ $data->description }}</td>
                <td>{{ number_format($data->rate, 2) }}%</td>
                <td>{{ $data->region }}</td>
                <td>
                    <div class="btn-group" role="group" aria-label="Actions">
                        <button type="button"
                        class="btn btn-sm btn-danger"
                        data-bs-toggle="tooltip" 
                        data-bs-placement="top" 
                        title="Delete"
                        onclick="confirmDelete(event, 'deleteForm{{ $data->id }}')">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
                <form action="{{ route('admin.tax.destroy', $data->id) }}" 
                  method="POST" 
                  id="deleteForm{{ $data->id }}" 
                  style="display: none;">
                  @csrf
                  @method('DELETE')
              </form>
          </td>
      </tr>
      @empty
      <tr>
        <td colspan="6" class="text-center">No taxes found.</td>
    </tr>
    @endforelse
</tbody>
</table>

</div>