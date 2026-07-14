@extends('layouts.app')

@section('title', 'How To Work')

@section('content')
<main class="page-content">
    <x-breadcrumb :title="'Settings'" :subTitle="'Working Process'" :breadcrumbItems="['Dashboard', 'Process']" />

    <div class="card mb-3">
        <div class="card-header bg-custom text-light d-flex align-items-center justify-content-between py-2">
            <h6 class="mb-0 text-light">Update Working Process</h6>
        </div>

        <div class="card-body bg-light p-2">
             <form id="updateSetting" method="POST" enctype="multipart/form-data">@csrf
                <div class="row">
                    <div class="col-12 col-lg-12">
                        <div class="card border shadow-none h-100">
                            <div class="card-body">
                                <div class="section-title mb-3">
                                    <h5 class="text-primary">Why Shop With Us</h5>
                                </div>

                                <div class="row g-3">
                                    <x-input-field 
                                        name="process_title" 
                                        label="Main Title" 
                                        type="text" 
                                        placeholder="Enter main title" 
                                        cols="col-md-6" 
                                        value="{{ old('process_title', $setting->process_title ?? '') }}" 
                                    />
                                    <x-input-field 
                                        name="process_sub_title" 
                                        label="Sub Title" 
                                        type="text" 
                                        placeholder="Enter sub title" 
                                        cols="col-md-6" 
                                        value="{{ old('process_sub_title', $setting->process_sub_title ?? '') }}" 
                                    />

                                    <div class="col-12 itemDisplay">
                                        @if(isset($setting) && !empty($setting->process_item) && is_array($setting->process_item))
                                            @foreach($setting->process_item as $index => $process)
                                                <div class="row itemConfiguration mb-2">
                                                    <div class="col-6 mb-3">
                                                        <input type="text" name="process_item[{{ $index }}][icon]" class="form-control" value="{{ e($process['icon'] ?? '') }}" placeholder="Enter icon class">
                                                    </div>
                                                    <div class="col-6 mb-3">
                                                        <input type="text" name="process_item[{{ $index }}][title]" class="form-control" value="{{ e($process['title'] ?? '') }}" placeholder="Enter title">
                                                    </div>
                                                    <div class="col-12 mb-3">
                                                        <textarea class="form-control" name="process_item[{{ $index }}][content]" placeholder="Enter content">{{ e($process['content'] ?? '') }}</textarea>
                                                    </div>
                                                    <div class="col-2">
                                                        <button type="button" class="btn btn-danger btn-sm removeItem"><i class="bi bi-trash"></i> Remove</button>
                                                    </div>
                                                </div>
                                            @endforeach
                                        @endif
                                    </div>

                                    <div class="col-12 mt-3">
                                        <label class="form-label">
                                            <span class="btn btn-custom addItem" style="cursor: pointer;" role="button" aria-label="Add new process item"><i class="bi bi-plus-circle"></i> Add Item</span>
                                        </label>
                                    </div>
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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Ensure jQuery and toastr are loaded
    if (typeof jQuery === 'undefined') {
        console.error('jQuery is not loaded.');
        return;
    }
    if (typeof toastr === 'undefined') {
        console.error('Toastr is not loaded.');
        return;
    }
    document.querySelector('.addItem').addEventListener('click', function() {
        const existingItems = document.querySelectorAll('.itemDisplay .itemConfiguration');
        const itemIndex = existingItems.length;
        const itemHTML = `
            <div class="row itemConfiguration mb-2">
                <div class="col-6 mb-3">
                    <input type="text" name="process_item[${itemIndex}][icon]" class="form-control" placeholder="Enter icon class">
                </div>
                <div class="col-6 mb-3">
                    <input type="text" name="process_item[${itemIndex}][title]" class="form-control" placeholder="Enter title">
                </div>
                <div class="col-12 mb-3">
                    <textarea class="form-control" name="process_item[${itemIndex}][content]" placeholder="Enter content"></textarea>
                </div>
                <div class="col-2">
                    <button type="button" class="btn btn-danger btn-sm removeItem"><i class="bi bi-trash"></i> Remove</button>
                </div>
            </div>
        `;
        document.querySelector('.itemDisplay').insertAdjacentHTML('beforeend', itemHTML);
    });
    document.querySelector('.itemDisplay').addEventListener('click', function(e) {
        if (e.target.classList.contains('removeItem') || e.target.closest('.removeItem')) {
            e.target.closest('.itemConfiguration').remove();
        }
    });

});
</script>
@endpush