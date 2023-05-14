@extends('_layouts.error')

@section('title', 'Error 503 (Under Maintenance Page)')

@section('content')
<img src="{{ asset('doi/images/illustrations/503.png') }}" alt="Error 503 (Under Maintenance Page)">
<h1 class="empty-header"><strong>503</strong></h1>
<p class="empty-title">Temporarily down for maintenance</p>
<p class="empty-subtitle text-muted">
  Sorry for the inconvenience but we’re performing some maintenance at the moment. We’ll be back online shortly!
</p>
<div class="empty-action">
  <a href="/" class="btn btn-primary">
    <i class="ti ti-arrow-left icon"></i>
    Take me home
  </a>
</div>
@endsection