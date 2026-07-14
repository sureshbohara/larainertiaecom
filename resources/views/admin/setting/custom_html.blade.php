@extends('layouts.app')
@section('title', 'Custom HTML Settings')
@section('content')
<main class="page-content">
    <x-breadcrumb :title="'Settings'" :subTitle="'Custom HTML'" :breadcrumbItems="['Dashboard', 'Settings']" />

    <div class="card mb-1">
        <div class="card-header bg-custom text-light d-flex align-items-center justify-content-between btn-add py-2">
            <h6 class="mb-0 text-light">Update Custom HTML Code</h6>
        </div>

        <div class="card-body bg-light p-2">
            <form id="updateSetting" method="POST" enctype="multipart/form-data">@csrf
                <div class="row">
                    <div class="col-12 col-lg-12">
                        <div class="card border shadow-none h-100">

                            <div class="card-body">
                                <div class="col-12 mb-3">
                                  <label for="custom_js_header" class="form-label">Header HTML</label>
                                  <textarea name="custom_js_header" class="form-control" rows="7">{{ old('custom_js_header', $setting->custom_js_header) }}</textarea>
                                  <small>HTML in header of page, no special tags: script, style, iframe.</small>
                                </div>

                                <div class="col-12 mb-3">
                                  <label for="custom_js_body" class="form-label">Body HTML</label>
                                  <textarea name="custom_js_body" class="form-control" rows="7">{{ old('custom_js_body', $setting->custom_js_body) }}</textarea>
                                  <small>HTML in body of page, no special tags: script, style, iframe.</small>
                                </div>

                                <div class="col-12 mb-3">
                                  <label for="custom_js_footer" class="form-label">Footer HTML</label>
                                  <textarea name="custom_js_footer" class="form-control" rows="7">{{ old('custom_js_footer', $setting->custom_js_footer) }}</textarea>
                                  <small>HTML in footer of page, no special tags: script, style, iframe.</small>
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

