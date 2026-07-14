@extends('layouts.app')

@section('title', 'General Settings')

@section('content')
<main class="page-content">
    <x-breadcrumb :title="'Settings'" :subTitle="'General Settings'" :breadcrumbItems="['Dashboard', 'Settings']" />

    <div class="card mb-3">
        <div class="card-header bg-custom text-light d-flex align-items-center justify-content-between py-2">
            <h6 class="mb-0 text-light">Update General Settings</h6>
        </div>

        <div class="card-body bg-light p-2">
            <form id="updateSetting" method="POST" enctype="multipart/form-data">@csrf

                <div class="row">
                    <div class="col-12 col-lg-12">
                        <div class="card border shadow-none h-100">
                            <div class="card-body">
                                <div class="section-title mb-3">
                                    <h5 class="text-primary">General Settings</h5>
                                </div>

                                <div class="row g-3">
                                    <x-input-field 
                                        name="system_name" 
                                        label="System Name" 
                                        type="text" 
                                        placeholder="Enter System Name" 
                                        cols="col-md-4" 
                                        value="{{ old('system_name', $setting->system_name ?? '') }}" 
                                    />
                                    <x-input-field 
                                        name="email" 
                                        label="Email" 
                                        type="email" 
                                        placeholder="Enter Email" 
                                        cols="col-md-4" 
                                        value="{{ old('email', $setting->email ?? '') }}" 
                                    />
                                    <x-input-field 
                                        name="email1" 
                                        label="Secondary Email" 
                                        type="email" 
                                        placeholder="Enter Secondary Email" 
                                        cols="col-md-4" 
                                        value="{{ old('email1', $setting->email1 ?? '') }}" 
                                    />
                                    <x-input-field 
                                        name="phone" 
                                        label="Phone" 
                                        type="tel" 
                                        placeholder="Enter Phone" 
                                        cols="col-md-4" 
                                        value="{{ old('phone', $setting->phone ?? '') }}" 
                                    />
                                    <x-input-field 
                                        name="phone1" 
                                        label="Secondary Phone" 
                                        type="tel" 
                                        placeholder="Enter Secondary Phone" 
                                        cols="col-md-4" 
                                        value="{{ old('phone1', $setting->phone1 ?? '') }}" 
                                    />
                                    <x-input-field 
                                        name="address" 
                                        label="Address" 
                                        type="text" 
                                        placeholder="Enter Address" 
                                        cols="col-md-4" 
                                        value="{{ old('address', $setting->address ?? '') }}" 
                                    />
                                    <x-input-field 
                                        name="opening_hr" 
                                        label="Opening Hours" 
                                        type="text" 
                                        placeholder="Enter Opening Hours" 
                                        cols="col-md-4" 
                                        value="{{ old('opening_hr', $setting->opening_hr ?? '') }}" 
                                    />
                                    <x-input-field 
                                        name="work_hours" 
                                        label="Work Hours" 
                                        type="text" 
                                        placeholder="Enter Work Hours" 
                                        cols="col-md-4" 
                                        value="{{ old('work_hours', $setting->work_hours ?? '') }}" 
                                    />
                                    <x-input-field 
                                        name="footer_copyright" 
                                        label="Footer Copyright" 
                                        type="text" 
                                        placeholder="Enter Footer Copyright" 
                                        cols="col-md-4" 
                                        value="{{ old('footer_copyright', $setting->footer_copyright ?? '') }}" 
                                    />
                                </div>

                                <div class="section-title mt-3 mb-3">
                                    <h5 class="text-primary">Social Media Links</h5>
                                </div>

                                <div class="row g-3">
                                    <x-input-field 
                                        name="facebook" 
                                        label="Facebook" 
                                        type="url" 
                                        placeholder="Enter Facebook URL" 
                                        cols="col-md-4" 
                                        value="{{ old('facebook', $setting->facebook ?? '') }}" 
                                    />
                                    <x-input-field 
                                        name="twitter" 
                                        label="Twitter" 
                                        type="url" 
                                        placeholder="Enter Twitter URL" 
                                        cols="col-md-4" 
                                        value="{{ old('twitter', $setting->twitter ?? '') }}" 
                                    />
                                    <x-input-field 
                                        name="linkedin" 
                                        label="LinkedIn" 
                                        type="url" 
                                        placeholder="Enter LinkedIn URL" 
                                        cols="col-md-4" 
                                        value="{{ old('linkedin', $setting->linkedin ?? '') }}" 
                                    />
                                    <x-input-field 
                                        name="instagram" 
                                        label="Instagram" 
                                        type="url" 
                                        placeholder="Enter Instagram URL" 
                                        cols="col-md-4" 
                                        value="{{ old('instagram', $setting->instagram ?? '') }}" 
                                    />
                                    <x-input-field 
                                        name="youtube" 
                                        label="YouTube" 
                                        type="url" 
                                        placeholder="Enter YouTube URL" 
                                        cols="col-md-4" 
                                        value="{{ old('youtube', $setting->youtube ?? '') }}" 
                                    />
                                    <x-input-field 
                                        name="tiktok" 
                                        label="TikTok" 
                                        type="url" 
                                        placeholder="Enter TikTok URL" 
                                        cols="col-md-4" 
                                        value="{{ old('tiktok', $setting->tiktok ?? '') }}" 
                                    />
                                </div>
                            </div>

                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">Save & Update</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</main>
@endsection