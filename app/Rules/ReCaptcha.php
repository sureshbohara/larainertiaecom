<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Http;
use App\Models\Setting;

class ReCaptcha implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $setting = Setting::find(1);

        if (!$setting || empty($setting->recaptcha_secret_key)) {
            $fail('ReCAPTCHA is not configured properly.');
            return;
        }

        $response = Http::asForm()->post("https://www.google.com/recaptcha/api/siteverify", [
            'secret'   => $setting->recaptcha_secret_key,
            'response' => $value,
            'remoteip' => request()->ip()
        ]);

        if (!($response->json()["success"] ?? false)) {
            $fail('The Google reCAPTCHA verification failed. Please try again.');
        }
    }
}