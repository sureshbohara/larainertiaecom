<?php
namespace App\Services;

use App\Models\Admin;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class AdminAuthService
{
    public function login(array $credentials, bool $remember): array
    {
        $admin = Admin::where('email', $credentials['email'])->first();

        if (!$admin) {
            return ['success' => false, 'message' => 'Account does not exist.', 'data' => null];
        }

        if (!$admin->status) {
            return ['success' => false, 'message' => 'Account is deactivated.', 'data' => null];
        }

        if ($admin->last_login_at && now()->diffInDays($admin->last_login_at) > 30) {
            return ['success' => false, 'message' => 'Your account is inactive due to long absence. Contact support.', 'data' => null];
        }

        if (!Auth::guard('admin')->attempt($credentials, $remember)) {
            return ['success' => false, 'message' => 'Invalid credentials.', 'data' => null];
        }

        $admin->update(['last_login_at' => now()]);
        Session::regenerate();
        return ['success' => true, 'message' => 'Login successful.', 'data' => ['admin_id' => $admin->id]];
    }

   

    public function deleteAccount(): array
    {
        $admin = Auth::guard('admin')->user();
        try {
            $adminId = $admin->id;
            $admin->delete();
            return ['success' => true, 'message' => 'Account deleted successfully.', 'data' => null];
        } catch (\Exception $e) {
            Log::error('Account deletion failed: ' . $e->getMessage(), ['admin_id' => $admin->id]);
            return ['success' => false, 'message' => 'Failed to delete account. Please try again.', 'data' => null];
        }
    }
   
}