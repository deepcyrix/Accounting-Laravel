<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          <th class="dtheader">@sortablelink('code', 'DVCHCK ID')</th>
          <th class="dtheader">@sortablelink('status', 'Status')</th>
          <th class="dtheader">Payee</th>
          <th class="dtheader">Required Date</th>
          <th class="dtheader text-end">@sortablelink('total_amt', 'Total Amt')</th>
          <th class="dtheader">@sortablelink('received_from', 'Received From')</th>
          <th class="dtheader">@sortablelink('receiver', 'Receiver')</th>
          <th class="dtheader">Check No.</th>
          <th class="dtheader">Check Date</th>
          <th class="dtheader">@sortablelink('created_at', 'Created At')</th>
          <th class="dtheader">Created By</th>
          <th class="dtheader text-end">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($vouchers as $item)
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="{{ $item->id }}">
          </td>
          <!-- Code -->
          <td class="text-primary">
            <div class="d-flex justify-content-between">
              @if(!$item->deleted_at)
              <div>
                <a href="{{ route('portal.check-vouchers.show', encrypt($item->code)) }}">{{ $item->code }}</a>
                @if ($item->code_optional)
                  <br>
                  <i class="fs-6 wrap-requestor">Reference Code: {{ $item->code_optional }}</i>
                @endif
              </div>

              <div class="px-2">
                <button class="btn btn-sm btn-outline-primary modal-trigger-breakdown"
                  type="button"
                  data-bs-toggle="modal"
                  data-bs-target="#breakdownModal"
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
              @case('draft')
                <span class="badge badge-outline text-muted text-capitalize fw-normal fs-6">Draft</span>
                @break
              @case('review')
                <span class="badge badge-outline text-primary text-capitalize fw-normal fs-6">For Review</span>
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
          <!-- Payee -->
          <td class="wrap-requestor">
            {{ ucwords($item->payee?->entry) }}
          </td>
          <!-- Date -->
          <td>
            @if ($item->paymentRequests->count() > 0)
              <span class="text-muted" data-bs-toggle="tooltip" data-bs-placement="top" title="This voucher is linked to a payment request. The date shown is the required date of the payment request.">
                {{ date('M j, Y', strtotime($item->paymentRequests->first()->req_payment_date)) }}
              </span>
            @endif
          </td>
          <!-- Total Amt -->
          <td class="text-end">
            <a class="modal-trigger-particular"
                type="button"
                data-bs-toggle="modal"
                data-bs-target="#particularModal"
                data-item_id="{{ $item->id }}"
                >
              @if ($item->ewt_amount > 0 || $item->total_lewt > 0)
                {{ accting_format($item->total_lewt) }}
              @else
                {{ accting_format($item->total_amt) }}
              @endif
            </a>
          </td>
          <!-- Received From --> 
          <td class="wrap-requestor">
            {{ $item->received_from ?? $item->organization->name }}
            {{-- {{ ucwords($item->received_from) }} --}}
          </td>
          <!-- Receiver -->
          <td class="wrap-requestor">
            {{ ucwords($item->receiver) }}
          </td>
          <!-- Check No. -->
          <td>
            {{ $item->check_num }}
          </td>
          <!-- Check Date -->
          <td>
            {{ $item->check_date ? date('M d Y', strtotime($item->check_date)) : "-" }}
          </td>
          <!-- Created At -->
          <td>{{ date('M j, Y h:i A', strtotime($item->created_at)) }}</td>
          <!-- Created By -->
          <td>
            {{ $item->creator?->full_name }}
          </td>
          <!-- Action -->
          <td class="text-end">
            @if(!$item->deleted_at)
            <span class="text-nowrap">
                @if($item->latestStatus->name == 'draft')
                  @can('update check-vouchers')
                    <a href="{{ route('portal.check-vouchers.edit', ['check_voucher'=>encrypt($item->code),'prid'=> $item->paymentRequest ? encrypt($item->paymentRequest->code) : null]) }}" class="me-1 text-decoration-none cursor-pointer">
                      <i class="ti ti-edit"></i>
                    </a>
                  @endcan
                  @cannot('update check-vouchers')
                    <a class="me-1 disabled-tbl-action cursor-not-allowed">
                      <i class="ti ti-edit"></i>
                    </a>
                  @endcannot
                @else
                  <a class="me-1 disabled-tbl-action cursor-not-allowed">
                    <i class="ti ti-edit"></i>
                  </a>
                @endif
                @can('delete check-vouchers')
                  {{-- @php
                    $unsafeList = ['uploaded', 'approved']
                  @endphp
                  @if(in_array($item->status, $unsafeList))
                  <a class="disabled-tbl-action cursor-not-allowed"><i class="ti ti-trash"></i>
                  </a>
                  @else --}}
                  <a class="text-decoration-none text-hover cursor-pointer" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('portal.check-vouchers.destroy', $item->id) }}"><i class="ti ti-trash"></i>
                  </a>
                  {{-- @endif --}}
                @endcan
                @cannot('delete check-vouchers')
                  <a class="disabled-tbl-action cursor-not-allowed"><i class="ti ti-trash"></i>
                  </a>
                @endcannot
            </span>
            @can('view check-vouchers')
            <a class="px-0 py-2 text-decoration-none cursor-pointer" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
              <i class="ti ti-dots-vertical"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li>
                <a class="dropdown-item text-decoration-none" href=" {{ route('portal.check-vouchers.show', encrypt($item->code)) }}">
                  <i class="ti ti-eye me-1"></i>View Details
                </a>
              </li>
              <li>
                @include('_partials.copy-row')
              </li>
            </ul>
            @endcan
            @cannot('view check-vouchers')
              <a class="px-0 py-2 disabled-tbl-action cursor-not-allowed">
                <i class="ti ti-dots-vertical"></i>
              </a>
            @endcannot
            @else
              <span class="text-nowrap">
                @can('restore check-vouchers')
                <a class="me-1 restore-record text-decoration-none" href="javascript:void(0);"
                  data-url="{{ route('portal.check-vouchers.restore', $item->id) }}"
                  data-bs-toggle="modal" data-bs-target="#entity-restore"
                  data-bs-toggle="tooltip" data-bs-placement="top" title="Restore Record">
                  <i class="ti ti-repeat"></i>
                </a>
                @endcan
                @cannot('restore check-vouchers')
                <a class="me-1 restore-record disabled-tbl-action cursor-not-allowed">
                  <i class="ti ti-repeat"></i>
                </a>
                @endcannot
                @can('permanent-delete check-vouchers')
                <a class="me-1 text-hover delete-record text-decoration-none cursor-pointer"
                  data-url="{{ route('portal.check-vouchers.forceDelete', $item->id) }}"
                  data-bs-toggle="modal" data-bs-target="#entity-delete"
                  data-bs-toggle="tooltip" data-bs-placement="top" title="Permanent Delete">
                  <i class="ti ti-trash"></i>
                </a>
                @endcan
                @cannot('permanent-delete check-vouchers')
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
          <td colspan="11" class="text-center">
            @include('_partials.empty-with-add')
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
    </div>
    <div class="px-3">
      {!! $vouchers->render() !!}
    </div>
