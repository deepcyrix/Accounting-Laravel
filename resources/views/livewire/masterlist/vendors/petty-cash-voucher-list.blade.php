<div class="col-lg-6 mb-3">
  <div class="card mb-3" style="height: 455px">
    <div class="card-header d-flex py-2">
      <h3 class="card-title">Petty Cash Vouchers</h3>
      {{-- <button class="btn btn-sm-new-variation btn-outline-primary ms-auto store-term" type="button" data-bs-toggle="modal" data-bs-target="#modal-edit-terms">
        <i class="ti ti-plus fs-3 me-1"></i> Add Term
      </button> --}}
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table card-table table-vcenter text-nowrap datatable">
          <thead>
            <tr>
              <th class="dtheader-sub">Code</th>
              <th class="dtheader-sub">Request Date</th>
              <th class="dtheader-sub">Status</th>
              <th class="dtheader-sub">Amount</th>
              <th class="dtheader-sub">PRFID</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($pettyCashVouchers as $voucher)
              <tr>
                <!-- Code -->
                <td>
                  <a href="{{ route('portal.petty-cash-vouchers.show', encrypt($voucher->code)) }}" class="show-record" target="_blank">
                    {{ $voucher->code }}
                  </a>
                </td>
                <!-- Date Issued -->
                <td>{{ date("M d Y", strtotime($voucher->date)) }}</td>
                <!-- Status -->
                <td>
                  @switch($voucher->latestStatus->name)
                    @case('draft')
                      <span class="badge badge-outline text-muted text-capitalize fw-normal fs-6">Draft</span>
                      @break
                    @case('submitted')
                      <span class="badge badge-outline text-yellow text-capitalize fw-normal fs-6">For Approval</span>
                      @break
                    @case('uploaded')
                      <span class="badge badge-outline text-lime text-capitalize fw-normal fs-6">Approved</span>
                      @break
                    @case('approved')
                      <span class="badge badge-outline text-teal text-capitalize fw-normal fs-6">Closed</span>
                      @break
                    @default
                      <span class="badge badge-outline text-info text-capitalize fw-normal fs-6">None</span>
                  @endswitch
                </td>
                <!-- Amount -->
                <td>
                  {{ format2Dec($voucher->total_amt) }}
                </td>
                <!-- PRFID -->
                <td>
                  @if ($voucher->paymentRequests->count() > 0)
                    <ul>
                      @foreach ($voucher->paymentRequests as $paymentRequest)
                        <li>
                          <a href="{{ route('portal.payment-requests.show', encrypt($paymentRequest->code)) }}" target="_blank" class="show-record">
                            {{ $paymentRequest->code }}
                          </a>
                        </li>
                      @endforeach
                    </ul>
                  @else
                    No Payment Request
                  @endif
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="8">
                  @include('_partials.empty-state')
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
        <div class="px-3">
          {!! $pettyCashVouchers->links(data: ['scrollTo' => false]) !!}
        </div>
      </div>
    </div>
  </div>
</div>