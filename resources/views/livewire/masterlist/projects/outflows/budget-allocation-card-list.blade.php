<div>
  <div class="col-lg-12 mb-3">
    <div class="card mb-3">
      <div class="card-header d-flex py-2">
        <h3 class="card-title">Budget Allocation</h3>
      </div>
      <!-- Loading Indicator -->
      <div class="d-flex justify-content-center align-items-center">
        <div class="text-center" wire:loading>
            <div class="spinner-grow text-blue" role="status"></div><br>
            <span>Loading..</span>
        </div>
      </div>
      <div id="tag_container" wire:loading.remove>
        <div class="table-responsive table-scroll">
          <table id="tbl-billing-payment" class="table card-table text-nowrap table-bordered">
            <thead>
              <tr class="sub-tblheader">
                <th>BAID</th>
                <th>Status</th>
                <th>Requested By</th>
                <th>Approximate Date</th>
                <th>Frequency</th>
                <th>Total Amount</th>
                <th>Processed Date</th>
              </tr>
            </thead>
            <tbody id="entitybody">
              
              @forelse ($budgetAllocations as $ba)
                <tr>
                  <!-- BAID -->
                  <td>
                    <a href="{{ route("portal.budget-allocations.show",encrypt($ba->code)) }}" target="_blank">
                      <i class="ti ti-external-link"></i>
                      {{ $ba->code }}
                    </a>
                  </td>
                  <!-- Status -->
                  <td>
                    @switch($ba->latestStatus?->name)
                      @case('Draft')
                        <span class="badge badge-outline text-secondary text-capitalize fw-normal fs-6">Draft</span>
                        @break
                      @case('Active')
                        <span class="badge badge-outline text-yellow text-capitalize fw-normal fs-6">Ongoing</span>
                        @break
                      @case('Processed')
                        <span class="badge badge-outline text-teal text-capitalize fw-normal fs-6">Completed</span>
                        @break
                      @case('Payment Request Initiated')
                        <span class="badge badge-outline text-primary text-capitalize fw-normal fs-6">Payment Request Initiated</span>
                        @break
                      @default
                        <span class="badge badge-outline text-info text-capitalize fw-normal fs-6">None</span>
                    @endswitch
                  </td>

                  <!-- Requested By -->
                  <td>
                    {{ ucwords($ba->requestor) }}
                  </td>

                  <!-- Approximate Date -->
                  <td>
                    {{ date('M d, Y', strtotime($ba->approx_date)) }}
                  </td>

                  <!-- Frequency -->
                  <td>
                    {{ ucfirst($ba->frequency) }}
                  </td>

                  <!-- Total Amount -->
                  <td>
                    {{ moneyFormat($ba->total_amt) }}
                  </td>

                  <!-- Processed Date -->
                  <td>
                    {{ $ba->processed_date ? date('M d, Y', strtotime($ba->processed_date)) : '-' }}
                    
                  </td>
                  
                </tr>
              @empty
                <tr>
                  <td colspan="10">
                    @include('_partials.empty-state')
                  </td>
                </tr>
              @endforelse

            </tbody>
          </table>
          <div class="pt-2 m-1">
            {!! $budgetAllocations->links(data: ['scrollTo' => false]) !!}
          </div>
        </div>

      </div>
    </div>
  </div>
</div>
