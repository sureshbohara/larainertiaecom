<div class="col-12">
          <table class="table align-middle table-striped table-bordered">
          <thead>
          <tr>
              <th> User Name</th>
              <th>IP Address</th>
              <th> Device</th>
              <th> Browser</th>
              <th> OS</th>
              <th> Activity Description</th>
              <th> Timestamp</th>
            </tr>
          </thead>
          <tbody>
             @foreach($activities as $activity)
              <tr>
                 <td>{{ $activity->admin_user->name ?? 'Unknown User' }}</td>
                <td>{{ $activity->ip_address }}</td>
                <td>{{ $activity->device_type }}</td>
                <td>{{ $activity->browser }}</td>
                <td>{{ $activity->os }}</td>
                <td>{{ $activity->activity }}</td>
                <td>{{ $activity->created_at }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>

      <nav class="float-end mt-0" aria-label="Page navigation">
        @if($activities instanceof \Illuminate\Pagination\LengthAwarePaginator)
         {{ $activities->appends(Illuminate\Support\Facades\Request::except('page'))->links() }}
        @endif
      </nav>
   


</div>