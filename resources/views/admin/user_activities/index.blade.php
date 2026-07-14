@extends('layouts.app')
@section('title', 'System User')
@section('content')
<main class="page-content">
    <x-breadcrumb :title="'System Activities'" :subTitle="'User Activities'" :breadcrumbItems="['Dashboard', 'Activities']" />

    <div class="card mb-1">

        <div class="card-header bg-custom text-light d-flex align-items-center justify-content-between py-1">
            <h6 class="mb-0 text-light">System User List</h6>

            <form action="{{ route('admin.activity.all.delete') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="mb-0 text-light me-3 btn btn-danger btn-sm">
                  ⚠️ Clear All Data
                </button>
            </form>

        </div>
        
        <div class="card-body w-100 bg-light p-2">
            <div class="row">
                  @include('admin.user_activities.table')  
            </div>
        </div>
    </div>
</main>
@endsection
