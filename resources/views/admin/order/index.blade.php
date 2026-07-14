@extends('layouts.app')
@section('title', 'Manage Orders')

@section('content')
<main class="page-content">

    <x-breadcrumb title="Manage Orders" subTitle="Order List" :breadcrumbItems="['Dashboard', 'Orders']"/>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-custom text-white d-flex align-items-center justify-content-between py-2 flex-wrap gap-2">
            <h5 class="mb-0 fw-bold"><i class="bi bi-box-seam me-2"></i> Manage Orders </h5>

            <div class="d-flex gap-2 flex-wrap">
                <div class="dropdown">
                    <button class="btn btn-light btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-calendar3 me-1"></i> Date: {{ $filter }}
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('admin.orders.index', array_merge(request()->query(), ['filter' => 'Today'])) }}">Today</a></li>
                        <li><a class="dropdown-item" href="{{ route('admin.orders.index', array_merge(request()->query(), ['filter' => 'This Week'])) }}">This Week</a></li>
                        <li><a class="dropdown-item" href="{{ route('admin.orders.index', array_merge(request()->query(), ['filter' => 'This Month'])) }}">This Month</a></li>
                        <li><a class="dropdown-item" href="{{ route('admin.orders.index', array_merge(request()->query(), ['filter' => 'This Year'])) }}">This Year</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="{{ route('admin.orders.index', array_merge(request()->query(), ['filter' => 'Total'])) }}">Total</a></li>
                    </ul>
                </div>

                <div class="dropdown">
                    <button class="btn btn-light btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-funnel me-1"></i> Status: {{ ucfirst($statusFilter) }}
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('admin.orders.index', array_merge(request()->query(), ['status' => 'all'])) }}">All</a></li>
                        @foreach(['pending', 'processing', 'shipped', 'delivered', 'cancelled'] as $s)
                            <li><a class="dropdown-item" href="{{ route('admin.orders.index', array_merge(request()->query(), ['status' => $s])) }}">{{ ucfirst($s) }}</a></li>
                        @endforeach
                    </ul>
                </div>

                <div class="dropdown">
                    <button class="btn btn-light btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-credit-card me-1"></i> Method: {{ $paymentMethodFilter == 'all' ? 'All' : ucfirst(str_replace('_', ' ', $paymentMethodFilter)) }}
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('admin.orders.index', array_merge(request()->query(), ['payment_method' => 'all'])) }}">All</a></li>
                        @foreach(['cod', 'card', 'paypal', 'bank_transfer'] as $m)
                            <li><a class="dropdown-item" href="{{ route('admin.orders.index', array_merge(request()->query(), ['payment_method' => $m])) }}">{{ ucfirst(str_replace('_', ' ', $m)) }}</a></li>
                        @endforeach
                    </ul>
                </div>

                <div class="dropdown">
                    <button class="btn btn-light btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-wallet2 me-1"></i> Payment: {{ ucfirst($paymentStatusFilter) }}
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('admin.orders.index', array_merge(request()->query(), ['payment_status' => 'all'])) }}">All</a></li>
                        @foreach(['pending', 'paid', 'failed', 'refunded'] as $ps)
                            <li><a class="dropdown-item" href="{{ route('admin.orders.index', array_merge(request()->query(), ['payment_status' => $ps])) }}">{{ ucfirst($ps) }}</a></li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

        <div class="card-body bg-light p-4">

            <div class="row g-3 mb-4">
                <div class="col-md-6 col-xl-4">
                    <div class="card border-start border-4 border-primary shadow-sm h-100 bg-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <p class="small text-uppercase text-secondary fw-bold mb-0">Total</p>
                                <i class="bi bi-bag-check text-primary fs-4"></i>
                            </div>
                            <h4 class="fw-bold mb-0">
                                {{ $stats['total_orders'] }} 
                                <span class="text-muted fs-6">- ${{ number_format($stats['total_revenue'], 2) }}</span>
                            </h4>
                            <p class="small text-muted mt-1 mb-0">Orders & Revenue</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-4">
                    <div class="card border-start border-4 border-warning shadow-sm h-100 bg-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <p class="small text-uppercase text-secondary fw-bold mb-0">Pending</p>
                                <i class="bi bi-hourglass-split text-warning fs-4"></i>
                            </div>
                            <h4 class="fw-bold mb-0">
                                {{ $stats['pending_count'] }} 
                                <span class="text-muted fs-6">- ${{ number_format($stats['pending_amount'], 2) }}</span>
                            </h4>
                            <p class="small text-muted mt-1 mb-0">Orders & Revenue</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-4">
                    <div class="card border-start border-4 border-info shadow-sm h-100 bg-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <p class="small text-uppercase text-secondary fw-bold mb-0">Processing</p>
                                <i class="bi bi-gear text-info fs-4"></i>
                            </div>
                            <h4 class="fw-bold mb-0">
                                {{ $stats['processing_count'] }} 
                                <span class="text-muted fs-6">- ${{ number_format($stats['processing_amount'], 2) }}</span>
                            </h4>
                            <p class="small text-muted mt-1 mb-0">Orders & Revenue</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-4">
                    <div class="card border-start border-4 border-secondary shadow-sm h-100 bg-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <p class="small text-uppercase text-secondary fw-bold mb-0">Shipped</p>
                                <i class="bi bi-truck text-secondary fs-4"></i>
                            </div>
                            <h4 class="fw-bold mb-0">
                                {{ $stats['shipped_count'] }} 
                                <span class="text-muted fs-6">- ${{ number_format($stats['shipped_amount'], 2) }}</span>
                            </h4>
                            <p class="small text-muted mt-1 mb-0">Orders & Revenue</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-4">
                    <div class="card border-start border-4 border-success shadow-sm h-100 bg-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <p class="small text-uppercase text-secondary fw-bold mb-0">Delivered</p>
                                <i class="bi bi-check-circle text-success fs-4"></i>
                            </div>
                            <h4 class="fw-bold mb-0">
                                {{ $stats['delivered_count'] }} 
                                <span class="text-muted fs-6">- ${{ number_format($stats['delivered_amount'], 2) }}</span>
                            </h4>
                            <p class="small text-muted mt-1 mb-0">Orders & Revenue</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-4">
                    <div class="card border-start border-4 border-danger shadow-sm h-100 bg-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <p class="small text-uppercase text-secondary fw-bold mb-0">Cancelled</p>
                                <i class="bi bi-x-circle text-danger fs-4"></i>
                            </div>
                            <h4 class="fw-bold mb-0">
                                {{ $stats['cancelled_count'] }} 
                                <span class="text-muted fs-6">- ${{ number_format($stats['cancelled_amount'], 2) }}</span>
                            </h4>
                            <p class="small text-muted mt-1 mb-0">Orders & Revenue</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="table-responsive bg-white rounded shadow-sm">
               <table class="table align-middle table-striped table-bordered">
                    <thead>
                        <tr>
                            <th class="ps-3">Order #</th>
                            <th>Products</th>
                            <th>Customer</th>
                            <th>Contact</th>
                            <th>Shipping Address</th>
                            <th>Total</th>
                            <th>Payment Method</th>
                            <th>Payment Status</th>
                            <th>Order Status</th>
                            <th>Date</th>
                            <th class="text-center pe-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $statusColors = [
                                'pending' => 'bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25',
                                'processing' => 'bg-info bg-opacity-10 text-info border border-info border-opacity-25',
                                'shipped' => 'bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25',
                                'delivered' => 'bg-success bg-opacity-10 text-success border border-success border-opacity-25',
                                'cancelled' => 'bg-danger bg-opacity-10 text-white border border-danger border-opacity-25',
                            ];
                            $payStatusColors = [
                                'pending' => 'bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25',
                                'paid' => 'bg-success bg-opacity-10 text-success border border-success border-opacity-25',
                                'failed' => 'bg-danger bg-opacity-10 text-white border border-danger border-opacity-25',
                                'refunded' => 'bg-info bg-opacity-10 text-info border border-info border-opacity-25',
                            ];
                        @endphp

                        @forelse($orders as $order)
                        <tr class="border-bottom">
                            <td class="ps-3"><strong>{{ $order->order_number }}</strong></td>
                            
                      
                            <td style="min-width: 200px;">
                                @if($order->orderDetails->isNotEmpty())
                                    <ul class="list-unstyled mb-0 small">
                                        @foreach($order->orderDetails as $item)
                                            <li class="mb-1">
                                                <strong>{{ $item->quantity }}x</strong> {{ \Illuminate\Support\Str::limit($item->product_name, 35) }}
                                            </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <span class="text-muted">No items</span>
                                @endif
                            </td>

                            <td>
                                <strong>{{ $order->shipping_name }}</strong><br>
                                <small class="text-muted">{{ $order->user->name ?? 'Guest' }}</small>
                            </td>
                            <td>
                                <small><i class="bi bi-envelope text-muted"></i> {{ $order->shipping_email }}</small><br>
                                <small><i class="bi bi-phone text-muted"></i> {{ $order->shipping_phone }}</small>
                            </td>
                            <td><small class="text-muted">{{ \Illuminate\Support\Str::limit($order->shipping_address, 35) }}</small></td>
                            <td><strong class="text-dark">${{ number_format($order->total ?? 0, 2) }}</strong></td>
                            
                            <td>
                                <span class="badge bg-light text-dark border rounded-pill px-3 py-2">
                                    {{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}
                                </span>
                            </td>
                            <td>
                                <span class="badge rounded-pill px-3 py-2 {{ $payStatusColors[$order->payment_status] ?? 'bg-light text-dark border' }}">
                                    {{ ucfirst($order->payment_status) }}
                                </span>
                            </td>
                            <td>
                                <span class="badge rounded-pill px-3 py-2 {{ $statusColors[$order->status] ?? 'bg-light text-dark border' }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td>
                                <small class="d-block">
                                    {{ $order->created_at->format('M d, Y') }}
                                </small>
                                <small class="text-muted">{{ $order->created_at->format('h:i A') }}</small>
                            </td>
                            <td class="text-center pe-3">
                                <div class="btn-group btn-group-sm">
                                    <button class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#statusModal{{ $order->id }}" title="Change Status">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <button class="btn btn-outline-danger" onclick="confirmDelete(event, 'deleteForm{{ $order->id }}')" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                                <form id="deleteForm{{ $order->id }}" action="{{ route('admin.orders.destroy', $order->id) }}" method="POST" style="display:none;">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>

                        <div class="modal fade" id="statusModal{{ $order->id }}" tabindex="-1">
                            <div class="modal-dialog modal-sm modal-dialog-centered">
                                <div class="modal-content border-0 shadow">
                                    <form action="{{ route('admin.orders.status', $order->id) }}" method="POST">
                                        @csrf
                                        <div class="modal-header bg-success text-white">
                                            <h5 class="modal-title"><i class="bi bi-pencil-square me-2"></i> Update Order</h5>
                                            <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p class="mb-3 text-muted">Order: <strong class="text-dark">{{ $order->order_number }}</strong></p>
                                            
                                            <div class="mb-3">
                                                <label class="form-label fw-bold small">Order Status</label>
                                                <select name="status" class="form-select" required>
                                                    @foreach(['pending', 'processing', 'shipped', 'delivered', 'cancelled'] as $s)
                                                        <option value="{{ $s }}" @if($order->status == $s) selected @endif>{{ ucfirst($s) }}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label fw-bold small">Payment Status</label>
                                                <select name="payment_status" class="form-select" required>
                                                    @foreach(['pending', 'paid', 'failed', 'refunded'] as $ps)
                                                        <option value="{{ $ps }}" @if($order->payment_status == $ps) selected @endif>{{ ucfirst($ps) }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="modal-footer bg-light">
                                            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-success btn-sm"><i class="bi bi-check-circle me-1"></i> Update</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        @empty
                        <tr>
       
                            <td colspan="11" class="text-center text-muted py-5">
                                <i class="bi bi-inbox d-block mb-2" style="font-size: 40px;"></i>
                                No orders found
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($orders->hasPages())
            <div class="mt-4 d-flex justify-content-end">
                {{ $orders->appends(request()->query())->links() }}
            </div>
            @endif

        </div>
    </div>

</main>

<script>
    function confirmDelete(event, formId) {
        event.preventDefault();
        if (confirm('Are you sure you want to delete this order? This action cannot be undone!')) {
            document.getElementById(formId).submit();
        }
    }
</script>
@endsection