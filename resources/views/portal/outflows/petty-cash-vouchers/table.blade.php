<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all invoices"></th>
          <th class="dtheader">PRID</th>
          <th class="dtheader">Status</th>
          <th class="dtheader">Requested By</th>
          <th class="dtheader">Type</th>
          <th class="dtheader">MOP</th>
          <th class="dtheader">Purpose</th>
          <th class="dtheader">Needed Date</th>
          <th class="dtheader">Total Breakdown</th>
          <th class="dtheader">Project</th>
          <th class="dtheader text-center">Created At</th>
          <th class="dtheader text-center">Created By</th>
          <th class="dtheader text-center">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($pettyCashVouchers as $pcv)
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="{{ $pcv->id }}">
          </td>
          <td class="text-primary">
            <a href="{{ route('portal.payment-requests.show', vaultin($pcv->code)) }}">{{ $pcv->code }}</a>
          </td>
          <td>
            @switch($pcv->status)
              @case('draft')
                <span class="mt-2 badge badge-outline text-secondary text-capitalize fw-normal fs-6 mb-2">Draft</span>
                @break
              @case('submitted')
                <span class="mt-2 badge badge-outline text-warning text-capitalize fw-normal fs-6 mb-2">                <span class="mt-2 badge badge-outline text-warning text-capitalize fw-normal fs-6 mb-2">For Printing</span>
                </span>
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
            {{ ucwords($pcv->requestor) }}
          </td>
          <td>
            @switch($pcv->type)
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
                <span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Approved</span>
                @break
              @default
                <span class="mt-2 badge badge-outline text-info text-capitalize fw-normal fs-6 mb-2">None</span>
            @endswitch
          </td>
          <td>
            @switch($pcv->mop)
              @case('chv')
                <span class="mt-2 badge badge-outline text-secondary text-capitalize fw-normal fs-6 mb-2">Check Voucher</span>
                @break
              @case('cav')
                <span class="mt-2 badge badge-outline text-warning text-capitalize fw-normal fs-6 mb-2">Cash Voucher</span>
                @break
              @case('pcv')
                <span class="mt-2 badge badge-outline text-primary text-capitalize fw-normal fs-6 mb-2">Petty Cash Voucher</span>
                @break
              @case('wt')
                <span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Wire Transfer</span>
                @break
              @default
                <span class="mt-2 badge badge-outline text-info text-capitalize fw-normal fs-6 mb-2">None</span>
            @endswitch
          </td>
          <td>
            {{ substr($pcv->purpose, 0, 20).'...' }}
          </td>
          <td>
            {{ $pcv->needed_date }}
          </td>
          <td class="text-end">
            {{ accting_format($pcv->total_amt) }}
          </td>
          <td>
            {{ $pcv->project }}
          </td>
          <td>
            <strong>
              {{-- <a target="_blank" href="{{ route('portal.payment-requests.show', $pcv->prid) }}">{{ $pcv->prid }}</a> --}}
            </strong>
          </td>
          <td>
            {{ $pcv->needed_date }}
          </td>
          <td class="text-center">{{ $pcv->created_at->diffForHumans() }}</td>
          <td class="text-center">{{ $pcv->creator->full_name }}</td>
          <td class="text-center">
            <span class="text-nowrap">
              <a class="me-1 update-record" data-id="{{ $pcv->id }}" data-bs-toggle="offcanvas" href="#add-ca" role="button" aria-controls="offcanvasEnd"><i class="ti ti-edit"></i>
              </a>
              <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('portal.payment-requests.destroy', $pcv->id) }}"><i class="ti ti-trash"></i>
              </a>
            </span>
            <a style="cursor:pointer;" class="px-0 py-2" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
              <i class="ti ti-dots-vertical"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li>
                <a class="dropdown-item" href=" {{ route('portal.payment-requests.show', vaultin($pcv->code)) }}">
                  <i class="ti ti-eye me-1"></i>View Details
                </a>
              </li>
            </ul>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="13" class="text-center">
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