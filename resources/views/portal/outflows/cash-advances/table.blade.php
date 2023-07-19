<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          <th class="dtheader">@sortablelink('code', 'CAID')<x-sorter/></th>
          <th class="dtheader">@sortablelink('status')<x-sorter/></th>
          <th class="dtheader">@sortablelink('requestor', 'Requested By')<x-sorter/></th>
          <th class="dtheader">Purpose</th>
          <th class="dtheader">Budget Amount (PHP)</th>
          <th class="dtheader">Actual Amount (PHP)</th>
          <th class="dtheader">(over)/under budget</th>
          <th class="dtheader">@sortablelink('payment_request_id', 'PRFID')<x-sorter/></th>
          <th class="dtheader">@sortablelink('request_date', 'Request Date')<x-sorter/></th>
          <th class="dtheader">Project</th>
          <th class="dtheader text-center">@sortablelink('created_at', 'Created At')<x-sorter/></th>
          <th class="dtheader text-center">@sortablelink('creator_id', 'Created By')<x-sorter/></th>
          <th class="dtheader text-center">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($cashAdvances as $ca)
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="{{ $ca->id }}">
          </td>
          <td class="text-primary">
            <a href="{{ route('portal.cash-advances.show', vaultin($ca->code)) }}">{{ $ca->code }}</a>
          </td>
          <td>
            @switch($ca->status)
              @case('draft')
                <span class="mt-2 badge badge-outline text-secondary text-capitalize fw-normal fs-6 mb-2">Draft</span>
                @break
              @case('submitted')
                <span class="mt-2 badge badge-outline text-warning text-capitalize fw-normal fs-6 mb-2">Ready For Printing</span>
                @break
              @case('uploaded')
                <span class="mt-2 badge badge-outline text-primary text-capitalize fw-normal fs-6 mb-2">With Uploaded PDF</span>
                @break
              @case('liquidated')
                <span class="mt-2 badge badge-outline text-cyan text-capitalize fw-normal fs-6 mb-2">With Liquidations</span>
                @break
              @case('approved')
                <span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Approved/Closed</span>
                @break
              @default
                <span class="mt-2 badge badge-outline text-info text-capitalize fw-normal fs-6 mb-2">None</span>
            @endswitch
          </td>
          <td>
            {{ ucwords($ca->requestor) }}
          </td>
          <td style="max-width: 300px;">
            {{ substr($ca->purpose, 0, 20).'...' }}
            {{-- {{$ca->purpose}} --}}
          </td>
          <td class="text-end">
            {{ accting_format($ca->budget_amt) }}
          </td>
          <td class="text-end">
            {{ accting_format($ca->actual_amt) }}
          </td>
          <td class="text-end">
            @if($ca->variance_value < 0)
              <span class="text-danger"><i class="ti ti-arrow-narrow-down me-1"></i>{{ accting_format($ca->variance_value) }}</span>
            @elseif($ca->variance_value > 0)
              <span class="text-success"><i class="ti ti-arrow-narrow-down me-1"></i>{{ accting_format($ca->variance_value) }}</span>
            @else
              -
            @endif
          </td>
          <td>
            @if($ca->paymentRequest)
            <strong>
              <a href="{{ route('portal.payment-requests.show', vaultin($ca->paymentRequest->code)) }}">{{ $ca->paymentRequest->code }}</a>
            </strong>
            @else
            -
            @endif
          </td>
          <td>
            {{ date('M d, Y', strtotime($ca->request_date)) }}
          </td>
          <td>
            {{ $ca->paymentRequest? $ca->paymentRequest->project->name:'-' }}
          </td>
          <td class="text-center">{{ $ca->created_at->diffForHumans() }}</td>
          <td class="text-center">{{ $ca->creator_id == auser()->id? 'You': $ca->creator->full_name }}</td>
          <td class="text-end">
            @if(!$ca->deleted_at)
              <span class="text-nowrap">
                @if($ca->status == 'draft')
                  @can('update cashadvances')
                  <a href="{{ route('portal.cash-advances.edit', vaultin($ca->code)) }}" class="me-1">
                    <i class="ti ti-edit"></i>
                  </a>
                  @endcan
                @endif
                @can('delete cashadvances')
                <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('portal.cash-advances.destroy', $ca->id) }}"><i class="ti ti-trash"></i>
                </a>
                @endcan
              </span>
              @can('view cashadvances')
              <a style="cursor:pointer;" class="px-0 py-2" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
                <i class="ti ti-dots-vertical"></i>
              </a>
              <ul class="dropdown-menu dropdown-menu-end">
                <li>
                  <a class="dropdown-item" href=" {{ route('portal.cash-advances.show', vaultin($ca->code)) }}">
                    <i class="ti ti-eye me-1"></i>View Details
                  </a>
                </li>
              </ul>
              @endcan
            @else
              <span class="text-nowrap">
                @can('restore cashadvances')
                <a class="me-1 restore-record" href="javascript:void(0);"
                  data-url="{{ route('portal.cash-advances.restore', $ca->id) }}"
                  data-bs-toggle="modal" data-bs-target="#entity-restore"
                  data-bs-toggle="tooltip" data-bs-placement="top" title="Restore Record">
                  <i class="ti ti-repeat"></i>
                </a>
                @endcan
                @can('permanent-delete cashadvances')
                <a class="me-1 delete-record" href="javascript:void(0);"
                  data-url="{{ route('portal.cash-advances.forceDelete', $ca->id) }}"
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
      {!! $cashAdvances->render() !!}
    </div>
</div>
