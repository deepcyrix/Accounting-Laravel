<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          <th class="dtheader">@sortablelink('code', 'DVCHCK ID')</th>
          <th class="dtheader">@sortablelink('status', 'Status')</th>
          <th class="dtheader">Payee</th>
          <th class="dtheader text-end">@sortablelink('currency')</th>
          <th class="dtheader text-end">@sortablelink('total_amt', 'Total Amt')</th>
          <th class="dtheader">@sortablelink('receiver', 'Receiver')</th>
          <th class="dtheader">PRFID</th>
          <th class="dtheader">@sortablelink('created_at', 'Created At')</th>
          <th class="dtheader">Created By</th>
          <th class="dtheader text-end">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($vouchers as $chv)
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="{{ $chv->id }}">
          </td>
          <td class="text-primary">
            @if($chv->deleted_at)
            {{ $chv->code }}
            @else
            <a href="{{ route('portal.check-vouchers.show', encrypt($chv->code)) }}">{{ $chv->code }}</a>
            @endif
          </td>
          <td>
            @switch($chv->status)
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
          <td>
            {{ ucwords($chv->payee?->entry) }}
          </td>
          <td style="max-width: 50px;" class="text-end">
            {{ $item->moneyable?->iso_code ?? 'PHP' }}
          </td>
          <td class="text-end">
            {{ accting_format($chv->total_amt) }}
          </td>
          <td>
            {{ ucwords($chv->receiver) }}
          </td>
          <td>
            @if($chv->payment_request_id)
            <strong>
              <a href="{{ route('portal.payment-requests.show', encrypt($chv->paymentRequest->code)) }}">{{ $chv->paymentRequest->code }}</a>
            </strong>
            @else
            -
            @endif
          </td>
          <td>{{ date('M j, Y h:m A', strtotime($chv->created_at)) }}</td>
          <td>
            {{ $chv->creator_id == auser()->id? 'You': $chv->creator?->full_name }}
          </td>
          <td class="text-end">
            @if(!$chv->deleted_at)
            <span class="text-nowrap">
                @if($chv->status == 'draft')
                  @can('update check-vouchers')
                    <a href="{{ route('portal.check-vouchers.edit', ['check_voucher'=>encrypt($chv->code),'prid'=> $chv->paymentRequest ? encrypt($chv->paymentRequest->code) : null]) }}" class="me-1 text-decoration-none">
                      <i class="ti ti-edit"></i>
                    </a>
                  @endcan
                  @cannot('update check-vouchers')
                    <a style="cursor:not-allowed;" class="me-1 disabled-tbl-action">
                      <i class="ti ti-edit"></i>
                    </a>
                  @endcannot
                @else
                  @can('update check-vouchers')
                    <a style="cursor:not-allowed;" class="me-1 disabled-tbl-action">
                      <i class="ti ti-edit"></i>
                    </a>
                  @endcan
                  @cannot('update check-vouchers')
                    <a style="cursor:not-allowed;" class="me-1 disabled-tbl-action">
                      <i class="ti ti-edit"></i>
                    </a>
                  @endcannot
                @endif
                @can('delete check-vouchers')
                  <a href="javascript:void(0);" class="text-decoration-none text-hover" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('portal.check-vouchers.destroy', $chv->id) }}"><i class="ti ti-trash"></i>
                  </a>
                @endcan
                @cannot('delete check-vouchers')
                  <a style="cursor:not-allowed;" class="disabled-tbl-action"><i class="ti ti-trash"></i>
                  </a>
                @endcannot
            </span>
            @can('view check-vouchers')
            <a style="cursor:pointer;" class="px-0 py-2 text-decoration-none" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
              <i class="ti ti-dots-vertical"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li>
                <a class="dropdown-item text-decoration-none" href=" {{ route('portal.check-vouchers.show', encrypt($chv->code)) }}">
                  <i class="ti ti-eye me-1"></i>View Details
                </a>
              </li>
              <li>
                @include('_partials.copy-row')
              </li>
            </ul>
            @endcan
            @cannot('view check-vouchers')
              <a style="cursor:not-allowed;" class="px-0 py-2 disabled-tbl-action">
                <i class="ti ti-dots-vertical"></i>
              </a>
            @endcannot
            @else
              <span class="text-nowrap">
                @can('restore check-vouchers')
                <a class="me-1 restore-record text-decoration-none" href="javascript:void(0);"
                  data-url="{{ route('portal.check-vouchers.restore', $chv->id) }}"
                  data-bs-toggle="modal" data-bs-target="#entity-restore"
                  data-bs-toggle="tooltip" data-bs-placement="top" title="Restore Record">
                  <i class="ti ti-repeat"></i>
                </a>
                @endcan
                @cannot('restore check-vouchers')
                <a style="cursor:not-allowed;" class="me-1 restore-record disabled-tbl-action">
                  <i class="ti ti-repeat"></i>
                </a>
                @endcannot
                @can('permanent-delete check-vouchers')
                <a class="me-1 text-hover delete-record text-decoration-none" href="javascript:void(0);"
                  data-url="{{ route('portal.check-vouchers.forceDelete', $chv->id) }}"
                  data-bs-toggle="modal" data-bs-target="#entity-delete"
                  data-bs-toggle="tooltip" data-bs-placement="top" title="Permanent Delete">
                  <i class="ti ti-trash"></i>
                </a>
                @endcan
                @cannot('permanent-delete check-vouchers')
                <a style="cursor:not-allowed;" class="me-1 delete-record disabled-tbl-action">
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
