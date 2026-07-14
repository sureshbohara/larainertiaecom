<?php 
  use App\Models\Setting;
  $setting = Setting::find(1);
 ?>
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ $setting->favicon ? asset('storage/' . $setting->favicon) : asset('default/noimage.png') }}" type="image/png" />
    <title>{{ config('app.name', 'Laravel') }} - @yield('title', 'Admin Dashboard')</title>
       @include('layouts.admin.style')
       @yield('styles')
</head>
<body>
    <div class="wrapper">
        @include('layouts.admin.header')
         @include('layouts.admin.sidebar')
        @yield('content')
    </div>
    <!-- Shared Scripts -->
    @include('layouts.admin.scripts')
    @stack('scripts') 
</body>
</html>