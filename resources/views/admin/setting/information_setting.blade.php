@extends('layouts.app')
@section('title', 'Update Information')
@section('content')
<main class="page-content">
    <x-breadcrumb :title="'Settings'" :subTitle="'Information'" :breadcrumbItems="['Dashboard', 'Settings']" />

    <div class="card mb-3">
        <div class="card-header bg-custom text-light d-flex align-items-center justify-content-between py-2">
            <h6 class="mb-0 text-light">Update Information</h6>
        </div>

        <div class="card-body bg-light p-2">
            <form id="updateSetting" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-12 col-lg-12">
                        <div class="card border shadow-none h-100">
                            <div class="card-body">
                                <div class="row">
                                    <!-- Home Page Info -->
                                    <x-input-field
                                        id="info1"
                                        name="info1"
                                        label="Home Page Info"
                                        type="textarea"
                                        placeholder="Enter the reasons to choose us"
                                        value="{{ old('info1', $setting['info1']) }}"
                                        cols="col-12"
                                        rows="7"
                                        extraClass="editor"
                                        :error="$errors->first('info1')"
                                    />

                                    <!-- About Page Info 1 -->
                                    <x-input-field
                                        id="info2"
                                        name="info2"
                                        label="About Page Info 1"
                                        type="textarea"
                                        placeholder="Enter Information about us"
                                        value="{{ old('info2', $setting['info2']) }}"
                                        cols="col-12"
                                        rows="5"
                                        extraClass="editor"
                                        :error="$errors->first('info2')"
                                    />

                                    <!-- About Page Info 2 -->
                                    <x-input-field
                                        id="info3"
                                        name="info3"
                                        label="Footer Short Info"
                                        type="textarea"
                                        placeholder="Enter General Information"
                                        value="{{ old('info3', $setting['info3']) }}"
                                        cols="col-12"
                                        rows="5"
                                        :error="$errors->first('info3')"
                                    />

                                    <!-- Footer Info -->
                                    <x-input-field
                                        id="info4"
                                        name="info4"
                                        label="Footer Extra Info"
                                        type="textarea"
                                        placeholder="Enter General Information"
                                        value="{{ old('info4', $setting['info4']) }}"
                                        cols="col-12"
                                        rows="5"
                                        :error="$errors->first('info4')"
                                    />
                                </div>
                            </div>

                            <div class="card-footer bg-light border-0">
                                <button type="submit" class="btn btn-primary" id="submitBtn">Save & Update</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</main>

@endsection