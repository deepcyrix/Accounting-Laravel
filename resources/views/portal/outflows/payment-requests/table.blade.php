<style>
  .table-scroll {
    position: relative;
    width:100%;
    z-index: 1;
    overflow: auto;
    max-height: 88vh;
  }
  .table-scroll table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    white-space: nowrap;
  }
  th:nth-child(1),
  td:nth-child(1) {
    position: -webkit-sticky;
    position: sticky;
    left: 0;
    z-index: 10;
    border-right: 0px solid #ccd6e6;
    color: #2487c8;
    font-weight: normal;
    background: white;
    box-shadow: rgba(17, 17, 26, 0.1) 1px 0px 5px;
    padding-right: 2em;
  }
</style>
<div class="card">
  <div class="table-scroll">
    <table class="table card-table table-responsive table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="dtheader"><input class="form-check-input align-middle checkAll my-0" style="margin-right: 15px" type="checkbox" aria-label="Select all records">@sortablelink('code', 'PRID')</th>
          <th class="dtheader">Status</th>
          <th class="dtheader">@sortablelink('requestor', 'Requested By')</th>
          <th class="dtheader">@sortablelink('type', 'Type')</th>
          <th class="dtheader">@sortablelink('mop', 'MOP')</th>
          <th class="dtheader">@sortablelink('purpose', 'Purpose')</th>
          <th class="dtheader">@sortablelink('req_payment_date', 'Needed Date')</th>
          <th class="dtheader text-end">@sortablelink('currency')</th>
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
          <td class="text-primary">
            <input class="form-check-input align-middle my-0" style="margin-right: 12px" type="checkbox" aria-label="Select row" value="{{ $item->id }}">
            @if($item->deleted_at)
            {{ $item->code }}
            @else
            <a href="{{ route('portal.payment-requests.show', encrypt($item->code)) }}">{{ $item->code }}</a>
            @endif
          </td>
          <td>
            @switch($item->currentStatus()->name)
              @case('Draft')
                <span class="badge badge-outline text-secondary text-capitalize fw-normal fs-6">Draft</span>
                @break
              @case('For Printing')
                <span class="badge badge-outline text-yellow text-capitalize fw-normal fs-6">For Approval</span>
                @break
              @case('Uploaded PDF')
                <span class="mt-2 badge badge-outline text-primary text-capitalize fw-normal fs-6 mb-2">Uploaded PDF</span>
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
          <td>
            {{ ucwords($item->requestor) }}
          </td>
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
              @default
                <span class="text-capitalize">None</span>
            @endswitch
          </td>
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
          <td>
            {{ substr($item->purpose, 0, 30).'...' }}
          </td>
          <td>
            {{ date('M d, Y', strtotime($item->req_payment_date)) }}
          </td>
          <td style="max-width: 50px;" class="text-end">
            {{ $item->moneyable?->iso_code ?? 'PHP' }}
          </td>
          <td class="text-end">
            {{ accting_format($item->total_amt) }}
          </td>
          <td>
            {{ $item->project?->name }}
          </td>
          <td>{{ date('M j, Y h:i A', strtotime($item->created_at)) }}</td>
          <td>
            {{ $item->creator?->full_name }}
          </td>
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
                  @php
                    $unsafeList = ['Uploaded PDF', 'Approved', 'Closed', 'WT File Uploaded', 'Document Reviewed', 'EWT File Uploaded']
                  @endphp
                  @if(in_array($item->currentStatus()->name, $unsafeList))
                  <a class="disabled-tbl-action cursor-not-allowed"><i class="ti ti-trash"></i>
                  </a>
                  @else
                  <a href="javascript:void(0);" class="text-hover text-decoration-none" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('portal.payment-requests.destroy', $item->id) }}"><i class="ti ti-trash"></i>
                  </a>
                  @endif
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
