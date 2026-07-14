@extends('layouts.app')

@section('title', 'System Permission')

@section('content')
<main class="page-content">
    <x-breadcrumb
        title="System Permission"
        subTitle="Permission {{ isset($permission) ? 'Update' : 'Create' }}"
        :breadcrumbItems="['Dashboard', 'Permission']"
    />

    <div class="card mb-1">
        <div class="card-header bg-custom text-light d-flex align-items-center justify-content-between py-1">
            <h6 class="mb-0 text-light">{{ isset($permission) ? 'Update System Permission' : 'Create System Permission' }}</h6>
            <a class="mb-0 btn btn-light" href="{{ route('admin.permission.index') }}">
                <i class="bi bi-table"></i> View All Data
            </a>
        </div>

        <div class="card-body w-100 bg-light p-2">
            <div class="row">
                @php
                    $actions = ['read', 'create', 'update', 'delete'];
                    $categories = ['user', 'role', 'permission', 'setting', 'banner','faqs','gallery','review','page','category','brand','product','customer','coupon','shipping','tax'];
                    $actionIcons = [
                        'read' => '🔍',
                        'create' => '🛠️',
                        'update' => '⚙️',
                        'delete' => '🚫'
                    ];
                @endphp

                <form id="createUpdatePermission" method="POST" data-permission-id="{{ $permission->id ?? '' }}">
                    @csrf
                    @if(isset($permission))
                        @method('PUT')
                    @endif
                    <div class="row">
                        <div class="col-lg-12 col-12">
                            <div class="card shadow-none h-100">
                                <div class="card-body row g-3">
                                    <!-- Role Selection -->
                                    <div class="form-group col-lg-12 col-12 mb-4">
                                        <label class="form-label">Role Name <span class="text-danger">*</span></label>
                                        <select name="role_id" class="form-control">
                                            <option value="">--- Select Role ---</option>
                                            @foreach($roles as $role)
                                                <option value="{{ $role->id }}" {{ (isset($permission) && $permission->role_id == $role->id) || old('role_id') == $role->id ? 'selected' : '' }}>
                                                    {{ $role->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('role_id')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- Permission Table -->
                                    <div class="form-group col-lg-12 col-12 mb-4">
                                        <label class="form-label">Permissions <span class="text-danger">*</span></label>
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th scope="col">
                                                        📁 Entity | Select All
                                                        <input type="checkbox" id="master" aria-label="Select all permissions">
                                                    </th>
                                                    @foreach($actions as $action)
                                                        <th scope="col">
                                                            {{ $actionIcons[$action] }} {{ ucfirst($action) }}
                                                        </th>
                                                    @endforeach
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($categories as $category)
                                                    <tr>
                                                        <th scope="row">{{ ucfirst($category) }}</th>
                                                        @foreach($actions as $action)
                                                            <td>
                                                                <input
                                                                    type="checkbox"
                                                                    class="sub_check"
                                                                    name="permission[{{ $category }}][{{ $action }}]"
                                                                    value="1"
                                                                    {{ (isset($permission) && $permission->role->hasPermission("{$category}.{$action}")) || old("permission.{$category}.{$action}") ? 'checked' : '' }}
                                                                    onchange="handlePermissionChange('{{ $category }}', '{{ $action }}')"
                                                                />
                                                            </td>
                                                        @endforeach
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                        @error('permission')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- Form Submission Button -->
                                    <div class="card-footer bg-light">
                                        <button type="submit" class="btn btn-primary">
                                            {{ isset($permission) ? 'Save & Update' : 'Create & Save' }} Permission
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // AJAX form submission
        $('#createUpdatePermission').on('submit', function(e) {
            e.preventDefault();
            // Clear previous error messages
            $('.text-danger').remove();
            
            let formData = new FormData(this);
            let url = $(this).data('permission-id') 
                ? "{{ route('admin.permission.update', ':id') }}".replace(':id', $(this).data('permission-id')) 
                : "{{ route('admin.permission.store') }}";

            $.ajax({
                type: 'POST',
                url: url,
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                    toastr.success(response.message);
                    $('#createUpdatePermission')[0].reset();
                    $('#master').prop('checked', false);
                },
                error: function(response) {
                    if (response.responseJSON && response.responseJSON.errors) {
                        $.each(response.responseJSON.errors, function(field_name, error) {
                            if (field_name.startsWith('permission.')) {
                                $('.table').after('<span class="text-danger">' + error + '</span>');
                            } else {
                                $('[name="' + field_name + '"]').after('<span class="text-danger">' + error + '</span>');
                            }
                        });
                    } else {
                        toastr.error(response.responseJSON?.message || 'Failed to process request');
                    }
                }
            });
        });

        // Select All checkbox logic
        $('#master').on('change', function() {
            $('.sub_check').prop('checked', this.checked);
        });

        // Individual checkbox logic
        $('.sub_check').on('change', function() {
            const allChecked = $('.sub_check').length === $('.sub_check:checked').length;
            $('#master').prop('checked', allChecked);
        });
    });
</script>
@endpush