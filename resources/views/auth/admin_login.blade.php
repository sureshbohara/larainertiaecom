<?php 
  use App\Models\Setting;
  $setting = Setting::find(1);
 ?>
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ $setting->favicon ? asset('storage/' . $setting->favicon) : asset('default/noimage.png') }}" type="image/png" />
    <title>Carolines House of Fragrances Admin Login</title>
     @include('layouts.admin.style')
</head>
<body>
    <div class="wrapper">
        <main class="authentication-content">
            <div class="container-fluid">
                <div class="authentication-card">
                    <div class="card shadow rounded-0 overflow-hidden">
                        <div class="row g-0">
                            <div class="col-lg-6 bg-light d-flex align-items-center justify-content-center">
                                <img src="{{ $setting->logo ? asset('storage/' . $setting->logo) : asset('default/noimage.png') }}" class="img-fluid" alt="Website Logo" style="width: 80%;">
                            </div>
                            <div class="col-lg-6">
                                <div class="card-body p-4 p-sm-5">
                                    <h5 class="card-title">Sign In</h5>
                                    <p class="card-text">See your growth and get consulting support!</p>
                                    <form class="form-body" method="POST" id="adminLoginForm">@csrf
                                        <div class="login-separater text-center">
                                            <span>SIGN IN WITH EMAIL</span>
                                            <hr>
                                        </div>

                                        <div class="row g-3">
                                            <div class="col-12">
                                                <label class="form-label">Email Address</label>
                                                <input type="email" name="email" class="form-control radius-30 ps-5" placeholder="Email Address">
                                            </div>

                                            <div class="col-12">
                                                <label class="form-label">Enter Password</label>
                                                <input type="password" id="password" name="password" class="form-control radius-30 ps-5" placeholder="Enter Password">
                                                <span class="passwordShow" onclick="togglePasswordVisibility()">
                                                    <i class="bi bi-eye-slash" id="eye"></i>
                                                </span>
                                            </div>

                                            <div class="col-6">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" name="remember_me" id="rememberMe">
                                                    <label class="form-check-label" for="rememberMe">Remember Me</label>
                                                </div>
                                            </div>

                                            <div class="col-12">
                                                <div class="d-grid">
                                                    <button type="submit" class="btn btn-primary radius-30">Sign In</button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
     @include('layouts.admin.scripts')
    <script>
    function togglePasswordVisibility() {
        const passwordField = document.getElementById("password");
        const eyeIcon = document.getElementById("eye");
        const isPasswordVisible = passwordField.type === "text";
        passwordField.type = isPasswordVisible ? "password" : "text";
        eyeIcon.className = isPasswordVisible ? "bi bi-eye-slash" : "bi bi-eye";
    }
   </script>
    
    <script>
    document.addEventListener("DOMContentLoaded", function () {
    const rememberedEmail = localStorage.getItem('remembered_email');
    const rememberedPassword = localStorage.getItem('remembered_password');
    if (rememberedEmail && rememberedPassword) {
        document.querySelector('input[name="email"]').value = rememberedEmail;
        document.querySelector('input[name="password"]').value = rememberedPassword;
        document.querySelector('input[name="remember_me"]').checked = true;
    }
    $('#adminLoginForm').on('submit', function(e) {
        e.preventDefault();
        let formData = new FormData(this);
        const rememberMe = document.getElementById('rememberMe').checked;
        $.ajax({
            type: 'POST',
            url: "{{ route('admin.login.submit') }}",
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                if (rememberMe) {
                    const email = document.querySelector('input[name="email"]').value;
                    const password = document.querySelector('input[name="password"]').value;
                    localStorage.setItem('remembered_email', email);
                    localStorage.setItem('remembered_password', password);
                } else {
                    localStorage.removeItem('remembered_email');
                    localStorage.removeItem('remembered_password');
                }
                toastr.success(response.message);
                window.location.href = "/admin/dashboard";
            },
            error: function(response) {
                $('.text-danger').remove();
                $.each(response.responseJSON.errors, function(field_name, error) {
                    $('[name="' + field_name + '"]').after('<span class="text-strong text-danger">' + error + '</span>');
                });
                toastr.error(response.responseJSON.message || 'An error occurred.');
            }
        });
    });
});
</script>

</body>
</html>