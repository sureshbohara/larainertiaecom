<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CustomerRequest;
use App\Models\User;
use App\Repositories\CustomerRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use App\Models\FlashSale;
use App\Mail\CustomerOfferMail;
use Illuminate\Support\Facades\Mail;
use App\Models\Setting;
class CustomerController extends Controller
{
    protected $repository;

    public function __construct(CustomerRepository $repository){
        $this->repository = $repository;
        $this->middleware('auth:admin');
        $this->middleware('can:read-customer')->only('index');
        $this->middleware('can:create-customer')->only(['create', 'store']);
        $this->middleware('can:update-customer')->only(['edit', 'update', 'customerStatus']);
        $this->middleware('can:delete-customer')->only('destroy');
    }

    public function index(Request $request): View
    {
        $data['datas'] = $this->repository->all();
        return view('admin.customer.index', $data);
    }

    public function create(): View
    {
        return view('admin.customer.create');
    }

    public function store(CustomerRequest $request){
        try {
            $customer = $this->repository->store($request);
            return response()->json(['message' => __('Customer created successfully'), 'data' => $customer], 201);
        } catch (\Exception $e) {
            Log::error('Failed to create customer', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Failed to create customer.')->withInput();
        }
    }

    public function edit($id): View
    {
        try {
            $customer = $this->repository->find($id);
            return view('admin.customer.create', compact('customer'));
        } catch (\Exception $e) {
            return redirect()->route('customer.index')->with('error', 'Customer not found.');
        }
    }

    public function update(CustomerRequest $request, User $customer){
        try {
            $customer = $this->repository->update($customer, $request);
            return response()->json([
                'status' => 200,
                'message' => __('Customer updated successfully'),
                'data' => $customer,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to update customer', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Failed to update customer.')->withInput();
        }
    }

    public function destroy(Request $request, $id){
        try {
            $customer = $this->repository->find($id);
            $this->repository->delete($customer);
            return redirect()->back()->with('success', 'Customer deleted successfully.');
        } catch (\Exception $e) {
            Log::error('Failed to delete customer: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to delete customer.');
        }
    }

    public function customerStatus(Request $request){
        try {
            $customer = $this->repository->find($request->status_id);
            $newStatus = $customer->toggleStatus();
            return response()->json(['status' => 200, 'message' => 'Status updated successfully.']);
        } catch (\Exception $e) {
            Log::error('Failed to update customer status: ' . $e->getMessage());
            return response()->json(['status' => 500, 'error' => 'Failed to update status.'], 500);
        }
    }



    public function sendOfferEmail(Request $request){
        $setting = Setting::first();

        if (!$setting || !$setting->is_flash) {
            return back()->with('error', 'Flash sale is not active!');
        }

        $request->validate([
            'subject' => 'required|string|max:255',
            'body' => 'required|string',
        ]);
        
        $subject = $request->subject;
        $body = $request->body;
        $flashSales = FlashSale::with('product')
        ->whereBetween('created_at', [$setting->flash_sales_start_date, $setting->flash_sales_end_date])
        ->get()
        ->map(fn($sale) => [
            'name' => $sale->product->name ?? 'No Name',
            'price' => $sale->flash_sale_price ?? 0,
            'image' => $sale->product->image ?? 'default/noimage.png',
        ]);

        if ($flashSales->isEmpty()) {
            return back()->with('error', 'No flash sale products available!');
        }

        User::chunk(100, function ($users) use ($flashSales, $setting, $body) {
            foreach ($users as $user) {
                Mail::to($user->email)->send(new CustomerOfferMail(
                    $setting->flash_sales_title,
                    $body,
                    $user->name,
                    $flashSales,
                    $setting->flash_sales_end_date
                ));
            }
        });
         return response()->json(['status' => 200, 'message' => 'Flash sale emails queued for all customers!']);
    }


}