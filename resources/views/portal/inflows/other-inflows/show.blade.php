@extends('_layouts.portal')

@section('title', 'Other Inflow Details')

@section('vendor-styles')
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/dropdown-tree.css') }}">
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/timeline.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-first-style.css')}}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-second-style.css')}}">
<link rel="stylesheet" href="{{asset('doi/css/styles/forms/repeater.css')}}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
@include('_partials.solarform-style')
@endsection

@section('content')
  <div class="container-fluid px-4">
    <div class="row">
      <div class="col-lg-9 mb-3">
        <div class="card card-lg">
          <div class="card-body p-3" id="form-printable">
            <div class="row">
              <div class="col-4">
              </div>
              <div class="col-5"></div>
              <div class="col-3">
                <img id="client_logo" src="{{ getPrimeFile($org->logo) }}">
              </div>
            </div>
            <div class="row">
              <div class="col-3">
              </div>
              <div class="col-6 text-center">
                <h1 style="font-weight:800">OTHER INFLOW</h1>
              </div>
              <div class="col-3">
              </div>
            </div>
            <div class="row">
              <div class="col-4">
              </div>
              <div class="col-4">
              </div>
              <div class="col-4 text-right">
                 <strong class="trlabel">OT No. {{ $ot->code }}</strong>
              </div>
            </div>
            <div class="row mb-3">
              <div class="col-1"></div>
              <div class="col-10">
                <div class="card-table table-responsive">
                  <table class="table table-bordered table-vcenter" style="border-color:black;">
                    <tbody>
                      <tr>
                        <td class="col-4 trlabel ps-2">Project:</td>
                        <td class="col-8 p-1">
                          {{ $ot->project->name }}
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Customer:</td>
                        <td class="col-8 p-1">
                          {{ $ot->customer ? $ot->customer->entry : '-' }}
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Description:</td>
                        <td class="col-8 p-1">
                          {{ $ot->description }}
                        </td>
                      </tr>
                      @if($ot->frequency == 'onetime')
                      <tr>
                        <td class="col-4 trlabel ps-2">Expected Date:</td>
                        <td class="col-8 p-1">
                          {{ date('M d, Y', strtotime($ot->expected_date)) }}
                        </td>
                      </tr>
                      @else
                      <tr>
                        <td class="col-4 trlabel ps-2">Applicable Period:</td>
                        <td class="col-8 p-1">
                          {{ date('M d, Y', strtotime($ot->start_date)) }} -
                          {{ date('M d, Y', strtotime($ot->end_date)) }}
                        </td>
                      </tr>
                      @endif
                      <tr>
                        <td class="col-4 trlabel ps-2">Inflow Breakdown:</td>
                        <td class="col-8 p-1">
                          <div class="row">
                            <div class="col-6 fw-bold">Item</div>
                            <div class="col-3 fw-bold">SD ID</div>
                            <div class="col-3 fw-bold text-end">Amount</div>
                          </div>
                          <hr class="m-0 mt-0">
                          @foreach($ot->items as $pri)
                            <div class="row">
                              <div class="col-6">{{ $pri->inflow_item }}</div>
                              <div class="col-3">SD{{ $pri->code }}</div>
                              <div class="col-3 text-end">{{ monefy($pri->expected_amt) }}</div>
                            </div>
                          @endforeach
                          <hr class="m-0 mt-0">
                          <div class="row">
                            {{-- <div class="col-6"></div> --}}
                            <div class="col-9 fw-bold text-end">Total Amount Requested:</div>
                            <div class="col-3 text-end" style="border-bottom-style: double;">
                              {{ monefy($ot->total_expected_amt) }}
                            </div>
                          </div>
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Frequency:</td>
                        <td class="col-8 p-1">
                          {{ ucfirst($ot->frequency) }}
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Notes:</td>
                        <td class="col-8 p-1">
                          {{ $ot->notes }}
                        </td>
                      </tr>
                      @if($ot->actual_amt > 0)
                        <tr>
                          <td class="col-4 trlabel ps-2">Actual Amount:</td>
                          <td class="col-8 p-1">
                            {{ monefy($ot->actual_amt) }}
                          </td>
                        </tr>
                      @endif
                    </tbody>
                  </table>
                </div>
              </div>
              <div class="col-1"></div>
            </div>

            <div class="row mb-3 mt-4">
              <div class="col-1"></div>
              <div class="col-10">
                <table class="table table-borderless">
                  <tr>
                    <td class="block p-2">
                      <table>
                        <tr>
                          <td>
                            <label class="form-label mb-4">Prepared By:</label>
                            <strong>{{ $ot->creator->full_name }}</strong>
                          </td>
                        </tr>
                      </table>
                    </td>
                    <td class="block p-2">
                      <table>
                        <tr>
                          <td>
                            <label class="form-label mb-4">Status: </label>
                            {{-- @if($ca->approved_date) --}}
                            <strong>{{ $ot->status ?? '' }}</strong>
                            {{-- @endif --}}
                          </td>
                        </tr>
                      </table>
                    </td>
                    <td class="block p-2">
                      <table>
                        <tr>
                          <td>
                            <label class="form-label mb-4">Received date: </label>
                            <strong>{{ $ot->received_date ?? '' }}</strong>
                          </td>
                        </tr>
                      </table>
                    </td>
                  </tr>
                </table>
              </div>
              <div class="col-1"></div>
            </div>
          </div>
        </div>
      </div>
      
      <div class="col-lg-3">

        @if($ot->status == 'active')
          @include('_particles.upload-file', [
            'url' => route('portal.other-inflows.upload',vaultin($ot->code)),
            'entity' => 'Other Inflow'
          ])
        @endif
        @if($ot->status == 'received')
          <div class="card border-0 mb-3">
            <div class="card-body row m-1">
              <div class="col-12">
                <div class="d-grid gap-2">
                  <a data-id="{{ $ot->id }}" data-code="{{ vaultin($ot->code) }}" data-bs-toggle="offcanvas" href="#entity-add" role="button" aria-controls="offcanvasEnd"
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
          <div class="card border-0 mb-3">
            <div class="card-body row m-1">
              <form action="{{ route('portal.other-inflows.submit', vaultin($ot->code)) }}" method="POST">
                @csrf
                <div class="d-grid gap-2">
                  <button type="submit" class="btn btn-success mb-1"><i class="ti ti-printer icon"></i> 
                    <span>Attach File</span>
                  </button>
                </div>
              </form>
            </div>
          </div>
        @endif

        <h3>Document Activity</h3>
        <div class="card">
          <div class="card-body">
            @include('_partials.activity-log', ['activities' => $activities, 'entity' => 'Other Inflow'])
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('offcanvas')
<div class="offcanvas offcanvas-end" tabindex="-1" id="filtercanvas" aria-labelledby="offcanvasEndLabel">
  <div class="offcanvas-header">
      <h2 class="offcanvas-title" id="offcanvasEndLabel">Filter</h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
      <form action="{{ route('portal.other-inflows.index') }}" method="GET">
      @csrf
        <div class="form-floating mb-3">
          <input type="text" name="daterange" class="form-control daterange" id="floating-input" autocomplete="off">
          <label for="floating-input">Date</label>
        </div>
        <div class="mt-3">
          <button class="btn" type="reset" data-bs-dismiss="offcanvas">
              Dismiss
          </button>
          <button class="btn" type="reset">
              Reset
          </button>
          <button class="btn btn-primary" type="submit" data-bs-dismiss="offcanvas">
              Generate
          </button>
        </div>
      </form>
  </div>
