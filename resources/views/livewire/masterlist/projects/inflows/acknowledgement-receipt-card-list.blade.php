<div>
  <div class="col-lg-12 mb-3">
    <div class="card mb-3">
      <div class="card-header d-flex py-2">
        <h3 class="card-title">Acknowledgement Receipts</h3>
      </div>
      <!-- Loading Indicator -->
      <div class="d-flex justify-content-center align-items-center">
        <div class="text-center" wire:loading>
            <div class="spinner-grow text-blue" role="status"></div><br>
            <span>Loading..</span>
        </div>
      </div>
      <div id="tag_container" wire:loading.remove>
        <div class="table-responsive">
          <table id="tbl-billing-payment" class="table card-table text-nowrap table-bordered">
            <thead>
              <tr class="sub-tblheader">
                <th>ARID</th>
                <th>Status</th>
                <th>Received Date</th>
                <th>Type</th>
                <th class="text-end">Amount</th>
              </tr>
            </thead>
            <tbody id="entitybody">
              
              @forelse ($receipts as $receipt)
                <tr>
                  <!-- ARID -->
                  <td>
                    <a href="{{ route("portal.acknowledgement-receipts.show",encrypt($receipt->code)) }}" target="_blank">
                      <i class="ti ti-external-link"></i>
                      {{ $receipt->code }}
                    </a>
                  </td>
                  <!-- Status -->
                  <td>
                    @switch($receipt->latestStatus->name)
                      @case('Draft')
                        <span class="badge badge-outline text-muted text-capitalize fw-normal fs-6">Draft</span>
                        @break
                      @case('Pending')
                        <span class="badge badge-outline text-yellow text-capitalize fw-normal fs-6">Pending</span>
                        @break
                      @case('Received')
                        <span class="badge badge-outline text-green text-capitalize fw-normal fs-6">Received</span>
                        @break
                      @default
                        <span class="badge badge-outline text-info text-capitalize fw-normal fs-6">None</span>
                    @endswitch
                  </td>
                  <!-- Received Date -->
                  <td>
                    {{ date('M d, Y', strtotime($receipt->received_date)) }}
                  </td>

                  <!-- Type -->
                  <td>
                    @switch($receipt->type)
                      @case('guarantee_deposit')
                        Guarantee Deposit
                        @break
                    
                      @case('downpayment')
                        Downpayment
                        @break
                      @default
                        None
                    @endswitch
                  </td>

                  <!-- Amount -->
                  <td class="text-end">
                    <b>
                    {{ moneyFormat($receipt->amount) }}
                    </b>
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
            {!! $receipts->links(data: ['scrollTo' => false]) !!}
          </div>
        </div>

      </div>
    </div>
  </div>
</div>
