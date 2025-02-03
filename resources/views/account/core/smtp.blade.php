@extends('_layouts.portal')

@section('title', 'SMTP Settings')

@section('page-styles')
@include('account.partials.vstyle')
@endsection

@section('content')
<div class="container-fluid">
  <div class="row">
    <div class="col-12">
      @include('_layouts.sections.misc.notif-alerts')
      <div class="row">
        <div class="col-md-3 mb-2 mb-md-0">
          @include('account.partials.sidemenu')
        </div>
        <div class="col-md-9 col-12">

        </div>
      </div>
    </div>
  </div>
</div>
@endsection
