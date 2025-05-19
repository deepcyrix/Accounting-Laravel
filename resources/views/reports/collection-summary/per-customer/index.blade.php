<form>
  @csrf
  <div class="row my-3">
    <div class="col-lg-auto">
      <div id="select-inv" class="input-group mb-2">
        <span class="input-group-text">
          <span class="subheader">Select Customer to View:</span>
        </span>
        <select class="form-select customer-select" name="customer_code">
          @foreach ($customers as $customer)
            <option value="{{ encrypt($customer->code) }}"
              {{ $requestCustomer->code === $customer->code ? 'selected' : '' }}
            >
              {{ $customer->entry }}
            </option>
          @endforeach
        </select>
      </div>
    </div>
    <div class="col-lg-auto ps-2">
      <div class="input-group mb-2">
        <span class="input-group-text">
          <span class="subheader">Period:</span>
        </span>
        <select id="select-period" name="period" class="form-select">
          @php
            $periods = ['Daily', 'Weekly', 'Monthly', 'Quarterly', 'Annually'];
            $selectedPeriod = request()->input('period');
          @endphp
          @foreach($periods as $periodx)
            <option {{ $selectedPeriod == $periodx ? 'selected' : '' }}>{{ $periodx }}</option>
          @endforeach
        </select>
      </div>
    </div>
    <div class="col-lg-auto ps-2 mb-2">
      <div class="input-icon range-date">
        <span class="input-icon-addon">
         <i class="ti ti-calendar"></i>
        </span>
        <input type="text" name="period_range" class="form-control" value="{{ request()->period_range }}" />
      </div>
    </div>
    <div class="col-lg-auto ps-2">
      <button type="submit" id="generate-btn" class="btn btn-outline-info mb-2">
        <i class="ti ti-report icon"></i> Generate
      </button>
    </div>
  </div>
</form>

<div id="rcff-report-table" class="row">
  <div class="col-lg-12">
    <div class="d-flex mb-3">
    @if($requestCustomer)
      <h3 class="fw-normal">{{ $requestCustomer->entry }}'s Payment Listing Report</h3>
    @else
      <h3 class="text-warning">No Customer found</h3>
    @endif
    </div>
    <div class="card mb-4">
      <div class="table-responsive">
        @include('reports.collection-summary.per-customer.table')
      </div>
    </div>
  </div>
</div>

@push('scripts')
  <script>
    $(".customer-select").select2({
      width: $( this ).data( 'width' ) ? $( this ).data( 'width' ) : $( this ).hasClass( 'w-100' ) ? '100%' : 'style',
      placeholder: "Select Customer..",
    });
  </script>
@endpush