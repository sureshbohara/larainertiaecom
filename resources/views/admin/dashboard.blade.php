@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
  <main class="page-content">
      <x-breadcrumb :title="'Dashboard'" :subTitle="'Admin Dashboard'" :breadcrumbItems="['Home', 'Main']" />
          @include('partials.admin.top_section') <br>
          @include('partials.admin.analytics')
  </main>
@endsection