</div>
<div class="offcanvas offcanvas-end" tabindex="-1" id="entity-add" aria-labelledby="offcanvasEndLabel">
  <div class="offcanvas-header">
      <h2 class="offcanvas-title" id="offcanvasEndLabel"><i class="ti ti-building-bank me-1"></i><span id="form-title">Add Bank Account</span></h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
    <div class="offcanvas-body">
      <form action="" class="needs-validation" novalidate id="offcanvas-form" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PATCH')
      <div class="row">
        <div class="mb-3">
          <label class="form-label required">Project</label>
          <select class="basic form-select" name="project_id" id="project_id" required>
            <option value="" selected disabled>Select Project</option>
            @foreach ($projects as $project)
              <option value="{{$project->id}}">
                {{$project->name}}
              </option>
            @endforeach
          </select>
          @include('_particles.validation', [
            'invalid' => 'select project'
          ])
        </div>
        <div class="mb-3">
          <label class="form-label required">Description</label>
          <textarea class="form-control" name="description" rows="2" placeholder="Description" required></textarea>
          @include('_particles.validation', [
            'invalid' => 'enter description'
          ])
        </div>
        <div class="mb-3">
          <label class="form-label required">Expected Date</label>
          <input type="date" class="form-control" name="expected_date" required>
          @include('_particles.validation', [
            'invalid' => 'enter expected date'
          ])
        </div>
				<div class="mb-3">
          <label class="form-label required">Expected Amount</label>
          <input type="number" class="form-control" name="expected_amt" required>
          @include('_particles.validation', [
            'invalid' => 'enter expected amount'
          ])
        </div>
				<div class="mb-3">
          <label class="form-label">Actual Amount(optional)</label>
          <input type="number" class="form-control" name="actual_amt">
          @include('_particles.validation', [
            'invalid' => 'enter actual amount'
          ])
        </div>
				<div class="mb-3">
          <label class="form-label required">Frequency</label>
          <input type="text" class="form-control" name="frequency" required>
          @include('_particles.validation', [
            'invalid' => 'enter frequency'
          ])
        </div>
				{{-- <div class="mb-3">
          <label class="form-label required">Status</label>
          <select class="basic form-select" name="status" id="status" required>
            <option value="" selected disabled>Select status</option>
						<option value="active">Active</option>
						<option value="received">Received</option>
          </select>
          @include('_particles.validation', [
            'invalid' => 'select project'
          ])
        </div>
				<div class="mb-3">
          <label class="form-label">Received Date</label>
          <input type="date" class="form-control" name="received_date">
          @include('_particles.validation', [
            'invalid' => 'enter received date'
          ])
        </div> --}}
				<div class="mb-3">
          <label class="form-label">Notes</label>
          <textarea class="form-control" name="notes" rows="2" placeholder="Notes"></textarea>
          @include('_particles.validation', [
            'invalid' => 'enter notes'
          ])
        </div>
      </div>
    </div>
    <div class="offcanvas-footer">
      <button id="form-submit-btn" class="btn btn-primary float-end" type="submit">
        SAVE
      </button>
    </div>
  </form>
