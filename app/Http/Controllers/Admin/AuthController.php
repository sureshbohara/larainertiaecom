<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;


use App\Http\Requests\AdminLoginRequest;
use App\Services\AdminAuthService;
use App\Services\ActivityService;
class AuthController extends Controller
{

    protected $authService;
    protected $activityService;
    public function __construct(AdminAuthService $authService,ActivityService $activityService){
        $this->authService = $authService;
        $this->activityService = $activityService;
    }

    public function showAdminLoginForm(){
        return view('auth.admin_login');
    }

    public function adminLoginSubmit(AdminLoginRequest $request){
        $result = $this->authService->login($request->validated(), $request->filled('remember'));
        $this->activityService->logActivity($request, 'User logged in');
        return response()->json([
            'success' => $result['success'],
            'message' => $result['message'],
            'data' => $result['success'] ? [
                'role_id' => Auth::guard('admin')->user()->role_id,
                'name' => Auth::guard('admin')->user()->name,
            ] : null,
        ], $result['success'] ? 200 : 401);
    }



     public function adminLogout(Request $request){
       $this->activityService->logActivity($request, 'User logged out');
       Auth::guard('admin')->logout();
       $request->session()->invalidate();
       $request->session()->regenerateToken();
      return redirect()->route('admin.login')->with('success', 'Logged out successfully.');
    }


    public function deleteAccount(Request $request){
        $admin = Auth::guard('admin')->user();
        $result = $this->authService->deleteAccount();
        $this->activityService->logActivity($request, 'User account deleted');
        if (!$result['success']) {
            return back()->withErrors(['error' => $result['message']]);
        }
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        $request->session()->flash('success', 'Your account has been deleted successfully');
        return redirect()->route('admin.login');
    }




}