<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          <th class="dtheader">TLXID</th>
          <th class="dtheader">Status</th>
          <th class="dtheader">Payee</th>
          <th class="dtheader text-end">Total Amt (PHP)</th>
          <th class="dtheader">Receiver</th>
          <th class="dtheader">PRFID</th>
          <th class="dtheader text-center">Created At</th>
          <th class="dtheader text-center">Created By</th>
          <th class="dtheader text-center">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($telexVouchers as $cv)
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="{{ $cv->id }}">
          </td>
          <td class="text-primary">
            <a href="{{ route('portal.telex-vouchers.show', vaultin($cv->code)) }}">{{ $cv->code }}</a>
          </td>
          <td>
            @switch($cv->status)
              @case('draft')
                <span class="mt-2 badge badge-outline text-secondary text-capitalize fw-normal fs-6 mb-2">Draft</span>
                @break
              @case('submitted')
                <span class="mt-2 badge badge-outline text-warning text-capitalize fw-normal fs-6 mb-2">For Printing</span>
                @break
              @case('uploaded')
                <span class="mt-2 badge badge-outline text-primary text-capitalize fw-normal fs-6 mb-2">Uploaded</span>
                @break
              @case('approved')
                <span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Approved</span>
                @break
              @default
                <span class="mt-2 badge badge-outline text-info text-capitalize fw-normal fs-6 mb-2">None</span>
            @endswitch
          </td>
          <td>
            {{ ucwords($cv->payee->entry) }}
          </td>
          <td class="text-end">
            {{ accting_format($cv->total_amt) }}
          </td>
          <td>
            {{ ucwords($cv->receiver) }}
          </td>
          <td>
            @if($cv->payment_request_id && $cv->paymentRequest)
            <strong>
              <a target="_blank" href="{{ route('portal.payment-requests.show', vaultin($cv->paymentRequest->code)) }}">{{ $cv->paymentRequest->code }}</a>
            </strong>
            @else
            -
            @endif
          </td>
          <td class="text-center">{{ $cv->created_at->diffForHumans() }}</td>
          <td class="text-center">{{ $cv->creator->full_name }}</td>
          <td class="text-end">
            @if(!$cv->deleted_at)
              <span class="text-nowrap">
                @if($cv->status == 'draft')
                  @can('update telexvouchers')
                  <a href="{{ route('portal.telex-vouchers.edit', ['telex_voucher'=>vaultin($cv->code), 'prid'=> $cv->paymentRequest ? vaultin($cv->paymentRequest->code) : null]) }}" class="me-1">
                    <i class="ti ti-edit"></i>
                  </a>
                  @endcan
                @endif
                @can('delete telexvouchers')
                <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('portal.telex-vouchers.destroy', $cv->id) }}"><i class="ti ti-trash"></i>
                </a>
                @endcan
              </span>
              @can('view telexvouchers')
              <a style="cursor:pointer;" class="px-0 py-2" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
                <i class="ti ti-dots-vertical"></i>
              </a>
              <ul class="dropdown-menu dropdown-menu-end">
                <li>
                  <a class="dropdown-item" href=" {{ route('portal.telex-vouchers.show', vaultin($cv->code)) }}">
                    <i class="ti ti-eye me-1"></i>View Details
                  </a>
                </li>
              </ul>
              @endcan
            @else
              <span class="text-nowrap">
                @can('restore telexvouchers')
                <a class="me-1 restore-record" href="javascript:void(0);"
                  data-url="{{ route('portal.telex-vouchers.restore', $cv->id) }}"
                  data-bs-toggle="modal" data-bs-target="#entity-restore"
                  data-bs-toggle="tooltip" data-bs-placement="top" title="Restore Record">
                  <i class="ti ti-repeat"></i>
                </a>
                @endcan
                @can('permanent-delete telexvouchers')
                <a class="me-1 delete-record" href="javascript:void(0);"
                  data-url="{{ route('portal.telex-vouchers.forceDelete', $cv->id) }}"
                  data-bs-toggle="modal" data-bs-target="#entity-delete"
                  data-bs-toggle="tooltip" data-bs-placement="top" title="Permanent Delete">
                  <i class="ti ti-trash"></i>
                </a>
                @endcan
              </span>
            @endif
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="10" class="text-center">
            <div class="empty">
              <div class="mb-3">
                <i class="ti ti-mood-sad icon" style="font-size: 3rem"></i>
              </div>
              <p class="empty-title">No results found</p>
              <p class="empty-subtitle text-muted">
                Try adjusting your search or filter to find what you're looking for.
              </p>
            </div>
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
    </div>
    <div class="px-3">
      {!! $telexVouchers->render() !!}
    </div>
</div>
