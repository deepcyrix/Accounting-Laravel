<style>
  .text-decoration-none .card:hover{
    border-color:var(--tblr-primary);
    background: rgba(32, 107, 196, 0.04);
  }
</style>
@php
  $step1 = auser()->first_name && auser()->last_name && auser()->email;
  $step2 = auser()->organization?->profile?->email && auser()->organization?->profile?->tin;
  $step3 = auser()->organization?->customers?->count() > 0 && auser()->organization?->vendors?->count() > 0;
@endphp

{{-- @if(!$step1 && !$step2 && !$step3) --}}
<div id="setup-onboarding" class="alert alert-info bg-info-lt border border-primary  alert-dismissible pe-3 pb-3" role="alert">
  <h3 class="mb-1 text-primary">Setting Up</h3>
  <p class="text-muted pe-3">Welcome onboard! Feel free to explore or get started with setting things up.</p>

<!-- ============= Setup Account Process ============-->
  @if(!$step1)
  {{-- Initial Step Start --}}
    <a href="{{ route('account.profile') }}" class="text-decoration-none">
      <div class="card mb-2 ">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <i class="ti ti-user icon text-primary me-3"></i>
            <div>
              <div class="text-dark font-weight-semibold">Setup your account</div>
              <div class="text-muted fs-5">Profile and Security</div>
            </div>
          </div>
        </div>
      </div>
    </a>
  {{-- Initial Step End --}}
  @else
  {{-- Accomplished State Start
    !!!!!NOTE: If the user has successfully took this step, replace the initial step code block above into this to visually mark the step as accomplished --}}
    <label class="form-selectgroup-item flex-fill mb-2">
      <input type="checkbox" name="form-project-manager[]" value="1" class="form-selectgroup-input" checked disabled>
      <div class="form-selectgroup-label d-flex align-items-center p-3">
        <div class="me-3">
          <span class="form-selectgroup-check"></span>
        </div>
        <div class="form-selectgroup-label-content d-flex align-items-center">
          <i class="ti ti-user icon text-primary me-3"></i>
          <div style="text-align:left">
            <div class="text-dark font-weight-semibold">Setup your account</div>
            <div class="text-muted fs-5">Profile and Security</div>
          </div>
        </div>
      </div>
    </label>
  {{-- Accomplished State End --}}
  @endif
<!-- ============= Setup Masterlist Process ============-->

  @if(!$step2)
  {{-- Initial Step Start --}}
    <a href="{{ route('portal.organization.index') }}" class="text-decoration-none">
      <div class="card mb-2 ">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <i class="ti ti-building-community icon text-primary me-3"></i>
            <div style="text-align:left">
              <div class="text-dark font-weight-medium">Setup this organization</div>
              <div class="text-muted fs-5">Billing, Document, Users</div>
            </div>
          </div>
        </div>
      </div>
    </a>
  {{-- Initial Step End --}}
  @else
  {{-- Accomplished State Start
    !!!!!NOTE: If the user has successfully took this step, replace the initial step code block above into this to visually mark the step as accomplished --}}
    <label class="form-selectgroup-item flex-fill mb-2">
      <input type="checkbox" name="form-project-manager[]" value="2" class="form-selectgroup-input" checked disabled>
      <div class="form-selectgroup-label d-flex align-items-center p-3">
        <div class="me-3">
          <span class="form-selectgroup-check"></span>
        </div>
        <div class="form-selectgroup-label-content d-flex align-items-center">
          {{-- <span class="avatar me-3"></span> --}}
          <i class="ti ti-building-community icon text-primary me-3"></i>
          <div style="text-align:left">
            <div class="text-dark font-weight-medium">Setup this organization</div>
            <div class="text-muted fs-5">Billing, Document, Users</div>
          </div>
        </div>
      </div>
    </label>
  {{-- Accomplished State End --}}
  @endif
<!-- ============= Setup Masterlist Process ============-->
  @if(!$step3)
  {{-- Initial Step Start --}}
    <a href="{{ route('portal.master-lists.customers') }}" class="text-decoration-none">
      <div class="card mb-2 ">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <i class="ti ti-clipboard-list icon text-primary me-3"></i>
            <div>
              <div class="text-dark font-weight-medium">Setup Masterlists</div>
              <div class="text-muted fs-5">Customers, Projects, Items, Vendors</div>
            </div>
          </div>
        </div>
      </div>
    </a>
  {{-- Initial Step End --}}
  @else
  {{-- Accomplished State Start
    !!!!!NOTE: If the user has successfully took this step, replace the initial step code block above into this to visually mark the step as accomplished --}}
    <label class="form-selectgroup-item flex-fill mb-2">
      <input type="checkbox" name="form-project-manager[]" value="3" class="form-selectgroup-input" checked disabled>
      <div class="form-selectgroup-label d-flex align-items-center p-3">
        <div class="me-3">
          <span class="form-selectgroup-check"></span>
        </div>
        <div class="form-selectgroup-label-content d-flex align-items-center">

          <i class="ti ti-clipboard-list icon text-primary me-3"></i>
          <div style="text-align:left">
            <div class="text-dark font-weight-medium">Setup Masterlists</div>
            <div class="text-muted fs-5">Customers, Projects, Items, Vendors</div>
          </div>
        </div>
      </div>
    </label>
  @endif
  {{-- Accomplished State End --}}
  <a class="btn-close" type="button" data-bs-toggle="modal" data-bs-target="#modal-onboarding"></a>
</div>
{{-- @endif --}}
<div class="modal modal-blur fade" id="modal-onboarding" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
    <div class="modal-content">
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      <div class="modal-status bg-warning"></div>
      <div class="modal-body text-center py-4">
        <!-- Download SVG icon from http://tabler-icons.io/i/alert-triangle -->
        <i class="ti ti-alert-triangle icon text-warning fs-1"></i>
        <h3>Are you sure?</h3>
        <div class="text-muted">You have unfinished setup. Are you sure you want to skip this onboarding??</div>
      </div>
      <div class="modal-footer">
        <div class="w-100">
          <div class="row">
            <div class="col"><a href="#" class="btn w-100" data-bs-dismiss="modal">
                Cancel
              </a></div>
            <div class="col"><button href="#" class="btn btn-warning w-100" data-bs-dismiss="modal" aria-label="close" id="btn-close-alert">
                Yes!
              </button></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

