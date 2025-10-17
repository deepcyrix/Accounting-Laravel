<div>
  <div class="col-lg-12 mb-3">
    <div class="card mb-3">
      <div class="card-header d-flex py-2">
        <h3 class="card-title">Payment Requests</h3>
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
                <th>PRID</th>
                <th>Status</th>
                <th>Requested By</th>
                <th>Type</th>
                <th>MOP</th>
                <th>Vendor</th>
                <th>Needed Date</th>
                <th class="text-end">Total Amount</th>
              </tr>
            </thead>
            <tbody id="entitybody">
              
              @forelse ($payment_requests as $pr)
                <tr>
                  <!-- PRID -->
                  <td>
                    <a href="{{ route("portal.payment-requests.show",encrypt($pr->code)) }}" target="_blank">
                      <i class="ti ti-external-link"></i>
                      {{ $pr->code }}
                    </a>
                  </td>
                  <!-- Status -->
                  <td>
                    @switch($pr->latestStatus->name)
                      @case('Draft')
                        <span class="badge badge-outline text-secondary text-capitalize fw-normal fs-6">Draft</span>
                        @break
                      @case('For Printing')
                        <span class="badge badge-outline text-yellow text-capitalize fw-normal fs-6">For Approval</span>
                        @break
                      @case('Approved')
                        <span class="badge badge-outline text-lime text-capitalize fw-normal fs-6">Approved</span>
                        @break
                      @case('Closed')
                        <span class="badge badge-outline text-teal text-capitalize fw-normal fs-6">Closed</span>
                        @break
                      @case('WT File Uploaded')
                        <span class="badge badge-outline text-success text-capitalize fw-normal fs-6">WT File Uploaded</span>
                        @break
                      @case('Document Reviewed')
                        <span class="badge badge-outline text-success text-capitalize fw-normal fs-6">Doc Reviewed</span>
                        @break
                      @case('EWT File Uploaded')
                        <span class="badge badge-outline text-teal text-capitalize fw-normal fs-6">With CWT File</span>
                        @break
                      @default
                        <span class="badge badge-outline text-info text-capitalize fw-normal fs-6">None</span>
                    @endswitch
                  </td>

                  <!-- Requested By -->
                  <td>
                    {{ ucwords($pr->requestor) }}
                  </td>

                  <!-- Type -->
                  <td>
                    @switch($pr->type)
                      @case('ca')
                        <span class="text-capitalize">Cash Advance</span>
                        @break
                      @case('pca')
                        <span class="text-capitalize">Project Cash Advance</span>
                        @break
                      @case('re')
                        <span class="text-capitalize">Reimbursement</span>
                        @break
                      @case('ip')
                        <span class="text-capitalize">Invoice Payment</span>
                        @break
                      @case('dr')
                        <span class="text-capitalize">Disbursement Request</span>
                        @break
                      @default
                        <span class="text-capitalize">None</span>
                    @endswitch
                  </td>

                  <!-- MOP -->
                  <td>
                    @switch($pr->mop)
                      @case('chv')
                        <span class="text text-capitalize">Check Voucher</span>
                        @break
                      @case('cav')
                        <span class="text-capitalize">Cash Voucher</span>
                        @break
                      @case('pcv')
                        <span class="text-capitalize">Petty Cash Voucher</span>
                        @break
                      @case('txv')
                        <span class="text-capitalize">Telex Voucher</span>
                        @break
                      @case('wt')
                        <span class="text-capitalize">Disbursement Voucher</span>
                        @break
                      @default
                        <span class="text-capitalize">None</span>
                    @endswitch
                  </td>

                  <!-- Vendor -->
                  <td>
                    <a href="{{ route("portal.vendors.show",encrypt($pr->payee?->code)) }}" target="_blank">
                      <i class="ti ti-external-link"></i>
                      {{ $pr->payee?->entry }}
                    </a>
                  </td>

                  <!-- Needed Date -->
                  <td>
                    {{ date('M d, Y', strtotime($pr->req_payment_date)) }}
                  </td>

                  <!-- Amount -->
                  <td class="text-end">
                    <b>
                    {{ moneyFormat($pr->total_amt) }}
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
            {!! $payment_requests->links(data: ['scrollTo' => false]) !!}
          </div>
        </div>

      </div>
    </div>
  </div>
</div>
