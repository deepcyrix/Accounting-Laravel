@extends('_layouts.deep')

@section('title', 'Dashboard')

@section('vendor-styles')
  <link href="{{ asset('css/tabler-flags.min.css') }}" rel="stylesheet"/>
  <link href="{{ asset('css/tabler-payments.min.css') }}" rel="stylesheet"/>
  <link href="{{ asset('css/tabler-vendors.min.css') }}" rel="stylesheet"/>
@endsection

@section('page-styles')
  <link rel="stylesheet" href="{{ asset('doi/css/styles/interface/contents/avatar.css')}}">
  <link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-first-style.css')}}">
  <link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-second-style.css')}}">
<style>
  .cc-widget {
    position: relative;
  }
  .cc-widget > i {
    font-size: 4rem;
    position: absolute;
    bottom: 0px;
    right: 0px;
  }
  a.app-item:hover {
    border: 1px solid var(--tblr-primary);
  }
</style>
@endsection

@section('content')
  <div class="container-fluid">
    <div id="widgets" class="row row-deck row-cards">
      <div class="col-sm-3 col-lg-4">
        <div class="card">
          <div class="card-body">
            <div class="d-flex align-items-center">
              <div class="subheader">Users</div>
              <div class="ms-auto lh-1">
                <div class="dropdown">
                  <a class="dropdown-toggle text-muted" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Last 30 days</a>
                  <div class="dropdown-menu dropdown-menu-end">
                    <a class="dropdown-item active" href="#">Last 30 days</a>
                    <a class="dropdown-item" href="#">Last 3 months</a>
                    <a class="dropdown-item" href="#">Last 6 months</a>
                  </div>
                </div>
              </div>
            </div>
            <div class="d-flex align-items-baseline">
              <div class="h1 mb-0 me-2">1,224</div>
              <div class="me-auto">
                <span class="text-green d-inline-flex align-items-center lh-1">
                  8% 
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon ms-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><polyline points="3 17 9 11 13 15 21 7" /><polyline points="14 7 21 7 21 14" /></svg>
                </span>
              </div>
            </div>
          </div>
          <div class="d-flex mx-3 mb-3">
            <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#inviteUser">
              Invite User
            </a>
            <div class="cc-widget ms-auto"><i class="ti ti-users text-muted"></i></div>
          </div>
        </div>
      </div>

      <div class="col-sm-3 col-lg-4">
        <div class="card">
          <div class="card-body">
            <div class="d-flex align-items-center">
              <div class="subheader">Organizations</div>
              <div class="ms-auto lh-1">
                <div class="dropdown">
                  <a class="dropdown-toggle text-muted" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Last 30 days</a>
                  <div class="dropdown-menu dropdown-menu-end">
                    <a class="dropdown-item active" href="#">Last 30 days</a>
                    <a class="dropdown-item" href="#">Last 3 months</a>
                    <a class="dropdown-item" href="#">Last 6 months</a>
                  </div>
                </div>
              </div>
            </div>
            <div class="d-flex align-items-baseline">
              <div class="h1 mb-0 me-2">103</div>
              <div class="me-auto">
                <span class="text-green d-inline-flex align-items-center lh-1">
                  3%
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon ms-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><polyline points="3 17 9 11 13 15 21 7" /><polyline points="14 7 21 7 21 14" /></svg>
                </span>
              </div>
            </div>
          </div>
          <div class="d-flex mx-3 mb-3">
            <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addOrg">
              Add Organization
            </a>
            <div class="cc-widget ms-auto"><i class="ti ti-building-bank text-muted"></i></div>
          </div>
        </div>       
      </div>

      <div class="col-sm-3 col-lg-4">
        <div class="card">
          <div class="card-body">
            <div class="d-flex align-items-center">
              <div class="subheader">Platforms</div>
              <div class="ms-auto lh-1">
                <div class="dropdown">
                  <a class="dropdown-toggle text-muted" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Last 30 days</a>
                  <div class="dropdown-menu dropdown-menu-end">
                    <a class="dropdown-item active" href="#">Last 30 days</a>
                    <a class="dropdown-item" href="#">Last 3 months</a>
                    <a class="dropdown-item" href="#">Last 6 months</a>
                  </div>
                </div>
              </div>
            </div>
            <div class="d-flex align-items-baseline">
              <div class="h1 mb-0 me-2">5</div>
            </div>
          </div>
          <div class="d-flex mx-3 mb-3">
            <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPlatform">
              </i>Add Platform
            </a>
            <div class="cc-widget ms-auto"><i class="ti ti-apps{{-- app-window --}} text-muted"></i></div>
          </div>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-body">
        
      </div>
    </div>
  </div>
