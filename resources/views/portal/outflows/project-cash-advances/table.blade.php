<div class="card">
  <div class="table-responsive table-scroll">
    <table class="table card-table table-responsive table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="dtheader"><input class="form-check-input align-middle checkAll me-3 my-0" type="checkbox" aria-label="Select all records">@sortablelink('code', 'PCAID')</th>
          <th class="dtheader">@sortablelink('status')</th>
          <th class="dtheader">@sortablelink('requestor', 'Requested By')</th>
          <th class="dtheader">@sortablelink('purpose', 'Purpose')</th>
          <th class="dtheader text-end">@sortablelink('budget_amt', 'Budget Amount')</th>
          <th class="dtheader text-end">@sortablelink('actual_amt', 'Actual Amount')</th>
          <th class="dtheader">@sortablelink('variance_value', '(over)/under budget')</th>
          <th class="dtheader">@sortablelink('payment_request_id', 'PRFID')</th>
          <th class="dtheader">@sortablelink('request_date', 'Request Date')</th>
          <th class="dtheader">Project</th>
          <th class="dtheader">@sortablelink('created_at', 'Created At')</th>
          <th class="dtheader">@sortablelink('creator_id', 'Created By')</th>
          <th class="dtheader text-end">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($advances as $item)
        <tr>
          <td class="text-primary">
            <div class="d-flex align-items-start">
              <div>
                <input class="form-check-input align-middle me-3 my-0" type="checkbox" aria-label="Select row" value="{{ $item->id }}">
              </div>
              <div class="flex-grow-1">
                @if($item->deleted_at)
                  <div>
                    {{ $item->code }}
                    @if ($item->code_optional)
                      <div class="mt-1">
                        <i class="fs-6 wrap-requestor">Reference Code: {{ $item->code_optional }}</i>
                      </div>
                    @endif
                  </div>
                @else
                  <div>
                    <a class="show-record" href="{{ route('portal.project-cash-advances.show',encrypt($item->code)) }}">{{ $item->code }}</a>
                    @if ($item->code_optional)
                      <div class="mt-1">
                        <i class="fs-6 wrap-requestor">Reference Code: {{ $item->code_optional }}</i>
                      </div>
                    @endif
                  </div>
                @endif
              </div>
            </div>
          </td>
          <td>
            @switch($item->latestStatus->name)
              @case('draft')
                <span class="badge badge-outline text-secondary text-capitalize fw-normal fs-6">Draft</span>
                @break
              @case('review')
                <span class="badge badge-outline text-primary text-capitalize fw-normal fs-6">For Review</span>
                @break
              @case('submitted')
                <span class="badge badge-outline text-yellow text-capitalize fw-normal fs-6">For Approval</span>
                @break
              @case('uploaded')
                <span class="badge badge-outline text-orange text-capitalize fw-normal fs-6">Pending Liquidations</span>
                @break
              @case('post-liquidated')
                <span class="badge badge-outline text-primary text-capitalize fw-normal fs-6">Post Liquidation</span>
                @break
              @case('liquidated')
                <span class="badge badge-outline text-lime text-capitalize fw-normal fs-6">With Liquidations</span>
                @break
              @case('approved')
                <span class="badge badge-outline text-teal text-capitalize fw-normal fs-6">Closed</span>
                @break
              @default
                <span class="badge badge-outline text-info text-capitalize fw-normal fs-6">None</span>
            @endswitch
          </td>
          <td class="wrap-requestor">
            {{ ucwords($item->requestor) }}
          </td>
          <td style="max-width: 300px;" class="wrap-requestor">
            {{($item->purpose)}}
          </td>
          <td class="text-end">
            {{ accting_format($item->budget_amt) }}
          </td>
          <td class="text-end">
            {{ accting_format($item->actual_amt) }}
          </td>
          <td class="text-end">
            @if($item->variance_value < 0)
              <span class="text-danger"><i class="ti ti-arrow-narrow-down me-1"></i>{{ accting_format($item->variance_value) }}</span>
            @elseif($item->variance_value > 0)
              <span class="text-success"><i class="ti ti-arrow-narrow-down me-1"></i>{{ accting_format($item->variance_value) }}</span>
            @else
              -
            @endif
          </td>
          <td>
            @if($item->payment_request_id)
            <strong>
              <a href="{{ route('portal.payment-requests.show', encrypt($item->paymentRequest->code)) }}">{{ $item->paymentRequest->code }}</a>
            </strong>
            @else
            -
            @endif
          </td>
          <td>
            {{ date('M d, Y', strtotime($item->request_date)) }}
          </td>
          <td class="wrap-requestor">
            {{ $item->project?->name ?? '-' }}
          </td>
          <td>{{ date('M j, Y h:i A', strtotime($item->created_at)) }}</td>
          <td>{{ $item->creator?->full_name }}</td>
          <td class="text-end">
            @if(!$item->deleted_at)
              <span class="text-nowrap">
                @if($item->latestStatus->name == 'draft')
                  @can('update project-cash-advances')
                  <a href="{{ route('portal.project-cash-advances.edit', encrypt($item->code)) }}" class="me-1 text-decoration-none cursor-pointer">
                    <i class="ti ti-edit"></i>
                  </a>
                  @endcan
                  @cannot('update project-cash-advances')
                  <a class="me-1 disabled-tbl-action cursor-not-allowed">
                    <i class="ti ti-edit"></i>
                  </a>
                  @endcannot
                @else
                  <a class="me-1 disabled-tbl-action cursor-not-allowed">
                    <i class="ti ti-edit"></i>
                  </a>
                @endif
                @can('delete project-cash-advances')
                  {{-- @php
                    $unsafeList = ['uploaded', 'liquidated', 'approved']
                  @endphp
                  @if(in_array($item->status, $unsafeList))
                  <a class="disabled-tbl-action cursor-not-allowed">
                    <i class="ti ti-trash"></i>
                  </a>
                  @else --}}
                  <a class="text-hover text-decoration-none cursor-pointer" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('portal.project-cash-advances.destroy', $item->id) }}"><i class="ti ti-trash"></i>
                  </a>
                  {{-- @endif --}}
                @endcan
                @cannot('delete project-cash-advances')
                <a class="disabled-tbl-action cursor-not-allowed">
                  <i class="ti ti-trash"></i>
                </a>
                @endcannot
              </span>
              @can('view project-cash-advances')
              <a class="px-0 py-2 text-decoration-none cursor-pointer" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
                <i class="ti ti-dots-vertical"></i>
              </a>
              <ul class="dropdown-menu dropdown-menu-end">
                <li>
                  <a class="dropdown-item text-decoration-none" href="{{ route('portal.project-cash-advances.show', encrypt($item->code)) }}">
                    <i class="ti ti-eye me-1"></i>View Details
                  </a>
                </li>
                <li>
                  @include('_partials.copy-row')
                </li>
              </ul>
              @endcan
              @cannot('view project-cash-advances')
              <a class="px-0 py-2 disabled-tbl-action cursor-not-allowed">
                <i class="ti ti-dots-vertical"></i>
              </a>
              @endcannot
            @else
              <span class="text-nowrap">
                @can('restore project-cash-advances')
                <a class="me-1 restore-record text-decoration-none" href="javascript:void(0);"
                  data-url="{{ route('portal.project-cash-advances.restore', $item->id) }}"
                  data-bs-toggle="modal" data-bs-target="#entity-restore"
                  data-bs-toggle="tooltip" data-bs-placement="top" title="Restore Record">
                  <i class="ti ti-repeat"></i>
                </a>
                @endcan
                @cannot('restore project-cash-advances')
                <a class="me-1 restore-record disabled-tbl-action cursor-not-allowed">
                  <i class="ti ti-repeat"></i>
                </a>
                @endcannot
                @can('permanent-delete project-cash-advances')
                <a class="me-1 text-hover delete-record text-decoration-none cursor-pointer"
                  data-url="{{ route('portal.project-cash-advances.forceDelete', $item->id) }}"
                  data-bs-toggle="modal" data-bs-target="#entity-delete"
                  data-bs-toggle="tooltip" data-bs-placement="top" title="Permanent Delete">
                  <i class="ti ti-trash"></i>
                </a>
                @endcan
                @cannot('permanent-delete project-cash-advances')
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
          <td colspan="15" class="text-center">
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
