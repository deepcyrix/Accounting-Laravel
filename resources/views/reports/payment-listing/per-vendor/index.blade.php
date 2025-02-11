<form>
  @csrf
  <div class="row my-3">
    <div class="col-lg-auto">
      <div id="select-inv" class="input-group mb-2">
        <span class="input-group-text">
          <span class="subheader">Select Vendors to View:</span>
        </span>
        <select class="form-select vendor-select" name="vendor_code">
          @foreach ($vendors as $vendor)
            <option value="{{ encrypt($vendor->code) }}"
              {{ $requestVendor->code === $vendor->code ? 'selected' : '' }}
            >
              {{ $vendor->entry }}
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
      <h3 class="fw-normal">{{ $requestVendor->entry }}'s Payment Listing Report</h3>
    </div>
    <div class="card mb-4">
      <div class="table-responsive">
        @include('reports.payment-listing.per-vendor.table')
      </div>
    </div>
  </div>
</div>

@push('scripts')
  <script>
    $(".vendor-select").select2({
      width: $( this ).data( 'width' ) ? $( this ).data( 'width' ) : $( this ).hasClass( 'w-100' ) ? '100%' : 'style',
      placeholder: "Select Vendor..",
    });
  </script>
@endpush