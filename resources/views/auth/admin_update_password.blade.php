@extends('layouts.app')
@section('title', 'Profile')
@section('content')
<main class="page-content">
    <x-breadcrumb :title="'Profile'" :subTitle="'Update Password'" :breadcrumbItems="['Dashboard', 'Password']" />

    <div class="card mb-1">
        <div class="card-header bg-custom">
            <h6 class="mb-0 text-light">Update Your Password</h6>
        </div>
        <div class="card-body w-100 bg-light p-2">
            <form id="updatePassword" method="POST" enctype="multipart/form-data">@csrf
                <div class="row">
                    <div class="col-12 col-lg-6">
                        <div class="card border shadow-none h-100">
                            <div class="card-body">
                                <div class="row">
                                    <x-input-field 
                                        type="password" 
                                        name="current_password" 
                                        label="Current Password" 
                                        value="" 
                                        cols="col-12"
                                        required
                                    />

                                    <x-input-field 
                                        type="password" 
                                        name="new_password" 
                                        label="New Password" 
                                        value="" 
                                        cols="col-12"
                                        required
                                    />

                                    <x-input-field 
                                        type="password" 
                                        name="confirm_password" 
                                        label="Confirm Password" 
                                        value="" 
                                        cols="col-12"
                                        required
                                    />

                                    <div class="col-md-12 mt-3">
                                        <button type="submit" class="btn btn-primary">Save & Update <i class="fas fa-save"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-lg-6">
                        <div class="card border shadow-none h-100">
                            <div class="card-body">
                                <div class="row">
                                    <h6 class="mb-3"><i class="fas fa-key me-2"></i>Password Change Instructions</h6>
                                    <p class="text-muted">Follow these steps to update your password securely:</p>
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item"><span class="me-2">🔑</span> Enter your <strong>current password</strong> in the "Current Password" field.</li>
                                        <li class="list-group-item"><span class="me-2">🆕</span> Choose a <strong>new password</strong> (minimum 8 characters) in the "New Password" field.</li>
                                        <li class="list-group-item"><span class="me-2">🔄</span> Retype your new password in the "Confirm Password" field to confirm.</li>
                                        <li class="list-group-item"><span class="me-2">✅</span> Click the <strong>Save & Update</strong> button to apply changes.</li>
                                        <li class="list-group-item"><span class="me-2">⚠️</span> Ensure your new password is unique and not the same as the current one.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script>
$(document).ready(function () {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    $('#updatePassword').submit(function(e) {
        e.preventDefault();
        let formData = new FormData(this);
        $('span.text-danger').text('');
        $('.form-control').removeClass('is-invalid');
        $.ajax({
            type: 'POST',
            url: "{{ route('admin.password.update') }}",
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                if (response.status) {
                    $('#updatePassword')[0].reset();
                    toastr.success(response.message);
                }
            },
            error: function(response) {
                if (response.status === 422) {
                    $.each(response.responseJSON.errors, function(field_name, error) {
                        $('#' + field_name + '_error').text(error[0]);
                        $('#' + field_name).addClass('is-invalid');
                    });
                } else {
                    toastr.error('An error occurred, please try again.');
                }
            }
        });
    });
});
</script>
@endpush

