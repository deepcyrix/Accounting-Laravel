@extends('_layouts.portal')

@section('title', 'Payment Requests')

@section('vendor-styles')
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
@endsection

@section('page-styles')
  @include('_partials.table-header-dark')
@endsection

@section('header-actions')
  <div class="col-auto ms-auto">
    <div class="btn-list">
      @include('_partials.search-form')
      <a href="{{ route('portal.payment-requests.create') }}" class="btn btn-primary store-record">
        <i class="ti ti-plus icon"></i>
        New Payment Request
      </a>
      <a href="{{ route('portal.payment-requests.archives') }}" class="btn btn-outline-primary">
        <i class="ti ti-archive icon"></i>
        Archive
      </a>
      @include('_partials.drop-actions', ['xlxs' => route('portal.reports.pr-xlsx')])
      <a class="btn btn-outline-primary" data-bs-toggle="offcanvas" href="#filtercanvas" role="button" aria-controls="offcanvasEnd"><i class="ti ti-filter icon ms-1"></i>
      </a>
    </div>
  </div>     
@endsection

@section('content')
<div class="container-fluid">
  <div id="tag_container">
    @include('portal.outflows.payment-requests.table')
  </div>
</div>
@endsection

@section('modals')
@include('_partials.search-form')
@include('_partials.batch-delete-modal', ['url' => route('portal.payment-requests.batchDelete')])
@include('_partials.delete-modal', ['entity' => 'Payment Request'])
@endsection

@section('offcanvas')
<div class="offcanvas offcanvas-end" tabindex="-1" id="filtercanvas" aria-labelledby="offcanvasEndLabel">
  <div class="offcanvas-header">
      <h2 class="offcanvas-title" id="offcanvasEndLabel">Filter</h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
      <form action="{{ route('portal.payment-requests.index') }}" method="GET">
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
@endsection

@section('vendor-scripts')
<script src="{{asset('doi/js/vendors/select2.full.min.js')}}"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
@endsection

@section('page-scripts')
@include('_partials.validation-js')
@include('_partials.checkbox-js')
@include('_partials.ajax-table-js')
@include('_partials.search-js')
@include('_partials.batch-delete-js')
@include('_partials.delete-js')

<script type="text/javascript">
  $(function() {
    @if(emptyFlag(request()->daterange))
      momentStart = moment().startOf('month');
      momentEnd = moment().endOf('month');
    @else
      momentStart = moment('{{ session()->get('startdate') }}').format('MM/DD/YYYY hh:mm:ss');
      momentEnd = moment('{{ session()->get('enddate') }}').format('MM/DD/YYYY hh:mm:ss');
    @endif
    $('.daterange').daterangepicker({
      ranges: {
        'Today': [moment(), moment()],
        'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
        'Last 7 Days': [moment().subtract(6, 'days'), moment()],
        'Last 30 Days': [moment().subtract(29, 'days'), moment()],
        'This Month': [moment().startOf('month'), moment().endOf('month')],
        'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
      },
      alwaysShowCalendars: true,
      startDate: moment(momentStart, "MM/DD/YYYY hh:mm:ss"),
      endDate: moment(momentEnd, "MM/DD/YYYY hh:mm:ss")
    },
    function(start, end, label) {
      console.log('New date range selected: ' + start.format('YYYY-MM-DD') + ' to ' + end.format('YYYY-MM-DD') + ' (predefined range: ' + label + ')');
    });
  });
</script>
@endsection
