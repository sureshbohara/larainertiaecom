<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AttributeTerm;
use App\Models\Order;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Mail\OrderStatusUpdate;
use Illuminate\Support\Facades\Mail;
class DefaultController extends Controller
{
    public function getAttributeTerm($attributeId): JsonResponse
    {
        try {
            $options = AttributeTerm::where('attribute_id', $attributeId)->get(['id', 'name']);
            return response()->json(['terms' => $options]);
        } catch (\Exception $e) {
            \Log::error('Failed to fetch attribute terms', ['attribute_id' => $attributeId, 'error' => $e->getMessage()]);
            return response()->json(['error' => 'Failed to fetch attribute terms'], 500);
        }
    }

    public function getOrders(Request $request){
        $filter = $request->input('filter', 'Total');
        $statusFilter = $request->input('status', 'all');
        $paymentMethodFilter = $request->input('payment_method', 'all');
        $paymentStatusFilter = $request->input('payment_status', 'all');

        $baseQuery = Order::query();
        switch ($filter) {
            case 'Today':
            $baseQuery->whereDate('created_at', Carbon::today());
            break;
            case 'This Week':
            $baseQuery->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
            break;
            case 'This Month':
            $baseQuery->whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year);
            break;
            case 'This Year':
            $baseQuery->whereYear('created_at', Carbon::now()->year);
            break;
        }

        $query = clone $baseQuery;

        if ($statusFilter !== 'all') {
            $query->where('status', $statusFilter);
        }
        if ($paymentMethodFilter !== 'all') {
            $query->where('payment_method', $paymentMethodFilter);
        }
        if ($paymentStatusFilter !== 'all') {
            $query->where('payment_status', $paymentStatusFilter);
        }

        $orders = $query->with(['user', 'orderDetails'])->latest()->paginate(15)->appends($request->query());

        $stats = [
            'total_orders'  => (clone $baseQuery)->count(),
            'total_revenue' => (clone $baseQuery)->sum('total'),
            
            'pending_count'  => (clone $baseQuery)->where('status', 'pending')->count(),
            'pending_amount' => (clone $baseQuery)->where('status', 'pending')->sum('total'),
            
            'processing_count'  => (clone $baseQuery)->where('status', 'processing')->count(),
            'processing_amount' => (clone $baseQuery)->where('status', 'processing')->sum('total'),
            
            'shipped_count'  => (clone $baseQuery)->where('status', 'shipped')->count(),
            'shipped_amount' => (clone $baseQuery)->where('status', 'shipped')->sum('total'),
            
            'delivered_count'  => (clone $baseQuery)->where('status', 'delivered')->count(),
            'delivered_amount' => (clone $baseQuery)->where('status', 'delivered')->sum('total'),
            
            'cancelled_count'  => (clone $baseQuery)->where('status', 'cancelled')->count(),
            'cancelled_amount' => (clone $baseQuery)->where('status', 'cancelled')->sum('total'),
        ];

        return view('admin.order.index', compact(
            'orders', 'filter', 'statusFilter', 'paymentMethodFilter', 'paymentStatusFilter', 'stats'
        ));
    }

    


    public function updateOrderStatus(Request $request, Order $order){
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
            'payment_status' => 'required|in:pending,paid,failed,refunded',
        ]);
        $oldStatus = $order->status;
        $newStatus = $request->status;
        if ($newStatus === 'delivered' && $oldStatus !== 'delivered') {
            foreach ($order->orderDetails as $detail) {
                $quantity = $detail->quantity;
                $product = $detail->product;
                if ($product) {
                    if (!empty($detail->product_sku)) {
                        $variant = \App\Models\ProductVariant::where('product_id', $product->id)
                        ->where('sku', $detail->product_sku)
                        ->first();
                        if ($variant) {
                            $variant->stock = max(0, $variant->stock - $quantity);
                            $variant->save();
                        } else {
                            $product->stock = max(0, $product->stock - $quantity);
                            $product->save();
                        }
                    } else {
                        $product->stock = max(0, $product->stock - $quantity);
                        $product->save();
                    }
                }
            }
        }

        $order->update([
            'status' => $newStatus,
            'payment_status' => $request->payment_status,
        ]);
        if ($oldStatus !== $newStatus) {
            try {
                Mail::to($order->shipping_email)->send(
                    new OrderStatusUpdate($order, $oldStatus, $newStatus)
                );
            } catch (\Exception $e) {
                \Log::error('Order Status Email Error: ' . $e->getMessage());
            }
        }

        return redirect()->back()->with('success', 'Order updated successfully!');
    }


    public function destroyOrder(Order $order){
        $order->orderDetails()->delete();
        $order->delete();
        return redirect()->back()->with('success', 'Order deleted successfully!');
    }
}