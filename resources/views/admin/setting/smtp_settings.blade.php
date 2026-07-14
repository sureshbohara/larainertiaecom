@extends('layouts.app')
@section('title', 'SMTP Settings')
@section('content')
<main class="page-content">
    <x-breadcrumb :title="'Settings'" :subTitle="'SMTP Settings'" :breadcrumbItems="['Dashboard', 'Settings']" />

    <div class="card mb-3">
        <div class="card-header bg-custom text-light d-flex align-items-center justify-content-between py-2">
            <h6 class="mb-0 text-light">Update SMTP Settings</h6>
        </div>

        <div class="card-body bg-light p-2">
            <form id="updateSetting" method="POST" enctype="multipart/form-data">@csrf
                <div class="row">
                    <!-- Left Column: Form Fields -->
                    <div class="col-md-6">
                        <div class="card border shadow-none h-100">
                            <div class="card-body">
                                <div class="section-title mb-4">
                                    <p>Configure your SMTP mail settings below to enable email functionality.</p>
                                </div>

                                <!-- Transport -->
                                <x-input-field 
                                    name="mail_transport" 
                                    label="Transport" 
                                    type="text" 
                                    placeholder="Enter Mail Transport (e.g., smtp)"
                                    value="{{ old('mail_transport', $setting->mail_transport ?? '') }}" 
                                    required 
                                />

                                <!-- Host -->
                                <x-input-field 
                                    name="mail_host" 
                                    label="Host" 
                                    type="text" 
                                    placeholder="Enter Mail Host (e.g., smtp.mailtrap.io)"
                                    value="{{ old('mail_host', $setting->mail_host ?? '') }}" 
                                    required 
                                />

                                <!-- Port -->
                                <x-input-field 
                                    name="mail_port" 
                                    label="Port" 
                                    type="number" 
                                    placeholder="Enter Port (e.g., 587)"
                                    value="{{ old('mail_port', $setting->mail_port ?? '') }}" 
                                    required 
                                />

                                <!-- Username -->
                                <x-input-field 
                                    name="mail_username" 
                                    label="Username" 
                                    type="text" 
                                    placeholder="Enter SMTP Username"
                                    value="{{ old('mail_username', $setting->mail_username ?? '') }}" 
                                    required 
                                />

                                <!-- Password -->
                                <x-input-field 
                                    name="mail_password" 
                                    label="Password" 
                                    type="text" 
                                    placeholder="Enter SMTP Password"
                                    value="{{ old('mail_password', $setting->mail_password ?? '') }}" 
                                    required 
                                />

                                <!-- Encryption -->
                                <x-input-field 
                                    name="mail_encryption" 
                                    label="Encryption" 
                                    type="text" 
                                    placeholder="Enter Encryption (e.g., tls)"
                                    value="{{ old('mail_encryption', $setting->mail_encryption ?? '') }}" 
                                    required 
                                />

                                <!-- From Email -->
                                <x-input-field 
                                    name="mail_from" 
                                    label="From Email" 
                                    type="email" 
                                    placeholder="Enter From Email (e.g., info@yourdomain.com)"
                                    value="{{ old('mail_from', $setting->mail_from ?? '') }}" 
                                    required 
                                />

                                <!-- From Name -->
                                <x-input-field 
                                    name="mail_from_name" 
                                    label="From Name" 
                                    type="text" 
                                    placeholder="Enter From Name (e.g., Your Company Name)"
                                    value="{{ old('mail_from_name', $setting->mail_from_name ?? '') }}" 
                                    required 
                                />

                                <!-- SMTP Check -->
                                <div class="mb-3">
                                    <label for="smtp_check" class="form-label">SMTP Check</label>
                                    <select class="form-control" name="smtp_check" id="smtp_check" required>
                                        <option value="1" {{ old('smtp_check', $setting->smtp_check ?? 1) == 1 ? 'selected' : '' }}>Enabled</option>
                                        <option value="0" {{ old('smtp_check', $setting->smtp_check ?? 1) == 0 ? 'selected' : '' }}>Disabled</option>
                                    </select>
                                    <small class="form-text text-muted">Enable or disable SMTP server check.</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Instructions -->
                    <div class="col-md-6">
                        <div class="card border shadow-none h-100">
                            <div class="card-body">
                                <h5 class="mb-4">📧 SMTP Configuration Guidelines</h5>

                                <div class="alert alert-danger">
                                    <strong>⚠️ Warning:</strong> Incorrect settings may prevent emails from being sent (e.g., order emails, user registration, or newsletters).
                                </div>

                                <!-- Section: TLS / Non-SSL -->
                                <h6 class="text-primary mt-4">🔒 Non-SSL (TLS)</h6>
                                <ul class="list-group mb-3">
                                    <li class="list-group-item">Mail Driver: <strong>sendmail</strong> (if issues occur)</li>
                                    <li class="list-group-item">Mail Host: <strong>[Your Server Host]</strong></li>
                                    <li class="list-group-item">Mail Port: <strong>587</strong></li>
                                    <li class="list-group-item">Encryption: <strong>tls</strong></li>
                                </ul>

                                <!-- Section: SSL -->
                                <h6 class="text-success mt-4">🛡️ SSL</h6>
                                <ul class="list-group mb-3">
                                    <li class="list-group-item">Mail Driver: <strong>sendmail</strong> (if issues occur)</li>
                                    <li class="list-group-item">Mail Host: <strong>[Your Server Host]</strong></li>
                                    <li class="list-group-item">Mail Port: <strong>465</strong></li>
                                    <li class="list-group-item">Encryption: <strong>ssl</strong></li>
                                </ul>

                                <!-- Section: Gmail -->
                                <h6 class="text-danger mt-4">📨 Gmail SMTP</h6>
                                <ul class="list-group">
                                    <li class="list-group-item">Host: <strong>smtp.gmail.com</strong></li>
                                    <li class="list-group-item">Port: <strong>587 (TLS)</strong> / <strong>465 (SSL)</strong></li>
                                    <li class="list-group-item">Username: <strong>yourname@gmail.com</strong></li>
                                    <li class="list-group-item">Password: <strong>[Your App Password]</strong></li>
                                    <li class="list-group-item">Encryption: <strong>tls</strong> or <strong>ssl</strong></li>
                                    <li class="list-group-item">From Email: <strong>yourname@gmail.com</strong></li>
                                    <li class="list-group-item text-warning">
                                        Ensure <strong>2FA is enabled</strong> and generate an <strong>App Password</strong> from Google Account Security.
                                    </li>
                                </ul>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Form Submit Button -->
                <div class="card-footer mt-3">
                    <button type="submit" class="btn btn-primary">Save & Update</button>
                </div>
            </form>
        </div>
    </div>
</main>
@endsection