@endsection

@section('modals')
<!-- =========================== Users Invitation modal ========================= --> 
  <div class="modal fade scroll-out align-top" id="inviteUser" tabindex="-1" role="dialog" aria-labelledby="overlayInviteUserLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable short">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="overlayInviteUserLabel">Invite Users</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="scroll-track-visible">
            <form>
              <div class="row">
                <div id="users-info" class="col-12 {{-- border rounded-2 p-3 mt-1 mb-4 --}}">
                  <div class="row">
                    <div class="col-md-4 mb-3">
                      <label class="form-label required">Name</label>
                      <input type="text" class="form-control" name="user-name" placeholder="Name">
                    </div>
                    <div class="col-md-4 mb-3">
                      <label class="form-label required">Email</label>
                      <input type="email" class="form-control" name="user-email" placeholder="Email">
                    </div>
                    <div class="col-md-4 mb-3">
                      <label class="form-label">Position</label>
                      <input type="text" class="form-control" name="user-position" placeholder="Position">
                    </div>
                  </div>
                </div>
                <hr class="mt-3">
                <div class="col-6 mb-3">
                  <label class="form-label required">Organization</label>
                  <select id="select-org" class="avatarselect-placeholder-clear" name="avatar">
                    <option></option>
                    <option value="000m">Mallory Hulme</option>
                    <option value="002m">Dunn Slane</option>
                    <option value="003m">Emmy Levet</option>
                    <option value="000f">Maryjo Lebarree</option>
                    <option value="001f">Kellie Skingley</option>
                    <option value="002f">Christabel Charlwood</option>
                    <option value="003f">Lorry Mion</option>
                 </select>
                 <small class="form-hint mt-1">If the Organization does not exist, kindly <a href="#" data-bs-toggle="modal" data-bs-target="#addOrg">Add New</a> entry first</small>
                </div>
                <div class="col-6 mb-3">
                  <label class="form-label required">System Role</label>
                  <select class="basic tblr-input-round" id="system-role">
                    <option></option>
                    <option value="01">Superadmin</option>
                    <option value="02">Administration</option>
                    <option value="03">Manager</option>
                    <option value="04">Organization Owner</option>
                  </select>
                </div>
              </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="button" class="btn btn-primary">Invite User</button>
          </form>
        </div>
      </div>
    </div>
  </div>

