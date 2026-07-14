@extends('layouts.app')
@section('title', 'Social Media Settings')
@section('content')
<main class="page-content">
    <x-breadcrumb :title="'Settings'" :subTitle="'Social Media'" :breadcrumbItems="['Dashboard', 'Settings']" />

    <div class="card mb-3">
        <div class="card-header bg-custom text-light d-flex align-items-center justify-content-between py-2">
            <h6 class="mb-0">Update Google & Facebook Settings</h6>
        </div>

        <div class="card-body w-100 bg-light p-2">
            <form id="updateSetting" method="POST">
                @csrf
                <div class="row">
                    <div class="col-12">
                        <div class="card border shadow-none h-100">
                            <div class="card-body">
                                <div class="section-title mt-2 mb-2">
                                    <h5 class="text-primary">Google & Facebook Settings</h5>
                                    <p class="text-muted">Configure the Google reCAPTCHA, Facebook Login, and Google Analytics settings below.</p>
                                </div>

                                <div class="row">
                                    <!-- Google reCAPTCHA -->
                                    <x-input-field
                                        id="recaptcha_site_key"
                                        name="recaptcha_site_key"
                                        label="reCAPTCHA Site Key"
                                        type="text"
                                        placeholder="Enter reCAPTCHA Site Key"
                                        value="{{ old('recaptcha_site_key', $setting->recaptcha_site_key) }}"
                                        cols="col-12 col-md-6"
                                        :error="$errors->first('recaptcha_site_key')"
                                    />

                                    <x-input-field
                                        id="recaptcha_secret_key"
                                        name="recaptcha_secret_key"
                                        label="reCAPTCHA Secret Key"
                                        type="text"
                                        placeholder="Enter reCAPTCHA Secret Key"
                                        value="{{ old('recaptcha_secret_key', $setting->recaptcha_secret_key) }}"
                                        cols="col-12 col-md-6"
                                        :error="$errors->first('recaptcha_secret_key')"
                                    />

                                    <x-input-field
                                        id="is_recaptcha"
                                        name="is_recaptcha"
                                        label="Enable Google reCAPTCHA"
                                        type="checkbox"
                                        :options="['1' => 'Enable Google reCAPTCHA']"
                                        value="{{ old('is_recaptcha', $setting->is_recaptcha) }}"
                                        cols="col-12"
                                        :error="$errors->first('is_recaptcha')"
                                    >
                                        <small class="form-text text-muted">Enable or disable Google reCAPTCHA for form validation.</small>
                                    </x-input-field>

                                    <!-- Facebook Settings -->
                                    <x-input-field
                                        id="facebook_client_id"
                                        name="facebook_client_id"
                                        label="Facebook Client ID"
                                        type="text"
                                        placeholder="Enter Facebook Client ID"
                                        value="{{ old('facebook_client_id', $setting->facebook_client_id) }}"
                                        cols="col-12 col-md-4"
                                        :error="$errors->first('facebook_client_id')"
                                    />

                                    <x-input-field
                                        id="facebook_client_secret"
                                        name="facebook_client_secret"
                                        label="Facebook Client Secret"
                                        type="text"
                                        placeholder="Enter Facebook Client Secret"
                                        value="{{ old('facebook_client_secret', $setting->facebook_client_secret) }}"
                                        cols="col-12 col-md-4"
                                        :error="$errors->first('facebook_client_secret')"
                                    />

                                    <x-input-field
                                        id="facebook_redirect"
                                        name="facebook_redirect"
                                        label="Facebook Redirect URI"
                                        type="text"
                                        placeholder="Enter Facebook Redirect URI"
                                        value="{{ old('facebook_redirect', $setting->facebook_redirect) }}"
                                        cols="col-12 col-md-4"
                                        :error="$errors->first('facebook_redirect')"
                                    />

                                    <x-input-field
                                        id="is_facebook"
                                        name="is_facebook"
                                        label="Enable Facebook Login"
                                        type="checkbox"
                                        :options="['1' => 'Enable Facebook Login']"
                                        value="{{ old('is_facebook', $setting->is_facebook) }}"
                                        cols="col-12"
                                        :error="$errors->first('is_facebook')"
                                    >
                                        <small class="form-text text-muted">Enable or disable Facebook Login integration.</small>
                                    </x-input-field>

                                    <!-- Google Settings -->
                                    <x-input-field
                                        id="google_client_id"
                                        name="google_client_id"
                                        label="Google Client ID"
                                        type="text"
                                        placeholder="Enter Google Client ID"
                                        value="{{ old('google_client_id', $setting->google_client_id) }}"
                                        cols="col-12 col-md-4"
                                        :error="$errors->first('google_client_id')"
                                    />

                                    <x-input-field
                                        id="google_client_secret"
                                        name="google_client_secret"
                                        label="Google Client Secret"
                                        type="text"
                                        placeholder="Enter Google Client Secret"
                                        value="{{ old('google_client_secret', $setting->google_client_secret) }}"
                                        cols="col-12 col-md-4"
                                        :error="$errors->first('google_client_secret')"
                                    />

                                    <x-input-field
                                        id="google_redirect"
                                        name="google_redirect"
                                        label="Google Redirect URI"
                                        type="text"
                                        placeholder="Enter Google Redirect URI"
                                        value="{{ old('google_redirect', $setting->google_redirect) }}"
                                        cols="col-12 col-md-4"
                                        :error="$errors->first('google_redirect')"
                                    />

                                    <x-input-field
                                        id="is_google"
                                        name="is_google"
                                        label="Enable Google Login"
                                        type="checkbox"
                                        :options="['1' => 'Enable Google Login']"
                                        value="{{ old('is_google', $setting->is_google) }}"
                                        cols="col-12"
                                        :error="$errors->first('is_google')"
                                    >
                                        <small class="form-text text-muted">Enable or disable Google Login integration.</small>
                                    </x-input-field>

                                    <!-- Analytics Settings -->
                                    <x-input-field
                                        id="google_analytic_id"
                                        name="google_analytic_id"
                                        label="Google Analytics ID"
                                        type="text"
                                        placeholder="Enter Google Analytics ID"
                                        value="{{ old('google_analytic_id', $setting->google_analytic_id) }}"
                                        cols="col-12 col-md-6"
                                        :error="$errors->first('google_analytic_id')"
                                    />

                                    <x-input-field
                                        id="facebook_analytic_id"
                                        name="facebook_analytic_id"
                                        label="Facebook Analytics ID"
                                        type="text"
                                        placeholder="Enter Facebook Analytics ID"
                                        value="{{ old('facebook_analytic_id', $setting->facebook_analytic_id) }}"
                                        cols="col-12 col-md-6"
                                        :error="$errors->first('facebook_analytic_id')"
                                    />
                                </div>
                            </div>

                            <div class="card-footer bg-light border-0">
                                <button type="submit" class="btn btn-primary" id="submitBtn">Save & Update</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</main>


@endsection