<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use App\Services\ImageUploadService;
use App\Services\ActivityService;
class AdminProfileController extends Controller
{


    protected $imageUploadService;
    protected $activityService;
    public function __construct(ImageUploadService $imageUploadService,ActivityService $activityService){
        $this->imageUploadService = $imageUploadService;
        $this->activityService = $activityService;
    }

    public function updateProfile(Request $request){
        if ($request->isMethod('post')) {
             $data = $request->all();
             $user = Auth::guard('admin')->user();
             $user->name = $data['name'];
             $user->email = $data['email'];
             $user->address = $data['address'];
             $user->mobile = $data['mobile'];
             $user->details = $data['details'];
             $user->gender = $data['gender'];
             if ($request->hasFile('image')) {
                $imagePath = $this->imageUploadService->updateImage($request->file('image'), $user->image, 'images');
                $user->image = $imagePath;
            }
            $this->activityService->logActivity($request, 'User profile updated');
            $user->save();
            return response()->json(['message' => 'Profile updated successfully!']);
        }
       $adminDetails = Admin::where('email', Auth::guard('admin')->user()->email)->first();
    return view('auth.admin_update_profile', compact('adminDetails'));
   }




     public function changePassword(Request $request){
      if ($request->isMethod('post')) {
         $validator = Validator::make($request->all(), [
            'current_password' => 'required',
            'new_password' => 'required|min:8|different:current_password',
            'confirm_password' => 'required|same:new_password',
         ]);
          if ($validator->fails()) {
             return response()->json(['errors' => $validator->errors()], 422);
          }
          $user = Auth::guard('admin')->user();
          if (!Hash::check($request->current_password, $user->password)) {
             return response()->json(['errors' => ['current_password' => ['Current password is incorrect.']]], 422);
          }
          $user->password = Hash::make($request->new_password);
          $this->activityService->logActivity($request, 'User password updated');
          $user->save();
        return response()->json(['status' => true, 'message' => 'Password updated successfully']);
      }
      return view('auth.admin_update_password');
    }



}