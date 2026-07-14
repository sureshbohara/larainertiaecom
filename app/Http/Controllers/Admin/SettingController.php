<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SettingsRequest;
use App\Models\Setting;
use App\Repositories\SettingRepository;
use Auth;
class SettingController extends Controller
{
    private $repository;

    public function __construct(SettingRepository $repository){
        $this->repository = $repository;
    }

    public function show($type){
        $setting = Setting::firstOrFail(); 
        $viewMap = [
            'general' => 'admin.setting.general_settings',
            'media' => 'admin.setting.media_settings',
            'activation' => 'admin.setting.activation_settings',
            'seo' => 'admin.setting.seo_setting',
            'smtp' => 'admin.setting.smtp_settings',
            'google' => 'admin.setting.google_settings',
            'custom-style' => 'admin.setting.custom_css',
            'custom-js' => 'admin.setting.custom_js',
            'custom-html' => 'admin.setting.custom_html',
            'information' => 'admin.setting.information_setting',
            'process' => 'admin.process_setting',

        ];

        if (!array_key_exists($type, $viewMap)) {
            abort(404, 'Invalid settings type');
        }
        return view($viewMap[$type], ['setting' => $setting]);
    }


    public function update(SettingsRequest $request){
        try {
            $this->repository->updateData($request->validated());
            return response()->json(['status' => 200, 'message' => 'Settings updated successfully.']);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'error' => 'Failed to update settings.'], 500);
        }
    }



}