<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          <th class="dtheader">@sortablelink('code', 'PCAID')<x-sorter/></th>
          <th class="dtheader">@sortablelink('status')<x-sorter/></th>
          <th class="dtheader">@sortablelink('requestor', 'Requested By')<x-sorter/></th>
          <th class="dtheader">@sortablelink('purpose', 'Purpose')<x-sorter/></th>
          <th class="dtheader">@sortablelink('budget_amt', 'Budget Amount (PHP)')<x-sorter/></th>
          <th class="dtheader">@sortablelink('actual_amt', 'Actual Amount (PHP)')<x-sorter/></th>
          <th class="dtheader">@sortablelink('variance_value', '(over)/under budget')<x-sorter/></th>
          <th class="dtheader">@sortablelink('payment_request_id', 'PRFID')<x-sorter/></th>
          <th class="dtheader">@sortablelink('request_date', 'Request Date')<x-sorter/></th>
          <th class="dtheader">Project</th>
          <th class="dtheader text-center">@sortablelink('created_at', 'Created At')<x-sorter/></th>
          <th class="dtheader text-center">@sortablelink('creator_id', 'Created By')<x-sorter/></th>
          <th class="dtheader text-center">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($advances as $advanceEntry)
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="{{ $advanceEntry->id }}">
          </td>
          <td class="text-primary">
            @if($advanceEntry->deleted_at)
            PCA{{ $advanceEntry->code }}
            @else
            <a href="{{ route('portal.project-cash-advances.show', encrypt($advanceEntry->code)) }}">PCA{{ $advanceEntry->code }}</a>
            @endif
          </td>
          <td>
            @switch($advanceEntry->status)
              @case('draft')
                <span class="mt-2 badge badge-outline text-secondary text-capitalize fw-normal fs-6 mb-2">Draft</span>
                @break
              @case('submitted')
                <span class="mt-2 badge badge-outline text-yellow text-capitalize fw-normal fs-6 mb-2">Ready For Printing</span>
                @break
              @case('uploaded')
                <span class="mt-2 badge badge-outline text-azure text-capitalize fw-normal fs-6 mb-2">With Uploaded PDF</span>
                @break
              @case('liquidated')
                <span class="mt-2 badge badge-outline text-lime text-capitalize fw-normal fs-6 mb-2">With Liquidations</span>
                @break
              @case('approved')
                <span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Approved/Closed</span>
                @break
              @default
                <span class="mt-2 badge badge-outline text-info text-capitalize fw-normal fs-6 mb-2">None</span>
            @endswitch
          </td>
          <td>
            {{ ucwords($advanceEntry->requestor) }}
          </td>
          <td style="max-width: 300px;">
            {{ substr($advanceEntry->purpose, 0, 20).'...' }}
            {{-- {{$advanceEntry->purpose}} --}}
          </td>
          <td class="text-end">
            {{ accting_format($advanceEntry->budget_amt) }}
          </td>
          <td class="text-end">
            {{ accting_format($advanceEntry->actual_amt) }}
          </td>
          <td class="text-end">
            @if($advanceEntry->variance_value < 0)
              <span class="text-danger"><i class="ti ti-arrow-narrow-down me-1"></i>{{ accting_format($advanceEntry->variance_value) }}</span>
            @elseif($advanceEntry->variance_value > 0)
              <span class="text-success"><i class="ti ti-arrow-narrow-down me-1"></i>{{ accting_format($advanceEntry->variance_value) }}</span>
            @else
              -
            @endif
          </td>
          <td>
            @if($advanceEntry->paymentRequest)
            <strong>
              <a href="{{ route('deep.payment-requests.show', encrypt($advanceEntry->paymentRequest->code)) }}">{{ $advanceEntry->paymentRequest->code }}</a>
            </strong>
            @else
            -
            @endif
          </td>
          <td>
            {{ date('M d, Y', strtotime($advanceEntry->request_date)) }}
          </td>
          <td>
            {{ $advanceEntry->project? optional($advanceEntry->project)->name:'-' }}
          </td>
          <td class="text-center">{{ $advanceEntry->created_at?->diffForHumans() }}</td>
          <td class="text-center">{{ $advanceEntry->creator_id == auser()->id? 'You': $advanceEntry->creator->full_name }}</td>
          <td class="text-end">
            @if(!$advanceEntry->deleted_at)
              <span class="text-nowrap">
                @if($advanceEntry->status == 'draft')
                  @can('update project-cash-advances')
                  <a href="{{ route('portal.project-cash-advances.edit', encrypt($advanceEntry->code)) }}" class="me-1">
                    <i class="ti ti-edit"></i>
                  </a>
                  @endcan
                @endif
                @can('delete project-cash-advances')
                <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('portal.project-cash-advances.destroy', $advanceEntry->id) }}"><i class="ti ti-trash"></i>
                </a>
                @endcan
              </span>
              @can('view project-cash-advances')
              <a style="cursor:pointer;" class="px-0 py-2" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
                <i class="ti ti-dots-vertical"></i>
              </a>
              <ul class="dropdown-menu dropdown-menu-end">
                <li>
                  <a class="dropdown-item" href=" {{ route('portal.project-cash-advances.show', encrypt($advanceEntry->code)) }}">
                    <i class="ti ti-eye me-1"></i>View Details
                  </a>
                </li>
              </ul>
              @endcan
            @else
              <span class="text-nowrap">
                @can('restore project-cash-advances')
                <a class="me-1 restore-record" href="javascript:void(0);"
                  data-url="{{ route('portal.project-cash-advances.restore', $advanceEntry->id) }}"
                  data-bs-toggle="modal" data-bs-target="#entity-restore"
                  data-bs-toggle="tooltip" data-bs-placement="top" title="Restore Record">
                  <i class="ti ti-repeat"></i>
                </a>
                @endcan
                @can('permanent-delete project-cash-advances')
                <a class="me-1 delete-record" href="javascript:void(0);"
                  data-url="{{ route('portal.project-cash-advances.forceDelete', $advanceEntry->id) }}"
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
          <td colspan="14" class="text-center">
            @include('_partials.empty-with-add')
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
    </div>
    <div class="px-3">
      {!! $advances->render() !!}
    </div>
</div>
