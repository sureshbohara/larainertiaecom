<div class="col-12">
  <table class="table align-middle table-striped table-bordered">
   <thead>
    <tr>
      <th> Coupon Title</th>
      <th> Coupon Code</th>
      <th> Discount</th>
      <th> Usage Limit</th>
      <th> Max Uses/User</th>
      <th> Min Order Amount</th>
      <th> Expiry Date</th>
      <th> Status</th>
      <th> Action</th>
    </tr>
  </thead>

  <tbody>
    @foreach($coupons as $key => $data)
    <tr>
     <td>{{ $data->name }}</td>
     <td>{{ $data->coupon_code }}</td>
     <td>{{ $data->discount_type === 'percentage' ? $data->discount_price . '%' : 'Rs' . number_format($data->discount_price, 2) }}</td>
     <td>{{ $data->usage_limit }}</td>
     <td>{{ $data->max_uses_per_user }}</td>
     <td>{{ 'Rs' . number_format($data->min_order_amount, 2) }}</td>
     <td>{{ $data->exp_date ? $data->exp_date->format('Y-m-d') : '-' }}</td>

     <td>
      <form id="status{{ $data->id }}" action="{{ route('admin.coupon.status') }}" method="post">
        @csrf
        <input type="hidden" value="{{ $data->id }}" name="status_id">
        <div id="checkbox{{ $data->id }}">
          <input type="checkbox" {{ $data->status == 1 ? 'checked' : '' }} data-toggle="toggle" data-width="30">
        </div>
      </form>
    </td>

    <td>
      <div class="btn-group" role="group" aria-label="Actions">
        <a href="{{ route('admin.coupon.edit', $data['id']) }}"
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
  <form action="{{ route('admin.coupon.destroy', $data['id']) }}" method="POST" id="deleteForm{{ $data['id'] }}" style="display: none;">
    @csrf
    @method('DELETE')
  </form>

</td>
</tr>
@endforeach

</tbody>
</table>

<nav class="float-end mt-0" aria-label="Page navigation">
  @if($coupons instanceof \Illuminate\Pagination\LengthAwarePaginator)
  {{ $coupons->appends(Illuminate\Support\Facades\Request::except('page'))->links() }}
  @endif
</nav>



</div>