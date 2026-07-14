@extends('layouts.app')
@section('title', 'Page')
@section('content')
<main class="page-content">
    <x-breadcrumb :title="'System Manage'" :subTitle="'Page List'" :breadcrumbItems="['Dashboard', 'Page']" />

    <div class="card mb-1">
        <div class="card-header bg-custom text-light d-flex align-items-center justify-content-between py-1">
            <h6 class="mb-0 text-light">Page List</h6>
             <a class="mb-0 btn btn-light" href="{{ route('admin.page.index') }}">
                <i class="bi bi-table"></i> View All Data
            </a>
        </div>
        
        <div class="card-body w-100 bg-light p-2">
                @include('admin.page.input_form')
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add Feature Dynamically
    document.querySelector('.addFeatures').addEventListener('click', function() {
        let featureHTML = `
            <div class="row featureItem mb-2">
                <div class="col-10">
                    <input type="text" name="feature_list[]" class="form-control" placeholder="Feature List">
                </div>
                <div class="col-2">
                    <button type="button" class="btn btn-danger removeFeature"><i class="bi bi-trash"></i> Remove</button>
                </div>
            </div>
        `;
        document.querySelector('.featureDisplay').insertAdjacentHTML('beforeend', featureHTML);
    });

    // Remove Feature Dynamically
    document.querySelector('.featureDisplay').addEventListener('click', function(e) {
        if (e.target.classList.contains('removeFeature') || e.target.closest('.removeFeature')) {
            e.target.closest('.featureItem').remove();
        }
    });

    // Add FAQ Dynamically
    document.querySelector('.addFaqs').addEventListener('click', function() {
        let faqIndex = Date.now();
        let faqHTML = `
            <div class="row faqsConfiguration mb-2">
                <div class="col-12 mb-3">
                    <input type="text" name="faqs[${faqIndex}][label]" class="form-control" placeholder="FAQs Question">
                </div>
                <div class="col-12 mb-3">
                    <textarea class="form-control" name="faqs[${faqIndex}][detail]" placeholder="FAQs Answer"></textarea>
                </div>
                <div class="col-2">
                    <button type="button" class="btn btn-danger btn-sm removeFaqs"><i class="bi bi-trash"></i> Remove</button>
                </div>
            </div>
        `;
        document.querySelector('.faqsDisplay').insertAdjacentHTML('beforeend', faqHTML);
    });

    // Remove FAQ Dynamically
    document.querySelector('.faqsDisplay').addEventListener('click', function(e) {
        if (e.target.classList.contains('removeFaqs') || e.target.closest('.removeFaqs')) {
            e.target.closest('.faqsConfiguration').remove();
        }
    });

    // Form Submission with AJAX
    $('#pageForm').on('submit', function(e) {
        e.preventDefault();
        $('.text-danger').remove();
        let formData = new FormData(this);
        let url = $(this).data('page-id') 
            ? "{{ route('admin.page.update', ':id') }}".replace(':id', $(this).data('page-id')) 
            : "{{ route('admin.page.store') }}";

        $.ajax({
            type: 'POST',
            url: url,
            data: formData,
            contentType: false,
            processData: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                toastr.success(response.message);
            },
            error: function(response) {
                if (response.responseJSON && response.responseJSON.errors) {
                    $.each(response.responseJSON.errors, function(field_name, error) {
                        let field = field_name.includes('.') 
                            ? `[name="${field_name.replace('.', '][')}"]`
                            : `[name="${field_name}"]`;
                        $(field).after(`<span class="text-danger">${error}</span>`);
                    });
                    toastr.error('Please correct the form errors.');
                } else {
                    toastr.error(response.responseJSON?.message || 'Failed to process the request');
                }
            }
        });
    });
});
</script>
@endpush