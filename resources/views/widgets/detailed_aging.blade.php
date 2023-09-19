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
