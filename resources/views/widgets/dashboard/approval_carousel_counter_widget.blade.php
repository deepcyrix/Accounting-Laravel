@canany([
  // Outflows
  'list payment-requests', 
  'list cash-advances',
  'list project-cash-advances',
  'list cash-vouchers',
  'list check-vouchers',
  'list petty-cash-vouchers',
  'list telex-vouchers',

  // Inflows
  'list sales-invoices',
  'list service-invoices',
  'list progress-billing-invoices',
])

<div class="card h-100">
  <div class="card-header">
    <h3 class="card-title mb-0">Approval Overview</h3>
  </div>
  <div class="card-body py-1">
    <div id="approvalSummaryCarousel" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-inner text-center">
        @foreach($moduleCounts as $index => $module)
          <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
            <h4 class="mb-1">{{ $module['name'] }}</h4>
            <p>
              <a href="{{ $module['pending_url'] }}"><span class="badge bg-warning">Pending: {{ $module['pending'] }}</span></a>
              <a href="{{ $module['approved_url'] }}"><span class="badge bg-success ms-2">Approved: {{ $module['approved'] }}</span></a>
            </p>
          </div>
        @endforeach
      </div>

      <!-- Carousel Controls -->
      <button class="carousel-control-prev" type="button" data-bs-target="#approvalSummaryCarousel" data-bs-slide="prev">
        <i class="ti ti-arrow-left text-primary fs-2"></i>
        <span class="visually-hidden">Previous</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#approvalSummaryCarousel" data-bs-slide="next">
        <i class="ti ti-arrow-right text-primary fs-2"></i>
        <span class="visually-hidden">Next</span>
      </button>

    </div>
  </div>
</div>

@endcanany
