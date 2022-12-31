@extends('_layouts.portal')

@section('title', 'Change Password')

@section('page-styles')
  @include('account.partials.hstyle')
@endsection

@section('content')
<div class="container-fluid px-4">
  <div class="row">
    <div class="col-12">
      @include('_layouts.sections.misc.notif-alerts')
      <div class="row">
        <div class="col-md-3 mb-2 mb-md-0">
          @include('account.partials.sidemenu')
        </div>
        <div class="col-md-9 col-12">
          <div class="card border-0">
            <form method="POST" action="{{ route('user-password.update') }}">
              @csrf
              @method('PUT')
              <div class="card-body">
                <div class="row">
                  <div class="col-12 mb-3">
                    <label class="form-label required">Old Password: </label>
                    <input type="password" name="current_password" class="form-control  @error('current_password','updatePassword') is-invalid @enderror">
                    @error('current_password','updatePassword')
                    <span class="invalid-feedback" role="alert">
                      <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                  </div>
                  <div class="col-12 mb-3">
                    <label class="form-label required">New Password: </label>
                    <input type="password" name="password" class="form-control  @error('password','updatePassword') is-invalid @enderror">
                    @error('password','updatePassword')
                    <span class="invalid-feedback" role="alert">
                      <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                  </div>
                  <div class="col-12 mb-3">
                    <label class="form-label required">Retype New Password: </label>
                    <input type="password" name="password_confirmation" class="form-control  @error('password_confirmation','updatePassword') is-invalid @enderror">
                    @error('password_confirmation','updatePassword')
                    <span class="invalid-feedback" role="alert">
                      <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                  </div>
                </div>
              </div>
              <div class="card-footer border-0">
                <div class="col-12 mt-2 d-flex justify-content-end">
                  <button type="submit" class="btn btn-primary me-3">Save Changes</button>
                  <button class="btn btn-secondary">Reset</button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
