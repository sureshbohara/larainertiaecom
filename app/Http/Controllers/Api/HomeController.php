<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AnalyticsData;
use App\Models\Setting;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Models\PromotionRule;
use App\Models\FlashSale;
use App\Models\Faqs;
use App\Models\Page;
use App\Http\Resources\WebSettingResource;
use App\Http\Resources\BannerResource;
use App\Http\Resources\FlashSaleResource;
use App\Http\Resources\ProductResource;
use App\Http\Resources\CategoryResource;
class HomeController extends Controller
{

    public function getSettingData(){
        $setting = Setting::firstOrFail();
        return response()->json([
            'status' => 200,
            'message' => __('Data retrieved successfully'),
            'datas' => new WebSettingResource($setting),
        ]);
    }
    

    public function getBannerData(){
        $banners = Banner::active()->ordered()->get();
        return response()->json([
            'status' => 200,
            'message' => __('Data retrieved successfully'),
            'datas' => BannerResource::collection($banners),
        ], 200);
    }

    public function getNavbarCategoryData(){
        $navCategories = Category::active()->ordered()->displayedOn('header')->select('id', 'name','display_on','slug','font_icon','meta_keywords','meta_description')->get();
        return response()->json([
            'status' => 200,
            'message' => __('Data retrieved successfully'),
            'datas' => $navCategories,
        ], 200);
    }


    public function getFlashSaleData(){
        $flashSales = FlashSale::with('product')
        ->get()
        ->filter(fn($sale) => $sale->isActive());
        return response()->json([
            'status' => 200,
            'message' => __('Data retrieved successfully'),
            'datas' => FlashSaleResource::collection($flashSales),
        ]);
    }


   public function getLatestProductData(Request $request){
    $flashSaleProductIds = FlashSale::with('product')
        ->get()
        ->filter(fn($sale) => $sale->isActive())
        ->pluck('product_id')
        ->toArray();
   
    $excludeIds = array_unique(array_merge($flashSaleProductIds));
    $limit = $request->input('limit', 100);
    $products = Product::active()
        ->whereNotIn('id', $excludeIds)
        ->orderBy('created_at', 'desc')
        ->paginate($limit);
    return response()->json([
        'status' => 200,
        'message' => __('Data retrieved successfully'),
        'datas' => ProductResource::collection($products),
        'current_page' => $products->currentPage(),
        'last_page' => $products->lastPage(),
        'total' => $products->total(),
    ]);
}



  



   public function getNewProductData(Request $request){
    $flashSaleProductIds = FlashSale::with('product')
        ->get()
        ->filter(fn($sale) => $sale->isActive())
        ->pluck('product_id')
        ->toArray();
    $freePromotionProductIds = PromotionRule::active()
        ->pluck('free_product_id')
        ->toArray();
    $excludeIds = array_unique(array_merge($flashSaleProductIds));
    $limit = $request->input('limit', 150);
    $products = Product::active()
        ->whereNotIn('id', $excludeIds)
        ->orderBy('created_at', 'desc')
        ->paginate($limit);
    return response()->json([
        'status' => 200,
        'message' => __('Data retrieved successfully'),
        'datas' => ProductResource::collection($products),
        'current_page' => $products->currentPage(),
        'last_page' => $products->lastPage(),
        'total' => $products->total(),
    ]);
}






    public function getHomeCategoryData() {
        $homeCategory = Category::active()
        ->ordered()
        ->where('category_type','service')
        ->get();
        return response()->json([
            'status'  => 200,
            'message' => __('Data retrieved successfully'),
            'datas'   => CategoryResource::collection($homeCategory),
        ], 200);
    }




   public function getFaqsData(){
    $faqs = Faqs::where('display_on','Faqs')->ordered()->active()->get();
     return response()->json([
        'status' => 200,
        'message' => 'Faqs retrieved successfully',
        'datas' => $faqs,
    ]);
   }


  public function getCmsData($slug = null){
   $query = Page::whereIn('display_on', ['footer', 'header'])
             ->ordered()
             ->active();
    if($slug){
        $query->where('slug', $slug);
    }
    $cms = $query->get();
    return response()->json([
        'status' => 200,
        'message' => 'CMS retrieved successfully',
        'datas' => $cms,
    ]);
}




  public function analyticsStore(Request $request){
        $data = $request->validate([
            'page_url' => 'required|string',
            'browser' => 'required|string',
            'session_id' => 'required|string',
            'ip_address' => 'required|ip',
        ]);
        $analytics = AnalyticsData::create($data);
        return response()->json(['message' => 'Data saved', 'data' => $analytics], 201);
    }


    

}