</div>

@push('modals-push')
  <div class="modal fade" id="breakdownModal" tabindex="-1" role="dialog" aria-labelledby="breakdownModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-full-width modal-dialog-scrollable" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="breakdownModalLabel">
            Check Voucher Breakdown
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          @livewire('outflows.components.voucher-breakdown-modal', [
            'item_id' => null,
            'modelClass' => \App\Models\Outflows\CheckVoucher::class
          ], key('voucher-breakdown-modal'))
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="particularModal" tabindex="-1" role="dialog" aria-labelledby="particularModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-full-width modal-dialog-scrollable" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="particularModalLabel">
            Check Voucher Particular Items
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          @livewire('outflows.components.voucher-particular-modal', [
            'item_id' => null,
            'modelClass' => \App\Models\Outflows\CheckVoucher::class,
            'itemRelation' => 'checkItems'
          ], key('voucher-particular-modal'))
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>
@endpush

@push('scripts')
  <script>
    document.addEventListener('show.bs.modal', function (event) {
      var button = event.relatedTarget;

      if (!button) {
        return;
      }

      var itemId = button.getAttribute('data-item_id');

      if (!itemId) {
        return;
      }

      var eventName = null;

      if (button.classList.contains('modal-trigger-particular')) {
        eventName = `loadParticularModal`;
      } else if (button.classList.contains('modal-trigger-breakdown')) {
        eventName = `loadBreakdownModal`;
      }

      if (!eventName) {
        return;
      }

      if (typeof Livewire !== 'undefined') {
        Livewire.dispatch(eventName, itemId);
      } else {
        console.error('Livewire is not loaded.');
      }
    });
  </script>
@endpush
