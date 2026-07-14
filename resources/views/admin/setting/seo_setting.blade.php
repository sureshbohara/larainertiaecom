@extends('layouts.app')
@section('title', 'SEO Settings')
@section('content')
<main class="page-content">
    <x-breadcrumb :title="'Settings'" :subTitle="'SEO Settings'" :breadcrumbItems="['Dashboard', 'Settings']" />

    <div class="card mb-3">
        <div class="card-header bg-custom text-light d-flex align-items-center justify-content-between py-2">
            <h6 class="mb-0 text-light">Update SEO Settings</h6>
        </div>

        <div class="card-body bg-light p-2">
            <form id="updateSetting" method="POST" enctype="multipart/form-data">@csrf
                
                <div class="row">
                    <div class="col-12">
                        <div class="card border shadow-none h-100">
                            <div class="card-body">
                              

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="meta_author" class="form-label">Meta Author</label>
                                        <input type="text" class="form-control" id="meta_author" name="meta_author" value="{{ old('meta_author', $setting->meta_author) }}" placeholder="Enter Meta Author (e.g., John Doe)">
                                        <small class="form-text text-muted">The author of the content on the page.</small>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="meta_title" class="form-label">Meta Title</label>
                                        <input type="text" class="form-control" id="meta_title" name="meta_title" value="{{ old('meta_title', $setting->meta_title) }}" placeholder="Enter Meta Title (e.g., Home - Your Site)">
                                        <small class="form-text text-muted">This is the title shown in search results.</small>
                                    </div>

                                    <div class="col-md-12 mb-3">
                                        <label for="meta_keywords" class="form-label">Meta Keywords</label>
                                        <input type="text" class="form-control" id="meta_keywords" name="meta_keywords" value="{{ old('meta_keywords', $setting->meta_keywords) }}" placeholder="Enter Meta Keywords (e.g., business, services, products)">
                                        <small class="form-text text-muted">Separate keywords with commas. Note: Most search engines no longer use this for ranking.</small>
                                    </div>

                                    <div class="col-md-12 mb-3">
                                        <label for="meta_description" class="form-label">Meta Description</label>
                                        <textarea class="form-control" id="meta_description" name="meta_description" rows="4" placeholder="Enter Meta Description">{{ old('meta_description', $setting->meta_description) }}</textarea>
                                        <small class="form-text text-muted">A brief description of your page's content that appears in search results.</small>
                                    </div>
                                </div>
                            </div>

                            <div class="card-footer">
                                <button type="submit" id="submit-btn" class="btn btn-primary">Save & Update</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</main>
@endsection
