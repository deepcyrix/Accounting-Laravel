@extends('_layouts.' . userside())

@section('title', 'Account Settings')
@section('page-styles')
<style>
  .alert-container .alert{
    width: 448px;
    margin-bottom: 0px
  }
</style>
@endsection
@section('header-actions')
<div class="col-auto ms-auto">
  <div class="alert-container d-flex justify-content-end p-0" id="alert-con">
    @include('_partials.error-alert')
    @include('_partials.warning-alert')
    @include('_partials.danger-alert')
    @include('_partials.info-alert')
  </div>
</div>
@endsection
@section('content')
  <div class="container-fluid">
    <div class="card">
      <div class="row g-0">
        <div class="col-3 d-md-block border-end">
          @include('account.partials.settings-sidemenu')
        </div>
        <div class="col d-flex flex-column">
          <div class="card-body">
            <h2 class="mt-1 mb-4">Security Setting</h2>
            <div class="row g-3">
              <div class="col-lg-6 col-sm-12">
                <div class="card border">
                  <div class="card-body row m-1">
                      <div class="col-12">
                          <div class="fs-3">Protect your Account.</div>
                          <div class="mb-3 fs-3 text-primary">Change Password.</div>
                          <div class="text-muted mb-4">It is a good idea to change your password into a strong password that you're not using elsewhere.</div>
                          <div class="text-end">
                            <a href="{{ route('account.password-change') }}" class="btn btn-outline-primary text-center stretched-link">
                              <i class="ti ti-chevron-right icon m-auto"></i>
                            </a>
                          </div>
                      </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6 col-sm-12">
                <div class="card border">
                  <div class="card-body row m-1">
                      <div class="col-12">
                          <div class="fs-3">Need more Security?</div>
                          <div class="mb-3 fs-3 text-primary">Use Two-Factor Authentication.</div>
                          <div class="text-muted mb-4">We will ask a code everytime you login from unrecognized device or browser.</div>
                          <div class="text-end">
                            <a href="{{ route('account.2fa') }}" class="btn btn-outline-primary stretched-link">
                              <i class="ti ti-chevron-right icon m-auto"></i>
                            </a>
                          </div>
                      </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="card border mt-4 mb-3">
              <div class="card-header">
                <h5 class="card-title h5">Your logged-in devices</h5>
              </div>
              <div class="card-body px-0">
                <div class="divide-y">
                  @foreach($devices as $device)
                    <div>
                      <div class="row px-3">
                        <span class="icon me-3"><i class="ti ti-device-desktop"></i></span>
                        <div class="col">
                          <a href="#" class="text-body d-block">{{ $device->device_info }}</a>
                          <div class="d-block text-muted mt-n1">
                            {{ $device->os }} &#183;
                            <span class="badge bg-green-lt text-capitalize fw-normal fs-6 my-auto">
                              {{ Carbon\Carbon::parse($device->last_activity)->diffForHumans() }}
                            </span>
                          </div>
                        </div>
                        <div class="card-actions col-auto d-flex">
                          <div class="dropdown d-flex align-items-center">
                            <a href="#" class="btn-action dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                              <i class="ti ti-dots-vertical icon"></i>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end">
                              <a class="dropdown-item" href="#">Not you?</a>
                              @if ($current_session_id == $device->session_id)
                                <a class="dropdown-item" href="#">This Device</a>
                              @else
                                <a class="dropdown-item" href="{{ route('account.devices.logoutDevice', ['device_id' => $device->id]) }}">Log out</a>
                              @endif
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  @endforeach
                </div>
              </div>
              <div class="card-footer">
                <div class="d-flex justify-content-end">
                  <a href="#" @if(count($devices) > 1) data-bs-toggle="modal" data-bs-target="#entity-password" @endif >Log out of all sessions</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('modals')
<div class="modal modal-blur fade" id="entity-password" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
    <form id="password-form" action="{{ route('account.devices.logoutAll') }}" method="POST" enctype="multipart/form-data">
    @csrf
      <div class="modal-content">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="modal-status bg-primary"></div>
        <div class="modal-body text-center py-4">
          <h3>Enter your password</h3>
          <div class="modal-body">
            <div class="input-group">
              <input type="password" name="password" id="password" class="form-control">
            </div>
        </div>
        </div>
        <div class="modal-footer">
          <div class="w-100">
            <div class="row">
              <div class="col"><a href="#" class="btn w-100" data-bs-dismiss="modal">
                  Cancel
                </a></div>
              <div class="col"><button type="submit" class="btn btn-primary w-100" data-bs-dismiss="modal">
                  <i class="ti ti-file-import me-1"></i> Submit
                </button></div>
            </div>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>

@endsection
