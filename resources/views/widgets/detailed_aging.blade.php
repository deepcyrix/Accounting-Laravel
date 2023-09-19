<div id="ca-widgets" class="d-flex justify-content-center row px-5 mb-2">
  <div class="col-sm-6 col-lg-2">
    <a href="#" class="card card-sm border-0 p-0">
      <div class="card-body p-2">
        <div class="row align-items-center">
          <div class="col text-center">
            <div class="subheader">Gross Amount</div>
            <div class="fw-bold fs-2"><i class="ti ti-cash me-1"></i>{{ $gross_amount }}</div>
          </div>
        </div>
      </div>
    </a>
  </div>
  <div class="col-sm-6 col-lg-2">
    <a href="#" class="card card-sm border-0 p-0">
      <div class="card-body p-2">
        <div class="row align-items-center">
          <div class="col text-center">
            <div class="subheader">Unpaid amount</div>
            <div class="fw-bold fs-2"><i class="ti ti-receipt-2 me-1"></i>{{ $unpaid_amoount }}</div>
          </div>
        </div>
      </div>
    </a>
  </div>
  <div class="col-sm-6 col-lg-2">
    <a href="#" class="card card-sm border-0 p-0">
      <div class="card-body p-2">
        <div class="row align-items-center">
          <div class="col text-center">
            <div class="subheader">Less Than 30 days</div>
            <div class="fw-bold fs-2"><i class="ti ti-calendar-stats me-1"></i>{{ $less_thirty }}</div>
          </div>
        </div>
      </div>
    </a>
  </div>
  <div class="col-sm-6 col-lg-2">
    <a href="#" class="card card-sm border-0 p-0">
      <div class="card-body p-2">
        <div class="row align-items-center">
          <div class="col text-center">
            <div class="subheader">31 - 60</div>
            <div class="fw-bold fs-2"><i class="ti ti-calendar-stats me-1"></i>{{ $thirty_sixty }}</div>
          </div>
        </div>
      </div>
    </a>
  </div>
  <div class="col-sm-6 col-lg-2">
    <a href="#" class="card card-sm border-0 p-0">
      <div class="card-body p-2">
        <div class="row align-items-center">
          <div class="col text-center">
            <div class="subheader">61 - 90</div>
            <div class="fw-bold fs-2"><i class="ti ti-calendar-stats me-1"></i>{{ $sixty_ninety }}</div>
          </div>
        </div>
      </div>
    </a>
  </div>
  <div class="col-sm-6 col-lg-2">
    <a href="#" class="card card-sm border-0 p-0">
      <div class="card-body p-2">
        <div class="row align-items-center">
          <div class="col text-center">
            <div class="subheader">More than 91 days</div>
            <div class="fw-bold fs-2"><i class="ti ti-calendar-stats me-1"></i>{{ $more_ninety }}</div>
          </div>
        </div>
      </div>
    </a>
  </div>
</div>


{{-- <div class="card">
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
</div> --}}
