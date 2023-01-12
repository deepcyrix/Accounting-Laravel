@extends('_layouts.portal')

@section('title', 'Company Info')

@section('header-actions')
  <div class="col-auto ms-auto">
    <div class="btn-list">
      <form action="{{ route('portal.company.refresh') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-primary">
          <i class="ti ti-refresh icon"></i>
          Refresh Permissions
        </button>
      </form>
    </div>
  </div>     
@endsection

@section('content')
<div class="container-fluid">
  My  {{ auser()->organization->name }} permissions:<br><br>
  @foreach(auser()->getAllPermissions() as $perm)
  	<li>{{ $perm->name }}</li>
  @endforeach
</div>
@endsection