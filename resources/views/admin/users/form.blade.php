@extends('layouts.app')
@section('title', 'System User')
@section('content')
<main class="page-content">
    <x-breadcrumb :title="'System User'" :subTitle="'User Create'" :breadcrumbItems="['Dashboard', 'User']" />

    <div class="card mb-1">
        <div class="card-header bg-custom text-light d-flex align-items-center justify-content-between btn-add py-1">
            <h6 class="mb-0 text-light">{{ isset($admin) ? 'Update System User' : 'Create System User' }}</h6>
            <a class="mb-0 btn btn-light" href="{{ route('admin.users.index') }}">
                <i class="bi bi-table"></i> View All Data
            </a>
        </div>

        <div class="card-body w-100 bg-light p-2">
            <form id="userForm" method="POST" enctype="multipart/form-data" data-admin-id="{{ $admin->id ?? '' }}">@csrf
                @if(isset($admin))
                    @method('PUT')
                @endif
                <div class="row">
                    <div class="col-12 col-lg-8">
                        <div class="card border shadow-none h-100">
                            <div class="card-body">
                                <div class="row">
                                    <x-input-field 
                                        type="text" 
                                        name="name" 
                                        label="Name" 
                                        :value="old('name', isset($admin) ? $admin->name : '')"  
                                        cols="col-12"
                                        required
                                    />

                                    <x-input-field 
                                        type="email" 
                                        name="email" 
                                        label="Email" 
                                        value="{{ old('email', isset($admin) ? $admin->email : '') }}" 
                                        cols="col-12"
                                        required
                                    />

                                    @if(!isset($admin))
                                        <x-input-field 
                                            type="password" 
                                            name="password" 
                                            label="Password" 
                                            value="" 
                                            cols="col-12"
                                            required
                                        />
                                        <small class="text-muted mb-1">Password must be at least 8 characters long.</small>
                                    @endif

                                    <x-input-field 
                                        type="text" 
                                        name="address" 
                                        label="Address" 
                                        placeholder="Enter Address" 
                                        value="{{ old('address', isset($admin) ? $admin->address : '') }}" 
                                        cols="col-12"
                                        required
                                    />

                                    <x-input-field 
                                        type="tel" 
                                        name="mobile" 
                                        label="Phone" 
                                        placeholder="Enter Phone" 
                                        value="{{ old('mobile', isset($admin) ? $admin->mobile : '') }}" 
                                        cols="col-12"
                                        required
                                    />

                                    <x-input-field 
                                        type="textarea" 
                                        name="details" 
                                        label="Description" 
                                        placeholder="User Details" 
                                        value="{{ old('details', isset($admin) ? $admin->details : '') }}" 
                                        rows="5" 
                                        cols="col-12"
                                    />
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-lg-4">
                        <div class="card border shadow-none h-100">
                            <div class="card-body">
                                <div class="row">
                                    <div class="mb-3 col-12">
                                        <label class="form-label">Role Name <span class="text-danger">*</span></label>
                                        <select name="role_id" class="form-control" required>
                                            <option value="">--- Select Role ---</option>
                                            @foreach(\App\Models\Role::all() as $role)
                                                <option value="{{ $role->id }}" {{ old('role_id', isset($admin) ? $admin->role_id : '') == $role->id ? 'selected' : '' }}>
                                                    {{ $role->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <x-input-field 
                                        type="select" 
                                        name="gender" 
                                        label="Gender" 
                                        :options="[
                                            '' => 'Select Gender',
                                            'male' => 'Male',
                                            'female' => 'Female',
                                            'other' => 'Other'
                                        ]" 
                                        value="{{ old('gender', isset($admin) ? $admin->gender : '') }}" 
                                        extraClass="form-select" 
                                        cols="col-md-12"
                                        required
                                    />

                                    <x-input-field 
                                        type="file" 
                                        name="image" 
                                        label="Profile Image" 
                                        cols="col-md-12"
                                        accept="image/*"
                                    />

                                    <div class="col-md-12 mt-3">
                                        <img src="{{ isset($admin) && $admin->image_url ? $admin->image_url : asset('default/noimage.png') }}" alt="Profile" class="img-fluid rounded preview" style="max-width: 150px;">
                                    </div>

                                    <div class="col-md-12 mt-3">
                                        <button type="submit" class="btn btn-primary">{{ isset($admin) ? 'Save & Update' : 'Create & Save' }} User</button>
                                    </div>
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
<script type="text/javascript">
    $(document).ready(function() {
        $('#userForm').on('submit', function(e) {
            e.preventDefault();
            $('.text-danger').remove();
            let formData = new FormData(this);
            let url = $(this).data('admin-id') 
                ? "{{ route('admin.users.update', ':id') }}".replace(':id', $(this).data('admin-id')) 
                : "{{ route('admin.users.store') }}";

            $.ajax({
                type: 'POST',
                url: url,
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                     toastr.success(response.message);
                    $('#userForm')[0].reset();
                },
                error: function(response) {
                    if (response.responseJSON && response.responseJSON.errors) {
                        $.each(response.responseJSON.errors, function(field_name, error) {
                            $('[name="' + field_name + '"]').after('<span class="text-danger">' + error + '</span>');
                        });
                    } else {
                         toastr.error(response.error || 'Failed to update');
                    }
                }
            });
        });

    });
</script>
@endpush