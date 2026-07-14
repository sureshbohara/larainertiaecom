@extends('layouts.app')
@section('title', 'System Permission')
@section('content')
<main class="page-content">
    <x-breadcrumb :title="'System Permission'" :subTitle="'Permission List'" :breadcrumbItems="['Dashboard', 'Permission']" />

    <div class="card mb-1">

        <div class="card-header bg-custom text-light d-flex align-items-center justify-content-between py-1">
            <h6 class="mb-0 text-light">System Permission List</h6>
             <a class="mb-0 btn btn-light" href="{{route('admin.permission.create')}}">
              <i class="bi bi-pencil-square"></i> Create New Data
           </a>
        </div>
        
        <div class="card-body w-100 bg-light p-2">
            <div class="row">
                  @include('admin.permissions.table')  
            </div>
        </div>
    </div>
</main>
@endsection

@push('scripts')


@endpush

