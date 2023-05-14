@extends('_layouts.error')

@section('content')
  <div>
    <img src="{{ asset('doi/images/illustrations/400.png') }}" class="w-100 h-100" alt="">
  </div>
  <h1 class="empty-header"><strong>400</strong></h1>
  <p class="empty-title">Oops… You just found an error page</p>
  <p class="empty-subtitle text-muted">
  There was a problem with your request.
  </p>
  <div class="empty-action">
    <a href="/" class="btn btn-primary">
        <!-- Download SVG icon from http://tabler-icons.io/i/arrow-left -->
        <i class="ti ti-arrow-narrow-left fs-2 me-1"></i>Take me home
    </a>
  </div> 
@endsection