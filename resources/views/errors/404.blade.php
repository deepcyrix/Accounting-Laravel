@extends('_layouts.error')

@section('title', 'Error 404 (Page Not Found)')

@section('content')
    <div>
    <img src="{{ asset ('doi/images/illustrations/404.png')}}" alt="Page not found">
    </div>
    <p class="empty-title"><strong>Page Not Found</strong></p>
    <p class="empty-subtitle text-muted">
    We are sorry but the page you are looking for was not found
    </p>
    <div class="empty-action">
    <a href="/" class="btn btn-primary">
        <!-- Download SVG icon from http://tabler-icons.io/i/arrow-left -->
        <i class="ti ti-arrow-narrow-left fs-2 me-1"></i>
        Take me home
    </a>
    </div>

@endsection
