<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Order;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;

class UserController extends Controller
{


    public function login(Request $request){
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'remember' => 'boolean',
        ]);

        if (Auth::attempt(
            ['email' => $request->email, 'password' => $request->password],
            $request->boolean('remember')
        )) {
            $request->session()->regenerate();
            return redirect()->intended('/')->with('success', 'Welcome back, ' . Auth::user()->name . '!');
        }

        throw ValidationException::withMessages([
            'email' => ['The provided credentials do not match our records.'],
        ]);
    }

    public function register(Request $request){
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:255',
            'password' => 'required|string|min:6|confirmed',
        ]);
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);
        return redirect('/')->with('success', 'Account created successfully! Welcome, ' . $user->name . '.');
    }

    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/')->with('success', 'Logged out successfully!');
    }

    public function userAccount(){
        $user = Auth::user();
        $totalOrders = Order::where('user_id', $user->id)->count();
        $pendingOrders = Order::where('user_id', $user->id)->whereIn('status', ['pending', 'processing'])->count();
        $totalSpent = Order::where('user_id', $user->id)->where('payment_status', 'paid')->sum('total');
        
        $orders = Order::where('user_id', $user->id)
            ->withCount('orderDetails')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
            
        $orderStats = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $count = Order::where('user_id', $user->id)
                ->whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->count();
            $orderStats[] = [
                'month' => $month->format('M'),
                'count' => $count
            ];
        }

        return Inertia::render('Account', [
            'user' => $user,
            'totalOrders' => $totalOrders,
            'pendingOrders' => $pendingOrders,
            'totalSpent' => $totalSpent,
            'orders' => $orders,
            'orderStats' => $orderStats,
        ]);
    }

    public function updateProfile(Request $request){
        $user = Auth::user();
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
        ]);

        $user->update($request->only('name', 'email', 'phone', 'address'));
    }

    public function updatePassword(Request $request){
        $user = Auth::user();
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:6|confirmed',
        ]);

        if (!Hash::check($request->current_password, $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => ['Current password is incorrect.']
            ]);
        }
        $user->update(['password' => Hash::make($request->password)]);
    }

    

    public function trackOrder(Request $request, $orderNumber = null){
        $order = null;
        $trackingUpdates = [];
        $searchOrderNumber = $orderNumber ?: $request->input('order_number');

        if ($searchOrderNumber) {
            $order = Order::where('order_number', $searchOrderNumber)
                ->with('orderDetails') 
                ->first();
            if ($order) {
                $trackingUpdates = $this->generateTrackingUpdates($order);
            }
        }
        $statusSteps = ['pending', 'processing', 'shipped', 'delivered'];
        $pageTitle = 'Track Order';
        return Inertia::render('OrderTrack', [
            'order' => $order,
            'trackingUpdates' => $trackingUpdates,
            'statusSteps' => $statusSteps,
            'pageTitle' => $pageTitle,
        ]);
    }

    private function generateTrackingUpdates($order){
        $updates = [];
        $baseDate = $order->created_at->copy();
        $updates[] = [
            'status' => 'pending',
            'date' => $baseDate->format('M d, Y h:i A'),
            'description' => 'Order placed successfully'
        ];
        if (in_array($order->status, ['processing', 'shipped', 'delivered'])) {
            $updates[] = [
                'status' => 'processing',
                'date' => $baseDate->copy()->addHours(rand(2, 6))->format('M d, Y h:i A'),
                'description' => 'Order is being prepared'
            ];
        }
        if (in_array($order->status, ['shipped', 'delivered'])) {
            $updates[] = [
                'status' => 'shipped',
                'date' => $baseDate->copy()->addDays(rand(1, 2))->format('M d, Y h:i A'),
                'description' => 'Order has been shipped'
            ];
        }
        if ($order->status === 'delivered') {
            $updates[] = [
                'status' => 'delivered',
                'date' => $baseDate->copy()->addDays(rand(3, 5))->format('M d, Y h:i A'),
                'description' => 'Order delivered successfully'
            ];
        }
        return $updates;
    }
}