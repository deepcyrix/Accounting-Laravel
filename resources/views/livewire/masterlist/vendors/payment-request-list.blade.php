<div id="tag_container" class="mt-3 mb-3">
  <h3>Payment Requests</h3>
  <div class="card">
    <div class="table-responsive">
      <table class="table card-table table-vcenter text-nowrap datatable">
        <thead>
          <tr>
            {{-- <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th> --}}
            <th class="dtheader">PRFID</th>
            <th class="dtheader">Status</th>
            <th class="dtheader">Request Date</th>
            <th class="dtheader">Requestor</th>
            <th class="dtheader">Type</th>
            <th class="dtheader">Total Amount</th>
            <th class="dtheader text-center">Created At</th>
          </tr>
        </thead>
        <tbody id="entitybody">
          @forelse ($paymentRequests as $record)
            <tr>
              {{-- <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="{{ $record->id }}">
              </td> --}}
              <td>
                <a href="{{ route('portal.payment-requests.show', encrypt($record->code)) }}" target="_blank">
                  {{ $record->code }}
                </a>
              </td>
              <td>
                @switch($record->currentStatus()->name)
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
              <td>{{ date('M d Y', strtotime($record->request_date)) }}</td>
              <td>{{ ucwords($record->requestor) }}</td>
              <td>
                @switch($record->type)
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
              <td>{{ format2Dec($record->total_amt) }}</td>
              <td class="text-center">{{ $record->created_at?->diffForHumans() }}</td>
            </tr>
          @empty
          <tr>
            <td colspan="10" class="text-center">
              @include('_partials.empty-with-add')
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="px-3">
      {!! $paymentRequests->links(data: ['scrollTo' => false]) !!}
    </div>
  </div>
</div>