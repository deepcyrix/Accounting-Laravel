<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          <th class="dtheader">@sortablelink('code', 'PRID')<x-sorter /></th>
          <th class="dtheader">Status</th>
          <th class="dtheader">@sortablelink('requestor', 'Requested By') <x-sorter /></th>
          <th class="dtheader">@sortablelink('type', 'Type') <x-sorter /></th>
          <th class="dtheader">@sortablelink('mop', 'MOP') <x-sorter /></th>
          <th class="dtheader">@sortablelink('purpose', 'Purpose') <x-sorter /></th>
          <th class="dtheader">@sortablelink('req_payment_date', 'Needed Date') <x-sorter /></th>
          <th class="dtheader">@sortablelink('total_amt', 'Total Breakdown')<x-sorter /></th>
          <th class="dtheader">Project</th>
          <th class="dtheader text-center">@sortablelink('created_at', 'Created At')<x-sorter /></th>
          <th class="dtheader text-center">@sortablelink('creator_id', 'Created By')<x-sorter /></th>
          <th class="dtheader text-center">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($paymentRequests as $pr)
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="{{ $pr->id }}">
          </td>
          <td class="text-primary">
            @if($pr->deleted_at)
            PR{{ $pr->code }}
            @else
            <a href="{{ route('portal.payment-requests.show', encrypt($pr->code)) }}">PR{{ $pr->code }}</a>
            @endif
          </td>
          <td>
            @switch($pr->currentStatus()->name)
              @case('Draft')
                <span class="mt-2 badge badge-outline text-secondary text-capitalize fw-normal fs-6 mb-2">Draft</span>
                @break
              @case('For Printing')
                <span class="mt-2 badge badge-outline text-yellow text-capitalize fw-normal fs-6 mb-2">For Printing</span>
                @break
              @case('Approved/Uploaded PDF')
                <span class="mt-2 badge badge-outline text-lime text-capitalize fw-normal fs-6 mb-2">Approved/Uploaded PDF</span>
                @break
              @case('Closed')
                <span class="mt-2 badge badge-outline text-teal text-capitalize fw-normal fs-6 mb-2">Approved</span>
                @break
              @case('WT File Uploaded')
                <span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">WT File Uploaded</span>
                @break
              @case('Document Reviewed')
                <span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Document Reviewed</span>
                @break
              @case('EWT File Uploaded')
                <span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">EWT File Uploaded</span>
                @break
              @default
                <span class="mt-2 badge badge-outline text-info text-capitalize fw-normal fs-6 mb-2">None</span>
            @endswitch
          </td>
          <td>
            {{ ucwords($pr->requestor) }}
          </td>
          <td>
            @switch($pr->type)
              @case('ca')
                <span class="mt-2 badge badge-outline text-secondary text-capitalize fw-normal fs-6 mb-2">Cash Advance</span>
                @break
              @case('pca')
                <span class="mt-2 badge badge-outline text-warning text-capitalize fw-normal fs-6 mb-2">Project Cash Advance</span>
                @break
              @case('re')
                <span class="mt-2 badge badge-outline text-primary text-capitalize fw-normal fs-6 mb-2">Reimbursement</span>
                @break
              @case('ip')
                <span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Invoice Payment</span>
                @break
              @default
                <span class="mt-2 badge badge-outline text-info text-capitalize fw-normal fs-6 mb-2">None</span>
            @endswitch
          </td>
          <td>
            @switch($pr->mop)
              @case('chv')
                <span class="mt-2 badge badge-outline text-secondary text-capitalize fw-normal fs-6 mb-2">Check Voucher</span>
                @break
              @case('cav')
                <span class="mt-2 badge badge-outline text-warning text-capitalize fw-normal fs-6 mb-2">Cash Voucher</span>
                @break
              @case('pcv')
                <span class="mt-2 badge badge-outline text-primary text-capitalize fw-normal fs-6 mb-2">Petty Cash Voucher</span>
                @break
              @case('txv')
                <span class="mt-2 badge badge-outline text-primary text-capitalize fw-normal fs-6 mb-2">Telex Voucher</span>
                @break
              @case('wt')
                <span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Wire Transfer</span>
                @break
              @default
                <span class="mt-2 badge badge-outline text-info text-capitalize fw-normal fs-6 mb-2">None</span>
            @endswitch
          </td>
          <td>
            {{ substr($pr->purpose, 0, 20).'...' }}
          </td>
          <td>
            {{ date('M d, Y', strtotime($pr->req_payment_date)) }}
          </td>
          <td class="text-end">
            {{ accting_format($pr->total_amt) }}
          </td>
          <td>
            {{ $pr->project?->name }}
          </td>
          <td class="text-center">{{ $pr->created_at?->diffForHumans() }}</td>
          <td class="text-center">{{ $pr->creator->full_name }}</td>
          <td class="text-center">
            @if(!$pr->deleted_at)
              <span class="text-nowrap">
                @if($pr->status == 'Draft')
                  @can('update payment-requests')
                  <a class="me-1 update-record" href="{{ route('portal.payment-requests.edit', encrypt($pr->code)) }}" ><i class="ti ti-edit"></i>
                  </a>
                  @endcan
                @endif
                @can('delete payment-requests')
                <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('portal.payment-requests.destroy', $pr->id) }}"><i class="ti ti-trash"></i>
                </a>
                @endcan
              </span>
              @can('list payment-requests')
              <a style="cursor:pointer;" class="px-0 py-2" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
                <i class="ti ti-dots-vertical"></i>
              </a>
              <ul class="dropdown-menu dropdown-menu-end">
                <li>
                  <a class="dropdown-item" href=" {{ route('portal.payment-requests.show', encrypt($pr->code)) }}">
                    <i class="ti ti-eye me-1"></i>View Details
                  </a>
                </li>
              </ul>
              @endcan
              @else
              <span class="text-nowrap">
                @can('restore payment-requests')
                <a class="me-1 restore-record" href="javascript:void(0);"
                  data-url="{{ route('portal.payment-requests.restore', $pr->id) }}"
                  data-bs-toggle="modal" data-bs-target="#entity-restore"
                  data-bs-toggle="tooltip" data-bs-placement="top" title="Restore Record">
                  <i class="ti ti-repeat"></i>
                </a>
                @endcan
                @can('permanent-delete payment-requests')
                <a class="me-1 delete-record" href="javascript:void(0);"
                  data-url="{{ route('portal.payment-requests.forceDelete', $pr->id) }}"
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
