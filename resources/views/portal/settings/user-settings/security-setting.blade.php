@extends('_layouts.portal')

@section('title', 'Account Settings')

@section('content')
  <div class="container-xl">
    <div class="card">
      <div class="row g-0">
        <div class="col-3 d-md-block border-end">
          @include('portal.settings.user-settings.account-settings-sidemenu')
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
                            <a href="{{ route('portal.user-settings.change-password-setting') }}" class="btn btn-outline-primary text-center stretched-link">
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
                            <a href="{{ route('portal.user-settings.two-factor-auth') }}" class="btn btn-outline-primary stretched-link">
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
                  <div>
                    <div class="row px-3">
                      <span class="icon me-3"><i class="ti ti-device-desktop"></i></span>
                      <div class="col">
                        <a href="#" class="text-body d-block">Mac - Makati, Philippines</a>
                        <div class="d-block text-muted mt-n1">
                          Chrome &#183; <span class="badge bg-green-lt text-capitalize fw-normal fs-6 my-auto">Active Now</span>
                        </div>
                      </div>
                      <div class="card-actions col-auto d-flex">
                        <div class="dropdown d-flex align-items-center">
                          <a href="#" class="btn-action dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="ti ti-dots-vertical icon"></i>
                          </a>
                          <div class="dropdown-menu dropdown-menu-end">
                            <a class="dropdown-item" href="#">Not you?</a>
                            <a class="dropdown-item" href="#">Log out</a>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div>
                    <div class="row px-3">
                      <span class="icon me-3"><i class="ti ti-device-mobile"></i></span>
                      <div class="col text-truncate">
                        <a href="#" class="text-body d-block">iPhone 13 Pro Max - Makati, Philippines</a>
                        <div class="d-block text-muted text-truncate mt-n1">
                          Chrome Mobile &middot 7 hours ago
                        </div>
                      </div>
                      <div class="card-actions col-auto d-flex">
                        <div class="dropdown d-flex align-items-center">
                          <a href="#" class="btn-action dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="ti ti-dots-vertical icon"></i>
                          </a>
                          <div class="dropdown-menu dropdown-menu-end">
                            <a class="dropdown-item" href="#">Not you?</a>
                            <a class="dropdown-item" href="#">Log out</a>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div>
                    <div class="row px-3">
                      <span class="icon me-3"><i class="ti ti-device-mobile"></i></span>
                      <div class="col text-truncate">
                        <a href="#" class="text-body d-block">iPhone 13 Pro Max - Makati, Philippines</a>
                        <div class="d-block text-muted text-truncate mt-n1">
                          Chrome Mobile &middot 1 day ago
                        </div>
                      </div>
                      <div class="card-actions col-auto d-flex">
                        <div class="dropdown d-flex align-items-center">
                          <a href="#" class="btn-action dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="ti ti-dots-vertical icon"></i>
                          </a>
                          <div class="dropdown-menu dropdown-menu-end">
                            <a class="dropdown-item" href="#">Not you?</a>
                            <a class="dropdown-item" href="#">Log out</a>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div>
                    <div class="row px-3">
                     <span class="icon me-3"><i class="ti ti-device-desktop"></i></span>
                      <div class="col text-truncate">
                        <a href="#" class="text-body d-block">Mac - Makati, Philippines</a>
                        <div class="d-block text-muted text-truncate mt-n1">
                          Chrome &middot January 9, 2022
                        </div>
                      </div>
                      <div class="card-actions col-auto d-flex">
                        <div class="dropdown d-flex align-items-center">
                          <a href="#" class="btn-action dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="ti ti-dots-vertical icon"></i>
                          </a>
                          <div class="dropdown-menu dropdown-menu-end">
                            <a class="dropdown-item" href="#">Not you?</a>
                            <a class="dropdown-item" href="#">Log out</a>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="card-footer">
                <div class="d-flex justify-content-end">
                  <a href="#">Log out of all sessions</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection