<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all invoices"></th>
          <th class="dtheader">PCAID</th>
          <th class="dtheader">Status</th>
          <th class="dtheader">Requested By</th>
          <th class="dtheader">Purpose</th>
          <th class="dtheader">Budget Amount (PHP)</th>
          <th class="dtheader">Actual Amount (PHP)</th>
          <th class="dtheader">(over)/under budget</th>
          <th class="dtheader">PRFID</th>
          <th class="dtheader">Project</th>
          <th class="dtheader">Request Date</th>
          <th class="dtheader text-center">Created At</th>
          <th class="dtheader text-center">Created By</th>
          <th class="dtheader text-center">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($projectCashAdvances as $pca)
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="{{ $pca->id }}">
          </td>
          <td class="text-primary">
            <a href="{{ route('portal.project-cash-advances.show', vaultin($pca->code)) }}">{{ $pca->code }}</a>
          </td>
          <td>
            @switch($pca->status)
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
            {{ ucwords($pca->requestor) }}
          </td>
          <td style="max-width: 300px;">
            {{ substr($pca->purpose, 0, 20).'...' }}
            {{-- {{$pca->purpose}} --}}
          </td>
          <td class="text-end">
            {{ accting_format($pca->budget_amt) }}
          </td>
          <td class="text-end">
            {{ accting_format($pca->actual_amt) }}
          </td>
          <td>
            @if($pca->variance_value < 0)
              <span class="text-danger"><i class="ti ti-arrow-narrow-down me-1"></i>{{ $pca->variance_value }}</span>
            @elseif($pca->variance_value > 0)
              <span class="text-success"><i class="ti ti-arrow-narrow-down me-1"></i>{{ $pca->variance_value }}</span>
            @else
              -
            @endif
          </td>
          <td>
            <strong>
              {{-- <a target="_blank" href="{{ route('portal.payment-requests.show', $pca->prid) }}">{{ $pca->prid }}</a> --}}
            </strong>
          </td>
          <td>
            {{ $pca->project }}
          </td>
          <td>
            {{ $pca->request_date }}
          </td>
          <td class="text-center">{{ $pca->created_at->diffForHumans() }}</td>
          <td class="text-center">{{ $pca->creator->full_name }}</td>
          <td class="text-center">
            <span class="text-nowrap">
              <a class="me-1 update-record" data-id="{{ $pca->id }}" data-bs-toggle="offcanvas" href="#add-ca" role="button" aria-controls="offcanvasEnd"><i class="ti ti-edit"></i>
              </a>
              <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('portal.payment-requests.destroy', $pca->id) }}"><i class="ti ti-trash"></i>
              </a>
            </span>
            <a style="cursor:pointer;" class="px-0 py-2" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
              <i class="ti ti-dots-vertical"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li>
                <a class="dropdown-item" href=" {{ route('portal.payment-requests.show', vaultin($pca->code)) }}">
                  <i class="ti ti-eye me-1"></i>View Details
                </a>
              </li>
            </ul>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="14" class="text-center">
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
      {!! $projectCashAdvances->render() !!}
    </div>
</div>