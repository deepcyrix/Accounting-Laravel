<div class="card">
  <div class="table-responsive table-scroll">
    <table class="table card-table table-vcenter datatable custom-table">
      <thead>
        <tr>
          <th class="dtheader"><input class="form-check-input align-middle checkAll me-3 my-0" type="checkbox" aria-label="Select all records">@sortablelink('code', 'PRID')</th>
          <th class="dtheader">Status</th>
          <th class="dtheader">@sortablelink('requestor', 'Requested By')</th>
          <th class="dtheader">@sortablelink('type', 'Type')</th>
          <th class="dtheader">@sortablelink('mop', 'MOP')</th>
          <th class="dtheader">@sortablelink('purpose', 'Purpose')</th>
          <th class="dtheader">Payee</th>
          <th class="dtheader">@sortablelink('req_payment_date', 'Needed Date')</th>
          <th class="dtheader text-end">@sortablelink('total_amt', 'Total Amount')</th>
          <th class="dtheader">Project</th>
          <th class="dtheader">@sortablelink('created_at', 'Created At')</th>
          <th class="dtheader">@sortablelink('creator_id', 'Created By')</th>
          <th class="dtheader text-end">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($paymentRequests as $item)
        <tr>
          <!-- Code -->
          <td class="text-primary">
            <div class="d-flex justify-content-between">
              <div>
                <input class="form-check-input align-middle me-3 my-0" type="checkbox" aria-label="Select row" value="{{ $item->id }}">
              </div>
              @if(!$item->deleted_at)
              <div>
                <a href="{{ route('portal.payment-requests.show', encrypt($item->code)) }}">{{ $item->code }}</a>
                @if ($item->code_optional)
                  <br>
                  <i class="fs-6 wrap-requestor">Reference Code: {{ $item->code_optional }}</i>
                @endif
              </div>

              <div class="px-2">
                <button class="btn btn-sm btn-outline-primary modal-trigger-breakdown"
                  type="button"
                  data-bs-toggle="modal"
                  data-bs-target="#breakdownModal{{ $loop->index }}"
                  data-item_id="{{ $item->id }}"
                  >
                  <i class="ti ti-zoom-in"></i>
                </button>
              </div>
              @else
                <div>
                  {{ $item->code }}
                  @if ($item->code_optional)
                    <br>
                    <i class="fs-6 wrap-requestor">Reference Code: {{ $item->code_optional }}</i>
                  @endif
                </div>
              @endif
            </div>
          </td>
          <!-- Status -->
          <td>
            @switch($item->latestStatus->name)
              @case('Draft')
                <span class="badge badge-outline text-secondary text-capitalize fw-normal fs-6">Draft</span>
                @break
              @case('For Review')
                <span class="badge badge-outline text-primary text-capitalize fw-normal fs-6">For Review</span>
                @break
              @case('For Approval')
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
            <td class="wrap-requestor">
              {{ ucwords($item->requestor) }}
            </td>
            <!-- Type -->
            <td>
            @switch($item->type)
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
              @case('tp')
                <span class="text-capitalize"> Telex Payment</span>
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
            @switch($item->mop)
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
          <!-- Purpose -->
          <td class="wrap-requestor">
            {{ $item->purpose }}
          </td>
          <!-- Payee -->
          <td class="wrap-requestor">
            {{ $item->payee?->entry ?? "-" }}
          </td>
          <!-- Needed Date -->
          <td>
            {{ date('M d, Y', strtotime($item->req_payment_date)) }}
          </td>
          <!-- Total Amount -->
          <td class="text-end">
            {{ accting_format($item->total_amt) }}
          </td>
          <!-- Project -->
          <td>
            {{ $item->project?->name ?? "-" }}
          </td>
          <!-- Created At -->
          <td>{{ date('M j, Y h:i A', strtotime($item->created_at)) }}</td>
          <!-- Created By -->
          <td>
            {{ $item->creator?->full_name }}
          </td>
          <!-- Actions -->
          <td class="text-end">
            @if(!$item->deleted_at)
              <span class="text-nowrap">
                @if($item->status == 'Draft')
                  @can('update payment-requests')
                  <a class="me-1 update-record text-decoration-none cursor-pointer" href="{{ route('portal.payment-requests.edit', encrypt($item->code)) }}" ><i class="ti ti-edit"></i>
                  </a>
                  @endcan
                  @cannot('update payment-requests')
                  <a class="me-1 update-record disabled-tbl-action cursor-not-allowed"><i class="ti ti-edit"></i>
                  </a>
                  @endcannot
                @else
                  <a class="me-1 update-record disabled-tbl-action cursor-not-allowed"><i class="ti ti-edit"></i>
                  </a>
                @endif
                @can('delete payment-requests')
                  {{-- @php
                    $unsafeList = ['Uploaded PDF', 'Approved', 'Closed', 'WT File Uploaded', 'Document Reviewed', 'EWT File Uploaded']
                  @endphp
                  @if(in_array($item->currentStatus()->name, $unsafeList))
                  <a class="disabled-tbl-action cursor-not-allowed"><i class="ti ti-trash"></i>
                  </a>
                  @else --}}
                  <a href="javascript:void(0);" class="text-hover text-decoration-none" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('portal.payment-requests.destroy', $item->id) }}"><i class="ti ti-trash"></i>
                  </a>
                  {{-- @endif --}}
                @endcan
                @cannot('delete payment-requests')
                <a class="disabled-tbl-action cursor-not-allowed"><i class="ti ti-trash"></i>
                </a>
                @endcannot
              </span>
              @can('list payment-requests')
              <a class="px-0 py-2 text-decoration-none cursor-pointer" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
                <i class="ti ti-dots-vertical"></i>
              </a>
              <ul class="dropdown-menu dropdown-menu-end">
                <li>
                  <a class="dropdown-item text-decoration-none" href=" {{ route('portal.payment-requests.show', encrypt($item->code)) }}">
                    <i class="ti ti-eye me-1"></i>View Details
                  </a>
                </li>
                <li>
                  @include('_partials.copy-row')
                </li>
              </ul>
              @endcan
              @cannot('list payment-requests')
              <a class="px-0 py-2 disabled-tbl-action  cursor-not-allowed">
                <i class="ti ti-dots-vertical"></i>
              </a>
              @endcannot
              @else
              <span class="text-nowrap">
                @can('restore payment-requests')
                <a class="me-1 restore-record text-decoration-none cursor-pointer"
                  data-url="{{ route('portal.payment-requests.restore', $item->id) }}"
                  data-bs-toggle="modal" data-bs-target="#entity-restore"
                  data-bs-toggle="tooltip" data-bs-placement="top" title="Restore Record">
                  <i class="ti ti-repeat"></i>
                </a>
                @endcan
                @cannot('restore payment-requests')
                <a class="me-1 restore-record disabled-tbl-action cursor-not-allowed">
                  <i class="ti ti-repeat"></i>
                </a>
                @endcannot
                @can('permanent-delete payment-requests')
                <a class="me-1 delete-record text-hover text-decoration-none cursor-pointer"
                  data-url="{{ route('portal.payment-requests.forceDelete', $item->id) }}"
                  data-bs-toggle="modal" data-bs-target="#entity-delete"
                  data-bs-toggle="tooltip" data-bs-placement="top" title="Permanent Delete">
                  <i class="ti ti-trash"></i>
                </a>
                @endcan
                @cannot('permanent-delete payment-requests')
                <a class="me-1 delete-record disabled-tbl-action cursor-not-allowed">
                  <i class="ti ti-trash"></i>
                </a>
                @endcannot
              </span>
            @endif
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="13" class="text-center">
            @include('_partials.empty-with-add')
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
    </div>
    <div class="px-3">
      {!! $paymentRequests->render() !!}
    </div>
