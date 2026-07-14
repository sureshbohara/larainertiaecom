@extends('layouts.app')
@section('title', 'System Faqs')
@section('content')
<main class="page-content">
    <x-breadcrumb :title="'System Faqs'" :subTitle="'Faqs Create'" :breadcrumbItems="['Dashboard', 'Faqs']" />

    <div class="card mb-1">
        <div class="card-header bg-custom text-light d-flex align-items-center justify-content-between btn-add py-1">
            <h6 class="mb-0 text-light">{{ isset($faqs) ? 'Update FAQS' : 'Create FAQS' }}</h6>
            <a class="mb-0 btn btn-light" href="{{ route('admin.faqs.index') }}">
                <i class="bi bi-table"></i> View All Data
            </a>
        </div>

        <div class="card-body w-100 bg-light p-2">
            <form id="faqsForm" method="POST" enctype="multipart/form-data" action="{{ isset($faqs) ? route('admin.faqs.update', $faqs->id) : route('admin.faqs.store') }}">
    @csrf
    @if(isset($faqs))
        @method('PUT')
    @endif
    <div class="row">
        <div class="col-12 col-lg-8">
            <div class="card border shadow-none h-100">
                <div class="card-body">
                    <div class="row">
                        <x-input-field 
                            type="text" 
                            name="question" 
                            label="FAQS Question" 
                            :value="old('question', isset($faqs) ? $faqs->question : '')"  
                            cols="col-12"
                            placeholder="Enter FAQS Question"
                            required
                        />

                        <x-input-field 
                            type="textarea" 
                            name="answer" 
                            label="FAQS Answer" 
                            placeholder="Enter Faqs answer" 
                            value="{{ old('answer', isset($faqs) ? $faqs->answer : '') }}" 
                            rows="6" 
                            cols="col-12"
                            required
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
                            type="select" 
                            name="display_on" 
                            label="Display On" 
                            :options="[
                                'Home' => 'Home Page',
                                'Faqs' => 'Faqs Page',
                            ]" 
                            value="{{ old('display_on', isset($faqs) ? $faqs->display_on : '') }}" 
                            extraClass="form-select" 
                            cols="col-md-12"
                            required
                            placeholder="Choose a Display"
                        />

                        <x-input-field 
                            type="select" 
                            name="status" 
                            label="Status" 
                            :options="[
                                '1' => 'Active',
                                '0' => 'In Active',
                            ]" 
                            value="{{ old('status', isset($faqs) ? $faqs->status : '') }}" 
                            extraClass="form-select" 
                            cols="col-md-12"
                            required
                            placeholder="Choose a Status"
                        />

                        <x-input-field 
                            type="number" 
                            name="order_level" 
                            label="Order Level" 
                            :value="old('order_level', isset($faqs) ? $faqs->order_level : '')"  
                            cols="col-12"
                            required
                            placeholder="Enter Order Level"
                        />

                        <div class="col-md-12 mt-3">
                            <button type="submit" class="btn btn-primary">
                                {{ isset($faqs) ? 'Save & Update' : 'Create & Save' }} Faqs
                            </button>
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
        $('#faqsForm').on('submit', function(e) {
            e.preventDefault();
            $('.text-danger').remove();
            let formData = new FormData(this);
            let url = $(this).attr('action');
            $.ajax({
                type: 'POST',
                url: url,
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                    toastr.success(response.message);
                },
                error: function(response) {
                    if (response.responseJSON && response.responseJSON.errors) {
                        $.each(response.responseJSON.errors, function(field_name, error) {
                            $('[name="' + field_name + '"]').after('<span class="text-danger">' + error + '</span>');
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