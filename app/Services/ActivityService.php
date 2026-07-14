<?php

namespace App\Services;

use App\Models\UserActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Jenssegers\Agent\Agent;

class ActivityService
{
    /**
     * Create a new user activity log entry.
     *
     * @param Request $request
     * @param string $description
     * @return void
     */
    protected function createActivityLog(Request $request, string $description): void
    {
        $agent = new Agent();

        UserActivity::create([
            'admin_id'    => Auth::guard('admin')->id(),
            'ip_address'  => $request->ip(),
            'device_type' => $agent->isMobile() ? 'mobile' : 'desktop',
            'browser'     => $agent->browser(),
            'os'          => $agent->platform(),
            'user_agent'  => $request->header('User-Agent'),
            'activity'    => $description,
        ]);
    }

    /**
     * Public method to log an activity.
     *
     * @param Request $request
     * @param string $description
     * @return void
     */
    public function logActivity(Request $request, string $description): void
    {
        $this->createActivityLog($request, $description);
    }
}
