<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use App\Models\Category;
use Illuminate\Http\Request;
use Inertia\Middleware;
use Illuminate\Support\Facades\Cache;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    public function share(Request $request): array
    {
        $setting = Cache::rememberForever('site_settings', function () {
            return Setting::first();
        });

        $footerCategories = Cache::rememberForever('footer_categories', function () {
            return Category::whereNull('parent_id')->active()    
                ->ordered()  
                ->select('id', 'name', 'slug', 'image')
                ->take(7)
                ->get();
        });

        return array_merge(parent::share($request), [
            'auth' => [
                'user' => $request->user(),
            ],
            'flash' => [
                'success' => $request->session()->get('success'),
                'error'   => $request->session()->get('error'),
                'info'    => $request->session()->get('info'),
            ],
            'setting' => $setting ? [
                'system_name' => $setting->system_name,
                'logo' => $setting->logo,
                'favicon' => $setting->favicon ?? null,
                'email' => $setting->email ?? null,
                'extra_email' => $setting->extra_email ?? null,
                'phone' => $setting->phone ?? null,
                'extra_phone' => $setting->extra_phone ?? null,
                'address' => $setting->address ?? null,
                'facebook' => $setting->facebook ?? null,
                'twitter' => $setting->twitter ?? null,
                'instagram' => $setting->instagram ?? null,
                'youtube' => $setting->youtube ?? null,
                'title3' => $setting->title3 ?? null,
                'sub_title3' => $setting->sub_title3 ?? null,
                'info1' => $setting->info1 ?? null,
                'info2' => $setting->info2 ?? null,
                'footer_gateway_img' => $setting->footer_gateway_img ?? null,
                'bg_image' => $setting->bg_image ?? null,
            ] : null,
            'footerCategories' => $footerCategories,
        ]);
    }
}