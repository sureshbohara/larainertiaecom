<?php

namespace App\Providers;

use App\Models\Admin;
use App\Models\Setting;
use App\Policies\PermissionPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Cache;

class AppServiceProvider extends ServiceProvider
{
    protected $policies = [
        Admin::class => PermissionPolicy::class,
    ];

    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();
        $this->registerPolicies();

        $setting = Cache::rememberForever('site_settings', function () {
            return Setting::first();
        });

        View::share('setting', $setting);

        if ($setting) {
            config([
                'mail.default' => $setting->mail_transport ?? 'smtp',
                'mail.mailers.smtp' => [
                    'transport' => $setting->mail_transport ?? 'smtp',
                    'host' => $setting->mail_host,
                    'port' => $setting->mail_port,
                    'encryption' => $setting->mail_encryption,
                    'username' => $setting->mail_username,
                    'password' => $setting->mail_password,
                    'timeout' => null,
                    'local_domain' => env('MAIL_EHLO_DOMAIN'),
                ],
            
                'mail.from' => [
                    'address' => $setting->mail_from,
                    'name' => $setting->mail_from_name,
                ],
            ]);
        }

        $actions = [
            'user' => ['read', 'create', 'update', 'delete'],
            'role' => ['read', 'create', 'update', 'delete'],
            'permission' => ['read', 'create', 'update', 'delete'],
            'setting' => ['read', 'create', 'update', 'delete'],
            'banner' => ['read', 'create', 'update', 'delete'],
            'faqs' => ['read', 'create', 'update', 'delete'],
            'gallery' => ['read', 'create', 'update', 'delete'],
            'review' => ['read', 'create', 'update', 'delete'],
            'page' => ['read', 'create', 'update', 'delete'],
            'category' => ['read', 'create', 'update', 'delete'],
            'brand' => ['read', 'create', 'update', 'delete'],
            'product' => ['read', 'create', 'update', 'delete'],
            'customer' => ['read', 'create', 'update', 'delete'],
            'coupon' => ['read', 'create', 'update', 'delete'],
            'shipping' => ['read', 'create', 'update', 'delete'],
            'tax' => ['read', 'create', 'update', 'delete'],
        ];

        foreach ($actions as $entity => $permissions) {
            foreach ($permissions as $permission) {
                Gate::define(
                    "{$permission}-{$entity}",
                    function (Admin $admin) use ($entity, $permission) {
                        return $admin->role && $admin->role->hasPermission("{$entity}.{$permission}");
                    }
                );
            }
        }
    }
}