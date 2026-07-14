@extends('layouts.app')
@section('title', 'Products Review')

@section('content')
<main class="page-content">
    <x-breadcrumb :title="'Products Manage'" :subTitle="'Products Review'" :breadcrumbItems="['Dashboard', 'Products']" />

    <div class="card mb-1">
        <div class="card-header bg-custom text-light d-flex align-items-center justify-content-between py-1">
            <h5 class="mb-0 fw-bold"> Product Reviews</h5>
            
            <form action="{{ route('admin.products.review') }}" method="GET" class="d-flex gap-2 flex-wrap">
                <select name="status" class="form-select form-select-sm" style="width: 130px;" onchange="this.form.submit()">
                    <option value="">All Status</option>
                    <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Approved</option>
                    <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Pending</option>
                </select>
                <div class="input-group input-group-sm" style="width: 220px;">
                    <input type="text" name="search" class="form-control" placeholder="Search reviewer or text..." value="{{ request('search') }}">
                    <button type="submit" class="btn btn-light border-start-0"><i class="bi bi-search"></i></button>
                </div>
            </form>
        </div>
        <div class="card-body w-100 bg-light p-2">
            <div class="row">
               
             <div class="col-12">
                 <table class="table align-middle table-striped table-bordered">
                    <thead>
                        <tr>
                            <th class="ps-3">Product</th>
                            <th>Reviewer</th>
                            <th>Rating</th>
                            <th>Review Text</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th class="text-center pe-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reviews as $review)
                        <tr>
                            
                            <td class="ps-3">
                                <div class="d-flex align-items-center">
                                    <img src="{{ $review->product ? $review->product->image_url : asset('default/noimage.png') }}" 
                                    alt="Product Image" 
                                    class="rounded me-2 border" 
                                    style="width: 40px; height: 40px; object-fit: cover;">
                                    <div>
                                        <strong class="d-block text-truncate" style="max-width: 150px;" title="{{ $review->product->name ?? 'Deleted Product' }}">
                                            {{ $review->product->name ?? 'Product Deleted' }}
                                        </strong>
                                        <small class="text-muted">{{ $review->product->sku ?? 'N/A' }}</small>
                                    </div>
                                </div>
                            </td>

                            
                            <td>
                                <strong>{{ $review->reviewer_name ?? ($review->user->name ?? 'Guest') }}</strong><br>
                                <small class="text-muted">{{ $review->user->email ?? 'N/A' }}</small>
                            </td>

                            
                            <td>
                                @php $rating = round($review->rating); @endphp
                                <div class="text-warning" title="{{ $review->rating }} / 5 Stars">
                                    @for($i = 1; $i <= 5; $i++)
                                    <i class="bi {{ $i <= $rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                                        @endfor
                                    </div>
                                </td>

                                
                                <td>
                                    <span class="text-truncate d-inline-block text-muted" style="max-width: 250px;" title="{{ $review->review_text }}">
                                        {{ Str::limit($review->review_text, 60) }}
                                    </span>
                                </td>

                                
                                <td>
                                    @if($review->status)
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-3 py-2">Approved</span>
                                    @else
                                    <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 rounded-pill px-3 py-2">Pending</span>
                                    @endif
                                </td>

                                
                                <td>
                                    <small class="d-block">{{ $review->created_at->format('M d, Y') }}</small>
                                    <small class="text-muted">{{ $review->created_at->format('h:i A') }}</small>
                                </td>

                                
                                <td class="text-center pe-3">
                                    <div class="btn-group btn-group-sm">
                                        @if($review->status)
                                        <button class="btn btn-outline-warning" 
                                        onclick="confirmAction(event, 'statusForm{{ $review->id }}', 'Are you sure you want to hide this review?')" 
                                        title="Mark as Pending">
                                        <i class="bi bi-eye-slash"></i>
                                    </button>
                                    @else
                                    <button class="btn btn-outline-success" 
                                    onclick="confirmAction(event, 'statusForm{{ $review->id }}', 'Are you sure you want to approve this review?')" 
                                    title="Approve Review">
                                    <i class="bi bi-check-circle"></i>
                                </button>
                                @endif
                                
                                <button class="btn btn-outline-danger" 
                                onclick="confirmAction(event, 'deleteForm{{ $review->id }}', 'Are you sure you want to delete this review? This cannot be undone!')" 
                                title="Delete Review">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>

                        
                        <form id="statusForm{{ $review->id }}" action="{{ route('admin.products.review.status', $review->id) }}" method="POST" style="display:none;">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="{{ $review->status ? 0 : 1 }}">
                        </form>

                        <form id="deleteForm{{ $review->id }}" action="{{ route('admin.products.review.destroy', $review->id) }}" method="POST" style="display:none;">
                            @csrf
                            @method('DELETE')
                        </form>
                    </td>
                </tr>

                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-5">
                        <i class="bi bi-inbox d-block mb-2" style="font-size: 40px;"></i>
                        No reviews found
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    
    @if($reviews->hasPages())
    <div class="mt-4 d-flex justify-content-end">
        {{ $reviews->appends(request()->query())->links() }}
    </div>
    @endif
</div>
</div>
</div>
</main>

<script>
    function confirmAction(event, formId, message) {
        event.preventDefault();
        if (confirm(message)) {
            document.getElementById(formId).submit();
        }
    }
</script>
@endsection