<!-- =========================== Add Organization modal ========================= --> 
  <div class="modal fade scroll-out align-top" id="addOrg" tabindex="-1" role="dialog" aria-labelledby="overlayAddOrgLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable short">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="overlayAddOrgLabel">Add Organization</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="scroll-track-visible">
            <form>
              <div class="row">
                <div class="col-md-12 mb-3">
                  <label class="form-label required">Organization Name</label>
                  <input type="text" class="form-control" name="user-name" placeholder="Organization Name">
                </div>
                <div class="col-md-3 mb-3">
                  <label class="form-label required">Organization Type</label>
                    <div {{-- class="pt-2" --}}>
                      <label class="form-check form-check-inline">
                        <input id="type-local" class="form-check-input" type="radio" name="org-type" value="local">
                        <span class="form-check-label">Local</span>
                      </label>
                      <label class="form-check form-check-inline">
                        <input id="type-foreign" class="form-check-input" type="radio" name="org-type" value="local">
                        <span class="form-check-label">Foreign</span>
                      </label>
                    </div>
                </div>
                <div class="col-md-5 mb-3">
                  <label class="form-label">Industry Type</label>
                  <select class="basic tblr-input-round" id="industry-type">
                    <option></option>
                    <option value="01">Agriculture; plantations;other rural sectors</option>
                    <option value="02">Basic Metal Production</option>
                    <option value="03">Chemical industries</option>
                    <option value="04">Commerce</option>
                  </select>
                </div>
                <div class="col-md-4 mb-3">
                  <label class="form-label">Organization Status</label>
                  <select class="basic tblr-input-round" id="org-status">
                    <option></option>
                    <option value="01">Onboarding</option>
                    <option value="02">Active</option>
                    <option value="03">Inactive</option>
                    <option value="04">Archived</option>
                  </select>
                </div>
                <div class="col-md-12 mb-3">
                  <label class="form-label required">Platform Subscriptions</label>
                  <div class="row"> 
                    <div class="col-md-6 mb-3">
                      <div class="form-selectgroup form-selectgroup-boxes d-flex flex-column">
                        <label class="form-selectgroup-item flex-fill">
                          <input type="checkbox" name="platform-subs" value="filewell" class="form-selectgroup-input">
                          <div class="form-selectgroup-label d-flex align-items-center p-3">
                            <div class="me-3">
                              <span class="form-selectgroup-check"></span>
                            </div>
                            <div>
                              <span><img src="{{ asset('doi/assets/branding/fw-logo-icon.ico') }}" height="40px" class="me-3  "></span>
                              <span class="text-primary">Filewell</span>
                            </div>
                          </div>
                        </label>
                      </div>
                    </div>
                    <div class="col-md-6 mb-3">
                      <div class="form-selectgroup form-selectgroup-boxes d-flex flex-column">
                        <label class="form-selectgroup-item flex-fill">
                          <input type="checkbox" name="platform-subs" value="filewell" class="form-selectgroup-input">
                          <div class="form-selectgroup-label d-flex align-items-center p-3">
                            <div class="me-3">
                              <span class="form-selectgroup-check"></span>
                            </div>
                            <div>
                              <span><img src="{{ asset('doi/assets/branding/fw-logo-icon.ico') }}" height="40px" class="me-3  "></span>
                              <span class="text-primary">Prime91</span>
                            </div>
                          </div>
                        </label>
                      </div>
                    </div>
                    <div class="col-md-6 mb-3">
                      <div class="form-selectgroup form-selectgroup-boxes d-flex flex-column">
                        <label class="form-selectgroup-item flex-fill">
                          <input type="checkbox" name="platform-subs" value="filewell" class="form-selectgroup-input">
                          <div class="form-selectgroup-label d-flex align-items-center p-3">
                            <div class="me-3">
                              <span class="form-selectgroup-check"></span>
                            </div>
                            <div>
                              <span><img src="{{ asset('doi/assets/branding/fw-logo-icon.ico') }}" height="40px" class="me-3  "></span>
                              <span class="text-primary">Prime Overflow</span>
                            </div>
                          </div>
                        </label>
                      </div>
                    </div>
                    <div class="col-md-6 mb-3">
                      <div class="form-selectgroup form-selectgroup-boxes d-flex flex-column">
                        <label class="form-selectgroup-item flex-fill">
                          <input type="checkbox" name="platform-subs" value="filewell" class="form-selectgroup-input">
                          <div class="form-selectgroup-label d-flex align-items-center p-3">
                            <div class="me-3">
                              <span class="form-selectgroup-check"></span>
                            </div>
                            <div>
                              <span><img src="{{ asset('doi/assets/branding/fw-logo-icon.ico') }}" height="40px" class="me-3  "></span>
                              <span class="text-primary">Velocity</span>
                            </div>
                          </div>
                        </label>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="button" class="btn btn-primary">Invite User</button>
          </form>
        </div>
      </div>
    </div>
  </div>


