 <div class="col-12">
            <table class="table align-middle table-striped table-bordered">
                <thead>
                    <tr>
                      <th> Role</th>
                      <th> Entity</th>
                      <th> Manage</th>
                      <th> Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($datas as $data)
                        @php
                            $permissions = is_string($data->permission) ? json_decode($data->permission, true) : $data->permission;
                            $rowspan = count($permissions);
                            $firstRow = true;
                        @endphp

                        @foreach($permissions as $entity => $actions)
                            <tr>
                                @if($firstRow)
                                    <td rowspan="{{ $rowspan }}">{{ $data->role->name ?? 'N/A' }}</td>
                                @endif

                                <td><strong>{{ ucfirst($entity) }}</strong></td>

                                <td>
                                    @foreach($actions as $action => $value)
                                        @if($value === '1')
                                            <span class="badge bg-success">{{ ucfirst($action) }}</span>
                                        @endif
                                    @endforeach
                                </td>

                                @if($firstRow)
                                    <td rowspan="{{ $rowspan }}">
                                        <div class="btn-group" role="group" aria-label="Actions">
                                            <a href="{{ route('admin.permission.edit', $data['id']) }}"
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
                                        <form action="{{ route('admin.permission.destroy', $data['id']) }}" method="POST" id="deleteForm{{ $data['id'] }}" style="display: none;">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </td>
                                @endif

                                @php $firstRow = false; @endphp
                            </tr>
                        @endforeach
                    @endforeach
                </tbody>
            </table>

            <nav class="float-end mt-0" aria-label="Page navigation">
                @if($datas instanceof \Illuminate\Pagination\LengthAwarePaginator)
                    {{ $datas->appends(Illuminate\Support\Facades\Request::except('page'))->links() }}
                @endif
            </nav>
        </div>