<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          <th class="dtheader">@sortablelink('code', 'PCVID')<x-sorter/></th>
          <th class="dtheader">@sortablelink('status')<x-sorter/></th>
          <th class="dtheader">@sortablelink('total_amt', 'Total Amt (PHP)')<x-sorter/></th>
          <th class="dtheader">@sortablelink('payor', 'Payor')<x-sorter/></th>
          <th class="dtheader">@sortablelink('payee', 'Payee')<x-sorter/></th>
          <th class="dtheader">@sortablelink('payment_request_id', 'PRID')<x-sorter/></th>
          <th class="dtheader text-center">@sortablelink('created_at', 'Created At')<x-sorter/></th>
          <th class="dtheader text-center">Created By</th>
          <th class="dtheader text-end">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($pettyCashVouchers as $pcv)
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="{{ $pcv->id }}">
          </td>
          <td class="text-primary">
            <a href="{{ route('portal.petty-cash-vouchers.show', vaultin($pcv->code)) }}">{{ $pcv->code }}</a>
          </td>
          <td>
            @switch($pcv->status)
              @case('draft')
                <span class="mt-2 badge badge-outline text-secondary text-capitalize fw-normal fs-6 mb-2">Draft</span>
                @break
              @case('submitted')
                <span class="mt-2 badge badge-outline text-warning text-capitalize fw-normal fs-6 mb-2">Ready For Printing</span>
                @break
              @case('uploaded')
                <span class="mt-2 badge badge-outline text-primary text-capitalize fw-normal fs-6 mb-2">With Uploaded PDF</span>
                @break
              @case('approved')
                <span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Approved/Closed</span>
                @break
              @default
                <span class="mt-2 badge badge-outline text-info text-capitalize fw-normal fs-6 mb-2">None</span>
            @endswitch
          </td>
          <td>
            {{ accting_format($pcv->total_amt) }}
          </td>
          <td>
            {{ $pcv->payor }}
          </td>
          <td>
            {{ ucwords($pcv->payee->entry) }}
          </td>
          <td>
            @if($pcv->paymentRequest)
            <strong>
              <a target="_blank" href="{{ route('portal.payment-requests.show', vaultin($pcv->paymentRequest->code)) }}">{{ $pcv->paymentRequest->code }}</a>
            </strong>
            @else
            -
            @endif
          </td>
          <td class="text-center">{{ $pcv->created_at->diffForHumans() }}</td>
          <td class="text-center">{{ $pcv->creator_id == auser()->id? 'You': $pcv->creator->full_name }}</td>
          <td class="text-end">
            @if(!$pcv->deleted_at)
              <span class="text-nowrap">
                @if($pcv->status == 'draft')
                  @can('update pettycashvouchers')
                  <a href="{{ route('portal.petty-cash-vouchers.edit', ['petty_cash_voucher'=>vaultin($pcv->code), 'prid'=>$pcv->paymentRequest ? vaultin($pcv->paymentRequest->code) : null]) }}" class="me-1">
                    <i class="ti ti-edit"></i>
                  </a>
                  @endcan
                @endif
                @can('delete pettycashvouchers')
                <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('portal.petty-cash-vouchers.destroy', $pcv->id) }}"><i class="ti ti-trash"></i>
                </a>
                @endcan
              </span>
              @can('view pettycashvouchers')
              <a style="cursor:pointer;" class="px-0 py-2" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
                <i class="ti ti-dots-vertical"></i>
              </a>
              <ul class="dropdown-menu dropdown-menu-end">
                <li>
                  <a class="dropdown-item" href=" {{ route('portal.petty-cash-vouchers.show', vaultin($pcv->code)) }}">
                    <i class="ti ti-eye me-1"></i>View Details
                  </a>
                </li>
              </ul>
              @endcan
            @else
              <span class="text-nowrap">
                @can('restore pettycashvouchers')
                <a class="me-1 restore-record" href="javascript:void(0);"
                  data-url="{{ route('portal.petty-cash-vouchers.restore', $pcv->id) }}" 
                  data-bs-toggle="modal" data-bs-target="#entity-restore"
                  data-bs-toggle="tooltip" data-bs-placement="top" title="Restore Record">
                  <i class="ti ti-repeat"></i>
                </a>
                @endcan
                @can('permanent-delete pettycashvouchers')
                <a class="me-1 delete-record" href="javascript:void(0);"
                  data-url="{{ route('portal.petty-cash-vouchers.forceDelete', $pcv->id) }}" 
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
      {!! $pettyCashVouchers->render() !!}
    </div>
</div>