<!-- =========================== Add Platforms modal ========================= -->
  <div class="modal fade scroll-out align-top" id="addPlatform" tabindex="-1" role="dialog" aria-labelledby="overlayAddPlatformLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable short">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="overlayAddPlatformLabel">Invite Users</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="scroll-track-visible">
            <form>
              <div class="row">
                <div id="users-info" class="col-12 border rounded-2 p-3 mt-1 mb-4">
                  <div class="row">
                    <div class="col-md-4 mb-3">
                      <label class="form-label required">Name</label>
                      <input type="text" class="form-control" name="user-name" placeholder="Name">
                    </div>
                    <div class="col-md-4 mb-3">
                      <label class="form-label required">Email</label>
                      <input type="email" class="form-control" name="user-email" placeholder="Email">
                    </div>
                    <div class="col-md-4 mb-3">
                      <label class="form-label">Position</label>
                      <input type="text" class="form-control" name="user-position" placeholder="Position">
                    </div>
                  </div>
                </div>
                <div class="col-6 mt-1 mb-3">
                  <label class="form-label required">Organization</label>
                  <select id="select-key-person" class="avatarselect-placeholder-clear" name="avatar" multiple>
                    <option></option>
                    <option value="000m">Mallory Hulme</option>
                    <option value="002m">Dunn Slane</option>
                    <option value="003m">Emmy Levet</option>
                    <option value="000f">Maryjo Lebarree</option>
                    <option value="001f">Kellie Skingley</option>
                    <option value="002f">Christabel Charlwood</option>
                    <option value="003f">Lorry Mion</option>
                 </select>
                 <small class="form-hint mt-1">If you cannot find the Organization, kindly <a href="">Add New</a> entry</small>
                </div>
                <div class="col-6 mb-3">
                  <label class="form-label required">System Role</label>
                  <select id="select-team-assigned" class="avatarselect-placeholder-clear" name="avatar" multiple>
                    <option></option>
                    <option value="000m">Mallory Hulme</option>
                    <option value="002m">Dunn Slane</option>
                    <option value="003m">Emmy Levet</option>
                    <option value="000f">Maryjo Lebarree</option>
                    <option value="001f">Kellie Skingley</option>
                    <option value="002f">Christabel Charlwood</option>
                    <option value="003f">Lorry Mion</option>
                 </select>
                </div>
              </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="button" class="btn btn-primary">Invite User</button>
          </form>
        </div>
      </div>
    </div>
  </div>

@endsection

@section('vendor-scripts')
  <script src="{{asset('doi/js/vendors/select2.full.min.js')}}"></script>
@endsection

@section('page-scripts')
  <script src="{{asset('doi/js/vendors/select2.full.min.js')}}"></script>
  <script type="text/javascript">   
    $("#select-org").select2({
      placeholder: "Select Organization",
      templateResult: formatResult,
      templateSelection: formatSelect,
      dropdownAutoWidth: true,
      allowClear: true,
      width: '100%',
      dropdownParent: $('#inviteUser')
    });        
    $("#system-role").select2({
      placeholder: "Select System Role",
      dropdownAutoWidth: true,
      allowClear: true,
      width: '100%',
      dropdownParent: $('#inviteUser')
    });         
    $("#industry-type").select2({
      placeholder: "Select Industry Type",
      dropdownAutoWidth: true,
      allowClear: true,
      width: '100%',
      dropdownParent: $('#addOrg')
    });     
    $("#org-status").select2({
      placeholder: "Select Status",
      dropdownAutoWidth: true,
      allowClear: true,
      width: '100%',
      dropdownParent: $('#addOrg')
    });

    function formatSelect (avatar) {
      if (!avatar.id) {
      return avatar.text;
    }
      var baseUrl = avatar.element.value.toLowerCase()
      var $avatar = $(`<span class="d-flex align-items-center"><img src="/static/avatars/`+baseUrl+`.jpg" class="avatar avatar-xs avatar-rounded me-2" /> `+avatar.text+` </span>`);
      return $avatar;
    };
    function formatResult (avatar) {
      if (!avatar.id) {
      return avatar.text;
    }
      var baseUrl = avatar.element.value.toLowerCase()
      var $avatar = $(`<span class="d-flex align-items-center"><img src="/static/avatars/`+baseUrl+`.jpg" class="avatar avatar-xs avatar-rounded me-2" /> `+avatar.text+` </span>`);
      return $avatar;
    };
  </script>

  {{-- <script type="text/javascript">
    $(window).on('load',function(){
      $('#inviteUser').modal('show');
    });
  </script> --}}
@endsection



