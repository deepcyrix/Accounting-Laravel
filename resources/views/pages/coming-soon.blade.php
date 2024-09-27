@extends('_layouts.error')

@section('title', 'Coming Soon (Under Development Page)')

@section('content')
<img src="{{ asset('doi/assets/illustrations/coming-soon.png') }}" alt="">
<h1 class="empty-header"><strong>Coming Soon!</strong></h1>
<p class="empty-title">Exciting New Features Are On The Way</p>
<p class="empty-subtitle text-muted">
  We're currently working on developing new features to improve your experience. Thank you for your patience, and we can't wait to share the updates with you soon!
</p>
<div class="empty-action">
  <a href="/" class="btn btn-primary">
    <i class="ti ti-arrow-left icon"></i>
    Take me home
  </a>
</div>
@endsection