</div>

@push('modals-push')
  @forelse ($paymentRequests as $paymentRequest)
  <!-- Modal for Payment Request Breakdown -->
  <div class="modal fade" id="breakdownModal{{ $loop->index }}" tabindex="-1" role="dialog" aria-labelledby="breakdownModalLabel{{ $loop->index }}" aria-hidden="true">
    <div class="modal-dialog modal-full-width modal-dialog-scrollable" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="breakdownModalLabel{{ $loop->index }}">
            Payment Request Breakdown - {{ $paymentRequest->code }}
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          @if (!$paymentRequest->deleted_at)
            @livewire('outflows.payment-request.payment-request-breakdown-modal', [
              'item_id' => $paymentRequest->id,
            ], key('modal-' . $paymentRequest->id))
          @endif
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>
  @empty
  @endforelse
@endpush

@push('scripts')
  <script>
    document.addEventListener('show.bs.modal', function (event) {
      var button = event.relatedTarget;

      if (!button || !button.classList.contains('modal-trigger-breakdown')) {
        return;
      }

      var itemId = button.getAttribute('data-item_id');

      if (!itemId) {
        return;
      }

      if (typeof Livewire !== 'undefined') {
        Livewire.dispatch(`loadBreakdownModal.${itemId}`, itemId);
      } else {
        console.error('Livewire is not loaded.');
      }
    });
  </script>
@endpush
