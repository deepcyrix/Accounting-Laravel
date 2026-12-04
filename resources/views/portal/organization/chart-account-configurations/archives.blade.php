@extends('_layouts.portal')

@section('title','Chart Of Account Configurations')

@section('page-styles')
<meta name="csrf-token" content="{{ csrf_token() }}">
<style type="text/css">
  .dtheader {
    background: #fff !important; color: #1ea1f1 !important; /*206bc4*/
  }
  .alert-container .alert{
    width: 448px;
    margin-bottom: 0px;
  }
</style>
@endsection

@section('header-actions')
<div class="col-auto ms-auto">
  <div class="alert-container p-0" id="alert-con" >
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
      <div class="col-2 d-md-block border-end">
        @include('portal.organization._partials.sidemenu')
      </div>
      <div class="col d-flex flex-column mb-4">
        <div class="card-body">
          <!-- Header -->
          <div class="card mb-4">
            <div class="card-body d-flex justify-content-between align-items-center">
              <div>
                <h3 class="card-title mb-1"><i class="ti ti-hierarchy-3 me-1"></i> Chart of Account Configurations</h3>
                <small class="text-muted">List of all account groups used in the chart of accounts.</small>
              </div>
              <div>
                <button type="button" class="btn btn-outline-primary" id="batch-restore-btn"
                  data-url="{{ route('portal.organization.chart-accounts.batch-restore') }}"
                  data-csrf="{{ csrf_token() }}">
                  <i class="ti ti-restore me-1"></i> Restore Selected
                </button>
              </div>
            </div>
          </div>

          <!-- Filters -->
          <div class="card mb-3">
            <div class="card-body">
              <div class="col-md-4">
                @include('_partials.forms.search')
              </div>
            </div>
          </div>

          <!-- Chart of Accounts Table -->
          <div class="mb-3">
            <ul class="nav nav-tabs">
              
              <!-- All Tab -->
              <li class="nav-item cursor-pointer">
                <a 
                  class="nav-link {{ !$filter ? 'active' : '' }}" 
                  href="{{ route('portal.organization.chart-accounts.archives', ['filter' => '']) }}"
                >
                  All
                </a>
              </li>

              <!-- Dynamic Parent Tabs -->
              @foreach($roots as $root)
                <li class="nav-item cursor-pointer">
                  <a
                    class="nav-link {{ $filter === $root->label_name ? 'active' : '' }}"
                    href="{{ route('portal.organization.chart-accounts.archives', ['filter' => $root->label_name]) }}"
                    title="{{ $root->label_name }}"
                  >
                    {{ \Illuminate\Support\Str::limit($root->label_name, 50) }}
                  </a>
                </li>
              @endforeach

            </ul>
          </div>

          <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
              <h4 class="mb-0"><i class="ti ti-table me-1"></i> </h4>
              <span class="badge bg-secondary">Total Accounts: {{ $chart_accounts->count() }}</span>
            </div>

            <div class="tag_container">
              @include('portal.organization.chart-account-configurations.table')
            </div>
          </div>

        </div>
      </div>

    </div>
  </div>
</div>
@endsection


@section('modals')
  <!--RESTORE MODAL -->
  <x-modal.restore id="entity-restore" form="entity-restore-form">
    <!--message variable optional message="message" -->
  </x-modal.restore>
@endsection

@section('vendor-scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('doi/js/vendors/regex.js') }}"></script>
@endsection

@section('page-scripts')

@include('_partials.validation-js')
@include('_partials.checkbox-js')
@include('_partials.forms.search-js')
@include('_partials.modals.batch-delete-js')
@include('_partials.modals.delete-js')

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const restoreMessage = sessionStorage.getItem('chartAccountRestoreSuccess');
    if (restoreMessage) {
      sessionStorage.removeItem('chartAccountRestoreSuccess');
      if (typeof toastr !== 'undefined') {
        toastr.success(restoreMessage, 'Success', {
          progressBar: true,
          closeButton: true,
          positionClass: 'toast-top-right',
        });
      } else {
        flashAlert(restoreMessage, 'success');
      }
    }

    const btn = document.getElementById('batch-restore-btn');
    if (!btn) return;

    btn.addEventListener('click', async function () {
      const ids = Array.from(document.querySelectorAll('.archive-select:checked')).map((cb) => cb.value);

      if (!ids.length) {
        alert('Select at least one archived account group to restore.');
        return;
      }

      btn.disabled = true;

      try {
        const res = await fetch(btn.dataset.url, {
          method: 'POST',
          headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': btn.dataset.csrf,
          },
          body: JSON.stringify({ ids }),
        });

        const data = await res.json().catch(() => ({}));

        if (!res.ok) {
          const errs = data.errors
            ? Object.values(data.errors).flat().join(' ')
            : (data.message || `HTTP ${res.status}`);
          throw new Error(errs);
        }

        sessionStorage.setItem('chartAccountRestoreSuccess', data.message || 'Successfully restored account groups.');
        window.location.reload();
      } catch (err) {
        alert(err.message || 'Restore failed.');
      } finally {
        btn.disabled = false;
      }
    });
  });
</script>

@endsection
