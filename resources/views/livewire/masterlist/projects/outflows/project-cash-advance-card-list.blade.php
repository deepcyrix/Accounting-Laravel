<div>
  <div class="col-lg-12 mb-3">
    <div class="card mb-3">
      <div class="card-header d-flex py-2">
        <h3 class="card-title">Project Cash Advances</h3>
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
                <th>PCAID</th>
                <th>Status</th>
                <th>Requested By</th>
                <th>Budget Amount</th>
                <th>Actual Amount</th>
                <th>(Over)/Under Budget</th>
                <th>PRFID</th>
                <th>Request Date</th>
              </tr>
            </thead>
            <tbody id="entitybody">
              
              @forelse ($project_cash_advances as $pca)
                <tr>
                  <!-- PRID -->
                  <td>
                    <a href="{{ route("portal.project-cash-advances.show",encrypt($pca->code)) }}" target="_blank">
                      <i class="ti ti-external-link"></i>
                      {{ $pca->code }}
                    </a>
                  </td>
                  <!-- Status -->
                  <td>
                    @switch($pca->latestStatus->name)
                      @case('draft')
                        <span class="badge badge-outline text-secondary text-capitalize fw-normal fs-6">Draft</span>
                        @break
                      @case('review')
                        <span class="badge badge-outline text-primary text-capitalize fw-normal fs-6">For Review</span>
                        @break
                      @case('submitted')
                        <span class="badge badge-outline text-yellow text-capitalize fw-normal fs-6">For Approval</span>
                        @break
                      @case('uploaded')
                        <span class="badge badge-outline text-orange text-capitalize fw-normal fs-6">Pending Liquidations</span>
                        @break
                      @case('post-liquidated')
                        <span class="badge badge-outline text-primary text-capitalize fw-normal fs-6">Post Liquidation</span>
                        @break
                      @case('liquidated')
                        <span class="badge badge-outline text-lime text-capitalize fw-normal fs-6">With Liquidations</span>
                        @break
                      @case('approved')
                        <span class="badge badge-outline text-teal text-capitalize fw-normal fs-6">Closed</span>
                        @break
                      @default
                        <span class="badge badge-outline text-info text-capitalize fw-normal fs-6">None</span>
                    @endswitch
                  </td>

                  <!-- Requested By -->
                  <td>
                    {{ ucwords($pca->requestor) }}
                  </td>

                  <!-- Budget Amount -->
                  <td>
                    {{ moneyFormat($pca->budget_amt) }}
                  </td>

                  <!-- Actual amount -->
                  <td>
                    {{ moneyFormat($pca->actual_amt) }}
                  </td>

                  <!-- (Over)/Under Budget -->
                  <td>
                    @if($pca->variance_value < 0)
                      <span class="text-danger"><i class="ti ti-arrow-narrow-down me-1"></i>{{ accting_format($pca->variance_value) }}</span>
                    @elseif($pca->variance_value > 0)
                      <span class="text-success"><i class="ti ti-arrow-narrow-down me-1"></i>{{ accting_format($pca->variance_value) }}</span>
                    @else
                      -
                    @endif
                  </td>

                  <!-- PRFID -->
                  <td>
                    @if ($pca->paymentRequest?->code)
                      <a href="{{ route('portal.payment-requests.show', encrypt($pca->paymentRequest?->code)) }}" target="_blank">
                        <i class="ti ti-external-link"></i>
                        {{ $pca->paymentRequest?->code }}
                      </a>
                    @else
                      -
                    @endif
                    
                  </td>

                  <!-- Request Date -->
                  <td class="text-end">
                    {{ date('M d, Y', strtotime($pca->request_date)) }}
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
            {!! $project_cash_advances->links(data: ['scrollTo' => false]) !!}
          </div>
        </div>

      </div>
    </div>
  </div>
</div>
