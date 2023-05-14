@extends('_layouts.error')

@section('title', 'Error 403 (Forbidden Access)')

@section('content')
<img src="{{ asset('doi/images/illustrations/403.png') }}" alt="Error 403 (Forbidden Access)">
<h1 class="empty-header"><strong>403<strong></h1>
<p class="empty-title">Access Denied</p>
<p class="empty-subtitle text-muted">
    The page you're trying to access has restricted access. You can go back to Home Page
</p>
<div class="empty-action">
  <a href="/" class="btn btn-primary">
    <i class="ti ti-arrow-left icon"></i>
    Take me home
  </a>
</div>
@endsection