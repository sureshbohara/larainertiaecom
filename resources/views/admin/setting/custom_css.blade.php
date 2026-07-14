@extends('layouts.app')
@section('title', 'Custom CSS Settings')
@section('content')
<main class="page-content">
    <x-breadcrumb :title="'Settings'" :subTitle="'Custom CSS'" :breadcrumbItems="['Dashboard', 'Settings']" />

    <div class="card mb-3">
        <div class="card-header bg-custom text-light d-flex align-items-center justify-content-between py-2">
            <h6 class="mb-0 text-light">Update Custom CSS Code</h6>
        </div>

        <div class="card-body bg-light p-2">
            <form id="updateSetting" method="POST" enctype="multipart/form-data">@csrf
                <div class="row">
                    <div class="col-12 col-lg-12">
                        <div class="card border shadow-none h-100">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-12 mb-3">
                                      <label for="custom_css" class="form-label">Custom CSS</label>
                                      <textarea name="custom_css" class="form-control" rows="10">{{ old('custom_css', $setting->custom_css) }}</textarea>
                                      <small>Custom CSS for the page. You can add your CSS styles here.</small>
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

