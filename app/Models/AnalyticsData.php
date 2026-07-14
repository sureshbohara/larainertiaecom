<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
class AnalyticsData extends Model
{
    use HasFactory;

    protected $table = 'analytics_data';
    protected $fillable = ['session_id', 'browser', 'page_url', 'created_at'];

    public static function getRecords(Request $request){
        $filter = $request->input('filter', 'All');
        $viewsCount = 0;
        $workSessions = 0;
        $visitors = 0;
        $pageviews = 0;
        $bounceRate = 0;
        $topBrowsers = [];
        $mostVisitedPages = [];
        $hourlyViews = [];
        // Fetch data based on the selected filter
        switch ($filter) {
            case 'Today':
                $viewsCount = self::whereDate('created_at', Carbon::today())->count();
                $workSessions = self::whereDate('created_at', Carbon::today())->distinct('session_id')->count();
                $visitors = $workSessions;
                $pageviews = $viewsCount;
                $bounceRate = self::calculateBounceRate(Carbon::today());
                $hourlyViews = self::getHourlyData(Carbon::today());
                break;
            case 'Yesterday':
                $viewsCount = self::whereDate('created_at', Carbon::yesterday())->count();
                $workSessions = self::whereDate('created_at', Carbon::yesterday())->distinct('session_id')->count();
                $visitors = $workSessions;
                $pageviews = $viewsCount;
                $bounceRate = self::calculateBounceRate(Carbon::yesterday());
                $hourlyViews = self::getHourlyData(Carbon::yesterday());
                break;
            case 'This Week':
                $viewsCount = self::whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->count();
                $workSessions = self::whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->distinct('session_id')->count();
                $visitors = $workSessions;
                $pageviews = $viewsCount;
                $bounceRate = self::calculateBounceRate(Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek());
                $hourlyViews = self::getHourlyData(Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek());
                break;
            default: // 'All'
                $viewsCount = self::count();
                $workSessions = self::distinct('session_id')->count();
                $visitors = $workSessions;
                $pageviews = $viewsCount;
                $bounceRate = self::calculateBounceRate();
                $hourlyViews = self::getHourlyData();
                break;
        }
        // Get top browsers (This could be optimized)
        $topBrowsers = self::select('browser', DB::raw('count(*) as count'))
            ->groupBy('browser')
            ->orderByDesc('count')
            ->take(5)
            ->get();
        // Get most visited pages
        $mostVisitedPages = self::select('page_url', DB::raw('count(*) as pageviews'))
            ->groupBy('page_url')
            ->orderByDesc('pageviews')
            ->take(5)
            ->get();
        // Total sessions
        $totalSessions = self::distinct('session_id')->count();
        return [
            'viewsCount' => $viewsCount,
            'workSessions' => $workSessions,
            'visitors' => $visitors,
            'pageviews' => $pageviews,
            'bounceRate' => $bounceRate,
            'topBrowsers' => $topBrowsers,
            'mostVisitedPages' => $mostVisitedPages,
            'totalSessions' => $totalSessions,
            'hourlyViews' => $hourlyViews
        ];
    }


    public static function getHourlyData($startDate = null, $endDate = null){
        // Set default values if no date range is provided
        $startDate = $startDate ?? Carbon::today();
        $endDate = $endDate ?? Carbon::today();
        // Ensure that the timezone is set to Asia/Kathmandu
        $startDate->setTimezone('Asia/Kathmandu');
        $endDate->setTimezone('Asia/Kathmandu');
        // Initialize the hourlyViews array
        $hourlyViews = [];
        // Loop through each hour of the day and get the count of views
        for ($i = 0; $i < 24; $i++) {
            $startOfHour = $startDate->copy()->setHour($i)->minute(0)->second(0);
            $endOfHour = $startDate->copy()->setHour($i)->minute(59)->second(59);

            // Count the views for this hour range
            $hourlyViews[] = self::whereBetween('created_at', [$startOfHour, $endOfHour])->count();
        }
        return $hourlyViews;
    }

    public static function calculateBounceRate($startDate = null, $endDate = null){
        // Build the base query
        $query = self::select('session_id')
            ->groupBy('session_id')
            ->havingRaw('count(*) = 1'); 
        // Filter by date range if provided
        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [$startDate, $endDate]);
        }
        // Count the bounce sessions
        $bounceSessions = $query->count();
        // Calculate total sessions
        $totalSessions = self::distinct('session_id')->count();
        // Calculate the bounce rate as a percentage
        return ($totalSessions > 0) ? ($bounceSessions / $totalSessions) * 100 : 0;
    }
    
}
