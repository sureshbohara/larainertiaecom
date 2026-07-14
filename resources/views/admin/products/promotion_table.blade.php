<div class="col-12 mb-3">
  <table class="table table-bordered table-striped">
    <thead>
      <tr>
        <th>Buy Product</th>
        <th>Buy Quantity</th>
        <th>Free Product</th>
        <th>Free Quantity</th>
        <th>Start Date</th>
        <th>End Date</th>
        <th>Delete</th>
      </tr>
    </thead>
    <tbody>
      @forelse($promotionRules as $rule)
        <tr>
          <td>{{ $rule->product->name ?? 'N/A' }}</td>
          <td><input  type="number" name="buy_qty" value="{{ $rule->buy_qty }}"  data-id="{{ $rule->id }}" class="buy_qty-input form-control" min="1"></td>
          <td>{{ $rule->freeProduct->name ?? 'N/A' }}</td>
          
          <td><input  type="number" name="free_qty" value="{{ $rule->free_qty }}"  data-id="{{ $rule->id }}" class="free_qty-input form-control bg-dark text-light" min="1"  readonly=""></td>
          
          
          <td>{{ $rule->start_date?->format('Y-m-d') ?? 'N/A' }}</td>
          <td>{{ $rule->end_date?->format('Y-m-d') ?? 'N/A' }}</td>
          <td>
             <form action="{{ route('admin.products.free.promotion.delete', $rule->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">@csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger">
                    <i class="bi bi-trash"></i>
                </button>
            </form>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="7" class="text-center">No free promotions found.</td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>