</div>
@endsection

@section('vendor-scripts')
<script src="{{asset('doi/js/vendors/select2.full.min.js')}}"></script>
<script src="{{ asset('doi/js/vendors/jQuery.print.min.js') }}"></script>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{asset('doi/js/vendors/jquery.repeater.min.js')}}"></script>
@endsection

@section('page-scripts')
<script>
  $(document).on('click', '.update-record', function () {
    var mod_id = $(this).data('id');
    var code = $(this).data('code');
    var offcanvas = $('#offcanvas-form');
    var url = route('portal.other-inflows.update', code);

    $('#form-title').text('Edit Other Inflow');
    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('PATCH');

    $.get(route('portal.other-inflows.edit', mod_id), function (data) {
      offcanvas.find('#project_id').val(data.project_id).trigger('change');
      offcanvas.find('textarea[name="description"]').val(data.description);
      offcanvas.find('input[name="expected_amt"]').val(data.expected_amt);
      offcanvas.find('input[name="actual_amt"]').val(data.actual_amt);
      offcanvas.find('input[name="frequency"]').val(data.frequency);
      offcanvas.find('textarea[name="notes"]').val(data.notes);
      offcanvas.find('input[name="expected_date"]').val(data.formattedExpDate);
      offcanvas.find('#form-submit-btn').text('UPDATE');
    });
  });
</script>
<script type="text/javascript">
  $("#project_id").select2({
    dropdownAutoWidth: true,
    width: '100%'
  });
</script>
@endsection