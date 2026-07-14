@extends('layouts.app')
@section('title', 'Profile')
@section('content')
<main class="page-content">
    <x-breadcrumb :title="'Profile'" :subTitle="'Update Profile'" :breadcrumbItems="['Dashboard', 'Profile']" />

    <div class="card mb-1">
        <div class="card-header bg-custom">
            <h6 class="mb-0 text-light">Update Your Profile</h6>
        </div>
        <div class="card-body w-100 bg-light p-2">
            <form id="updateProfiles" method="POST" enctype="multipart/form-data">@csrf
                <div class="row">
                    <div class="col-12 col-lg-8">
                        <div class="card border shadow-none h-100">
                            <div class="card-body">
                                <div class="row">
                                    <x-input-field 
                                        type="text" 
                                        name="name" 
                                        label="Name" 
                                        value="{{ old('name', $adminDetails->name ?? '') }}" 
                                        cols="col-12"
                                        required
                                    />

                                    <x-input-field 
                                        type="email" 
                                        name="email" 
                                        label="Email" 
                                        value="{{ old('email', $adminDetails->email ?? '') }}" 
                                        cols="col-12"
                                        required
                                    />

                                    <x-input-field 
                                        type="text" 
                                        name="address" 
                                        label="Address" 
                                        placeholder="Enter Address" 
                                        value="{{ old('address', $adminDetails->address ?? '') }}" 
                                        cols="col-12"
                                    />

                                    <x-input-field 
                                        type="tel" 
                                        name="mobile" 
                                        label="Phone" 
                                        placeholder="Enter Phone" 
                                        value="{{ old('mobile', $adminDetails->mobile ?? '') }}" 
                                        cols="col-12"
                                    />

                                    <x-input-field 
                                        type="textarea" 
                                        name="details" 
                                        label="Description" 
                                        placeholder="User Details" 
                                        value="{{ old('details', $adminDetails->details ?? '') }}" 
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
                                    <x-input-field 
                                        type="text" 
                                        name="role_id" 
                                        label="Role" 
                                        value="{{ old('role_id', $adminDetails->role->name ?? '') }}" 
                                        cols="col-12"
                                        readonly
                                    />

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
                                        value="{{ old('gender', $adminDetails->gender ?? '') }}" 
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
                                        <img  src="{{ $adminDetails->image_url }}" alt="Profile" class="img-fluid rounded preview" style="max-width: 150px;">
                                    </div>

                                    <div class="col-md-12 mt-3">
                                        <button type="submit" class="btn btn-primary">Save & Update</button>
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
<script>
  $(document).ready(function () {
    $.ajaxSetup({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      }
    });
    $('#updateProfiles').submit(function (e) {
      e.preventDefault();
      $(this).find("span.text-danger").remove();
      $.ajax({
        url: "{{ route('admin.profile.update') }}",
        type: 'POST',
        data: new FormData(this),
        processData: false,
        contentType: false,
        success: function (response) {
            toastr.success(response.message);
        },
        error: function(response) {
          $.each(response.responseJSON.errors, function(field_name, error) {
            $('[name="' + field_name + '"]').after('<span class="text-strong text-danger">' + error + '</span>');
          });
           toastr.error(response.responseJSON.message || 'An error occurred.');
        }
      });
    });
  });
</script>
@endpush