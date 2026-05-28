@extends('_layouts.portal')

@section('title', "{$debit_note->code} Debit Note")

@section('vendor-styles')
  @include('_partials.solarform-style')
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/timeline.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/inflows/forms.css')}}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/doc-headers.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
<style>
  .alert-container .alert{
    width: 100%;
  }
  .ck-editor__main .ck-editor__editable{
    height: 120px;
  }
</style>
@endsection

@section('content')
<div class="container-fluid px-4">
  <div class="row">
    <div class="col-lg-9 col-sm-12 mb-3">
      <!-- statuses -->
      <div class="row">
        <div class="col-12 text-center px-2">
          @include('_partials.steps', ['statuses' => $statuses, 'model' => $debit_note])
        </div> 
      </div>
      <!-- /statuses -->
      <div class="row">
        @include('portal.inflows.debit-notes.document')
      </div>
    </div>

    <div class="col-lg-3 col-sm-12 mb-3">
      <div class="alert-container p-0 m-0" id="alert-con">
        @include('_partials.error-alert')
        @include('_partials.warning-alert')
        @include('_partials.danger-alert')
        @include('_partials.info-alert')
      </div>
      @if(
        $debit_note->currentStatus()->name == 'Draft' &&
        in_array($invoice->currentStatus()?->name, ['Sent to client', 'Partially collected'])
      )
        <div class="card border-0 mb-3">
          <div class="card-body row m-1">
            <div class="col-12">
              {{-- @can('approver cash-vouchers') --}}
                <form action="{{ route('portal.debit-notes.for-approval', ['invoice' => encrypt($invoice->code), 'debit_note' => encrypt($debit_note->code)]) }}" method="POST">
                  @csrf
                  <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-outline-success mb-1">
                      <i class="ti ti-file-like icon"></i>
                      Save For Approval
                    </button>
                  </div>
                </form>
              {{-- @endcan --}}
              <div class="d-grid gap-2">
                <a 
                  href="{{ route('portal.debit-notes.edit', ['invoice' => encrypt($invoice->code),'debit_note' => encrypt($debit_note->code)]) }}"
                  class="btn btn-outline-primary mb-1 update-record">
                  <i class="ti ti-edit icon"></i>
                  <span>
                      Edit Entry
                  </span>
                </a>
              </div>
            </div>
          </div>
        </div>
      @endif
      @if (
        $debit_note->currentStatus()->name == 'For Approval' &&
        in_array($invoice->currentStatus()?->name, ['Sent to client', 'Partially collected'])
      )
        <div class="card border-0 mb-3">
          <div class="card-body row m-1">
            <form action="{{ route('portal.debit-notes.approve', ['invoice' => encrypt($invoice->code), 'debit_note' => encrypt($debit_note->code)]) }}" method="POST">
              @csrf
              <div class="d-grid gap-2">
                <button type="submit" id="approve-entry-btn" class="btn btn-success mb-1">
                  <i class="ti ti-file-like icon"></i>
                  Mark as Approved
                </button>
              </div>
            </form>
          </div>
        </div>
      @endif
      @if ($debit_note->currentStatus()->name != 'Approve')
        <div class="card border-0 mb-3">
          <div class="card-body row m-1">
            <div class="col-12">
              <div class="d-grid gap-2">
                <a 
                  href="#"
                  class="btn btn-outline-danger mb-1 delete-record"
                  data-bs-toggle="modal"
                  data-bs-target="#entity-delete"
                  data-url="{{ route('portal.debit-notes.destroy', ['invoice' => encrypt($invoice->code), 'debit_note' => encrypt($debit_note->code)]) }}"
                  >
                  <i class="ti ti-trash icon"></i>
                  <span>
                    Delete Entry
                  </span>
                </a>
              </div>
            </div>
          </div>
        </div>
      @endif
      {{-- @include('_particles.print-doc', [
        'routePrefix' => 'debit-notes', 
        'cipher' => encrypt($debit_note->code)
      ]) --}}

      <div class="card border-0 mb-3">
        <div class="card-body row m-1">
          <div class="col-12">
            <div class="d-grid gap-2">
              <div class="mt-1">
                <div class="form-label">PDF Options</div>
              </div>
              <button id="btn-print" class="btn btn-outline-primary">
                <span id="button-text">
                  <i class="ti ti-printer icon"></i>
                  Print Document
                </span>
                <div id="spinner" class="spinner-border text-white text-center" role="status" style="display: none;"></div>
              </button>
            </div>
          </div>
        </div>
      </div>
      @include('_partials.displays.activity-log', [
        'activities' => $activities, 'entity' => 'Debit Note'
      ])
      {{-- <div class="card border-0 mb-3">
        <div class="card-body row m-1">
          <div class="col-12">
            <div class="d-grid gap-2">

            </div>
          </div>
        </div>
      </div> --}}
    </div>

  </div>
</div>
@endsection

@section('modals')
  @include('_partials.modals.delete', ['entity' => 'Debit Note'])
@endsection


@section('vendor-scripts')
  <script src="{{ asset('doi/js/scripts/functions/doc-loadprint.js') }}"></script>
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="//cdnjs.cloudflare.com/ajax/libs/numeral.js/2.0.6/numeral.min.js"></script>
  <script src="https://cdn.ckeditor.com/ckeditor5/41.1.0/classic/ckeditor.js"></script>
  @include('_partials.modals.delete-js')
@endsection

@section('page-scripts')
@endsection
