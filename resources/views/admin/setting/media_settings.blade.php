@extends('layouts.app')
@section('title', 'Media Settings')
@section('content')
<main class="page-content">
    <x-breadcrumb :title="'Settings'" :subTitle="'Media Settings'" :breadcrumbItems="['Dashboard', 'Settings']" />
    <div class="card mb-3">
        <div class="card-header py-3 bg-custom text-light">
            <h6 class="mb-0 text-light">Update Media Settings</h6>
        </div>
        <form id="updateSetting" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card-body">
                <div class="row g-3">
                    @foreach([
                        'favicon' => 'Website Favicon',
                        'logo' => 'Header Logo',
                        'loader' => 'Footer Logo',
                        'footer_gateway_img' => 'Info 1st Image',
                        'bg_image' => 'Info 2nd Image',
                        'breadcrumb' => 'Breadcrumb',
                        'image1' => 'Adv 1',
                        'image2' => 'Adv 2',
                        'image3' => 'Adv 3'
                    ] as $field => $label)
                        <div class="col-12 col-lg-4 mb-3">
                            <div class="card shadow-none bg-light border">
                                <div class="card-body">
                                    <label for="{{ $field }}" class="form-label">{{ $label }}</label>
                                    <input type="file" id="{{ $field }}" name="{{ $field }}" class="form-control" accept="image/*" onchange="previewImage(this, '{{ $field }}-preview')" />
                                    @error($field)
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                    <img src="{{ $setting->$field ? asset('storage/' . $setting->$field) : asset('default/noimage.png') }}" alt="{{ $label }}" class="img-fluid mt-3 {{ $field }}-preview" style="max-width: 100%; max-height: 200px;object-fit: cover;" />
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Save & Update</button>
            </div>
        </form>
    </div>
</main>
@push('scripts')
<script>
    function previewImage(input, previewClass) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.querySelector('.' + previewClass).src = e.target.result;
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush
@endsection