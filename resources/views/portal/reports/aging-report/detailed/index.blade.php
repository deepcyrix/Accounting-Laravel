@extends('_layouts.portal')

@section('title', $organization->name. ' Aging Report')

@section('page-styles')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endsection

@section('header-actions')
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/date-range-picker.css') }}" />
@endsection

@section('content')
{{-- <div class="container-fluid">
  My  {{ auser()->organization->name }} permissions:<br><br>
  @foreach(auser()->getAllPermissions() as $perm)
    <li>{{ $perm->name }}</li>
  @endforeach
</div> --}}
<div class="container-fluid">
  <div class="card">
    <div class="row g-0">
      <div class="col-3 d-md-block border-end">
        @include('portal.reports._partials.sidemenu')
      </div>
      <div class="col d-flex flex-column mb-4">
        <div class="card-body">
          <h2 class="mt-1 mb-4">Customers Detailed Aging Report</h2>
          <div class="row mb-3">
            <div class="col-4">
              @include('_partials.forms.search')
              <form>
                <div class="input-icon">
                  <span class="input-icon-addon">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><rect x="4" y="5" width="16" height="16" rx="2" /><line x1="16" y1="3" x2="16" y2="7" /><line x1="8" y1="3" x2="8" y2="7" /><line x1="4" y1="11" x2="20" y2="11" /><line x1="11" y1="15" x2="12" y2="15" /><line x1="12" y1="15" x2="12" y2="18" /></svg>
                  </span>
                  <input id="report-date" type="text" name="reportDate" class="form-control pull-right" value="{{ request()->reportDate?? date('M d, Y') }}" />
                </div>
                <button type="submit" id="generate-btn" class="btn btn-outline-info mb-2">
                  <i class="ti ti-report icon"></i> Generate
                </button>
              </form>
            </div>
            <div class="col-auto ms-auto">
            </div>
          </div>
          <div id="tag_container">
            @include('portal.reports.aging-report.detailed.table')
          </div>

          <div class="card">
            <div class="card-footer">
              <div class="row">
                <div class="col-auto">
                  Gross Amount: {{ monefy($gross_amount) }}
                </div>
                <div class="col-auto">
                  Unpaid Amount: {{ monefy($unpaid_amoount) }}
                  <p class="text-muted form-text">
                    {{ $unpaid_amoount > 0 ? number_format(($unpaid_amoount / $unpaid_amoount) * 100) : 0 }}%
                  </p>
                </div>
                <div class="col-auto">
                  Less Than 30 days: {{ monefy($less_thirty) }}
                  <p class="text-muted form-text">
                    {{ $unpaid_amoount > 0 ? number_format(($less_thirty / $unpaid_amoount) * 100) : 0 }}%
                  </p>
                </div>
                <div class="col-auto">
                  31 - 60: {{ monefy($thirty_sixty) }}
                  <p class="text-muted form-text">
                    {{ $unpaid_amoount > 0 ? number_format(($thirty_sixty / $unpaid_amoount) * 100) : 0 }}%
                  </p>
                </div>
                <div class="col-auto">
                  61 - 90: {{ monefy($sixty_ninety) }}
                  <p class="text-muted form-text">
                    {{ $unpaid_amoount > 0 ? number_format(($sixty_ninety / $unpaid_amoount) * 100) : 0 }}%
                  </p>
                </div>
                <div class="col-auto">
                  More than 91 days: {{ monefy($more_ninety) }}
                  <p class="text-muted form-text">
                    {{ $unpaid_amoount > 0 ? number_format(($more_ninety / $unpaid_amoount) * 100) : 0 }}%
                  </p>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('vendor-scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
@endsection

@section('page-scripts')
<script>
	$('input[name="reportDate"]').daterangepicker({
    singleDatePicker: true,
    showDropdowns: true,
    locale: { format: 'MMM D, YYYY' }
  });
</script>
@endsection
