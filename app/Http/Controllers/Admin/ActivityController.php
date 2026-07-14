<?php
namespace App\Http\Controllers\Admin;
use App\Services\ActivityService;
use App\Http\Controllers\Controller;
use App\Models\UserActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use DB;
class ActivityController extends Controller
{

    protected $activityService;
    public function __construct(ActivityService $activityService){
        $this->activityService = $activityService;
    }


    public function index(Request $request){
      $activities = UserActivity::with('admin_user')
        ->when($request->admin_id, fn($query) => $query->where('admin_id', $request->admin_id))
        ->when($request->start_date, fn($query) => $query->where('created_at', '>=', $request->start_date))
        ->when($request->end_date, fn($query) => $query->where('created_at', '<=', $request->end_date))
        ->orderBy('created_at', 'desc')
        ->paginate(15);
     return view('admin.user_activities.index', compact('activities'));
   }


     public function activityAllDelete(Request $request){
        try {
            $this->deleteAll();
            return redirect()->back()->with('success', 'All user activities and related translations deleted successfully.');
        } catch (\Exception $e) {
            Log::error('Failed to delete all activities: ' . $e->getMessage(), ['exception' => $e]);
            return redirect()->back()->with('error', 'Failed to delete activities: ' . $e->getMessage());
        }
    }


    private function deleteAll(){
        DB::transaction(function () {
            DB::table('user_activities')
                ->whereExists(function ($query) {
                    $query->select(DB::raw(1))
                        ->from('user_activities');
                })
                ->delete();
            UserActivity::query()->delete();
        });

    }

}