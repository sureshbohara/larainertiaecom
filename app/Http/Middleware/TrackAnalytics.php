<?php

namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use App\Models\AnalyticsData;
use Session;
class TrackAnalytics
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next){
        $sessionId = Session::getId();
        $userAgent = $request->header('User-Agent');
        $pageUrl = $request->url();
        $ipAddress = $request->ip() ?? '127.0.0.1';
        AnalyticsData::create([
            'page_url' => $pageUrl,
            'browser' => $userAgent,
            'session_id' => $sessionId,
            'ip_address' => $ipAddress
        ]);

        return $next($request);
    }
}
