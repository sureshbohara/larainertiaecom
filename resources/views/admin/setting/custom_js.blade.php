@extends('layouts.app')
@section('title', 'Custom JS Settings')
@section('content')
<main class="page-content">
    <x-breadcrumb :title="'Settings'" :subTitle="'Custom JS'" :breadcrumbItems="['Dashboard', 'Settings']" />

    <div class="card mb-1">
        <div class="card-header bg-custom text-light d-flex align-items-center justify-content-between btn-add py-2">
            <h6 class="mb-0 text-light">Update Custom JS Code</h6>
        </div>

        <div class="card-body bg-light p-2">
            <form id="updateSetting" method="POST" enctype="multipart/form-data">@csrf
                <div class="row">
                    <div class="col-12 col-lg-12">
                        <div class="card border shadow-none h-100">

                            <div class="card-body">
                                <div class="col-12 mb-3">
                                  <label for="custom_html_header" class="form-label">Header JS</label>
                                  <textarea name="custom_html_header" class="form-control" rows="6">{{ old('custom_html_header', $setting->custom_html_header) }}</textarea>
                                  <small>JS in header of page, wrap it inside <code>&lt;script&gt;&lt;/script&gt;</code></small>
                                </div>

                                <div class="col-12 mb-3">
                                  <label for="custom_html_body" class="form-label">Body JS</label>
                                  <textarea name="custom_html_body" class="form-control" rows="6">{{ old('custom_html_body', $setting->custom_html_body) }}</textarea>
                                  <small>JS in body of page, wrap it inside <code>&lt;script&gt;&lt;/script&gt;</code></small>
                                </div>

                                <div class="col-12 mb-3">
                                  <label for="custom_html_footer" class="form-label">Footer JS</label>
                                  <textarea name="custom_html_footer" class="form-control" rows="6">{{ old('custom_html_footer', $setting->custom_html_footer) }}</textarea>
                                  <small>JS in footer of page, wrap it inside <code>&lt;script&gt;&lt;/script&gt;</code></small>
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

