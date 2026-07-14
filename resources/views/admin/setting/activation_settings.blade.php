@extends('layouts.app')

@section('title', 'Visibility Settings')

@section('content')
<main class="page-content">
    <x-breadcrumb :title="'Settings'" :subTitle="'Visibility Settings'" :breadcrumbItems="['Dashboard', 'Settings']" />

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-custom text-light d-flex align-items-center justify-content-between py-1">
            <h5 class="mb-0"><i class="bi bi-eye-fill me-2"></i>Visibility Settings</h5>
        </div>

        <form id="updateSetting" method="POST">
            @csrf
            <div class="card-body p-4">
                <div class="alert alert-light border mb-4">
                    <i class="bi bi-info-circle text-primary me-2"></i>
                    <small>Configure visibility, titles, and subtitles for each section</small>
                </div>

                @php
                $sections = [
                    1 => 'Announcement',
                    2 => 'Banner',
                    3 => 'Info',
                    4 => 'Best Selling',
                    5 => 'Brand',
                    6 => 'Adv',
                    7 => 'New Product',
                    8 => 'Other',
                ];
                @endphp

                <div class="row g-4">
                    @foreach ($sections as $index => $name)
                    <div class="col-md-6">
                        <div class="card border h-100">
                            <div class="card-header bg-light py-2">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0 fw-bold">{{ $name }}</h6>
                                    <span class="badge bg-{{ (old('is_section' . $index, $setting->{'is_section' . $index} ?? 0) == 1) ? 'success' : 'secondary' }}">
                                        {{ (old('is_section' . $index, $setting->{'is_section' . $index} ?? 0) == 1) ? 'Visible' : 'Hidden' }}
                                    </span>
                                </div>
                            </div>
                            
                            <div class="card-body">
                                <!-- Title -->
                                <div class="mb-3">
                                    <label for="title{{ $index }}" class="form-label small fw-semibold">Title</label>
                                    <input type="text"
                                        class="form-control"
                                        id="title{{ $index }}"
                                        name="title{{ $index }}"
                                        placeholder="Enter title"
                                        value="{{ old('title' . $index, $setting->{'title' . $index} ?? '') }}">
                                </div>

                                <!-- Subtitle -->
                                <div class="mb-3">
                                    <label for="sub_title{{ $index }}" class="form-label small fw-semibold">Subtitle</label>
                                    <input type="text"
                                        class="form-control"
                                        id="sub_title{{ $index }}"
                                        name="sub_title{{ $index }}"
                                        placeholder="Enter subtitle"
                                        value="{{ old('sub_title' . $index, $setting->{'sub_title' . $index} ?? '') }}">
                                </div>

                                <!-- Visibility -->
                                <div class="form-check form-switch">
                                    <input type="hidden" name="is_section{{ $index }}" value="0">
                                    <input class="form-check-input"
                                        type="checkbox"
                                        role="switch"
                                        id="is_section{{ $index }}"
                                        name="is_section{{ $index }}"
                                        value="1"
                                        {{ old('is_section' . $index, $setting->{'is_section' . $index} ?? 0) == 1 ? 'checked' : '' }}>
                                    <label class="form-check-label small" for="is_section{{ $index }}">
                                        Show on homepage
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="card-footer bg-white border-top py-3">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle me-1"></i> Save Settings
                </button>
            </div>
        </form>
    </div>
</main>

<style>
    .form-switch .form-check-input {
        cursor: pointer;
    }
    .form-switch .form-check-input:checked {
        background-color: #198754;
        border-color: #198754;
    }
    .card {
        transition: box-shadow 0.2s;
    }
    .card:hover {
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.1) !important;
    }
</style>
@endsection