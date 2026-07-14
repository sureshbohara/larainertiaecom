<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AnalyticsData;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
   
    public function dashboard(Request $request)
    {
        
        $analyticsData = AnalyticsData::getRecords($request);

        // Fetch summary statistics
        $totalCustomer = User::getTotalCustomer();
        $totalProduct = Product::getTotalProduct();
        $totalCategory = Category::getTotalCategory();
        $totalBrand = Brand::getTotalBrand();

        // Fetch last week's data
        $totalProductLastWeek = Product::getTotalProductsLastWeek();
        $totalCustomerLastWeek = User::getTotalCustomersLastWeek();
        $totalCategoryLastWeek = Category::getTotalCategoryLastWeek();
        $totalBrandLastWeek = Brand::getTotalBrandLastWeek();


        $viewData = [
            'viewsCount' => $analyticsData['viewsCount'] ?? 0,
            'workSessions' => $analyticsData['workSessions'] ?? 0,
            'visitors' => $analyticsData['visitors'] ?? 0,
            'pageviews' => $analyticsData['pageviews'] ?? 0,
            'bounceRate' => $analyticsData['bounceRate'] ?? 0,
            'topBrowsers' => $analyticsData['topBrowsers'] ?? [],
            'mostVisitedPages' => $analyticsData['mostVisitedPages'] ?? [],
            'totalSessions' => $analyticsData['totalSessions'] ?? 0,
            'hourlyViews' => $analyticsData['hourlyViews'] ?? [],
            
            'totalCustomer' => $totalCustomer ?? 0,
            'totalProduct' => $totalProduct ?? 0,
            'totalCategory' => $totalCategory ?? 0,
            'totalBrand' => $totalBrand ?? 0,
            'totalProductLastWeek' => $totalProductLastWeek ?? 0,
            'totalCustomerLastWeek' => $totalCustomerLastWeek ?? 0,
            'totalCategoryLastWeek' => $totalCategoryLastWeek ?? 0,
            'totalBrandLastWeek' => $totalBrandLastWeek ?? 0,
        ];

        return view('admin.dashboard', $viewData);
    }
}