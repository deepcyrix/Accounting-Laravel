<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          <th class="dtheader">@sortablelink('code','SOID')<x-sorter/></th>
          <th class="dtheader">@sortablelink('inflow_status_id','Status')<x-sorter/></th>
          <th class="dtheader">@sortablelink('customer_id','Customer')<x-sorter/></th>
          <th class="dtheader text-end">@sortablelink('amount', 'Amount(PHP)')<x-sorter/></th>
          <th class="dtheader text-center">@sortablelink('date')<x-sorter/></th>
          <th class="dtheader text-center">Created At</th>
          <th class="dtheader text-center">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($salesOrders as $so)
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="{{ $so->id }}">
          </td>
          <td class="text-primary">
            <a class="show-record" href="{{ route('portal.sales-orders.show', vaultin($so->code)) }}">{{ $so->code }}</a>
          </td>
          <td>
            @switch($so->currentStatus()->name)
              @case('Draft')
                <span class="mt-2 badge badge-outline text-secondary text-capitalize fw-normal fs-6 mb-2">Draft</span>
                @break
              @case('Sent to client')
                <span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Sent to client</span>
                @break
              @case('Approved by client')
                <span class="mt-2 badge badge-outline text-primary text-capitalize fw-normal fs-6 mb-2">Approved by client</span>
                @break
              @case('With sales invoice')
                <span class="mt-2 badge badge-outline text-warning text-capitalize fw-normal fs-6 mb-2">With sales invoice</span>
                @break
              @case('Fulfilled')
                <span class="mt-2 badge badge-outline text-warning text-capitalize fw-normal fs-6 mb-2">Sales order fulfilled</span>
                @break
              @default
                <span class="mt-2 badge badge-outline text-info text-capitalize fw-normal fs-6 mb-2">None</span>
            @endswitch
          </td>
          <td>
            {{ $so->customer ? ucwords($so->customer->entry) : '-' }}
          </td>
          <td style="max-width: 300px;" class="text-end">
            {{ accting_format($so->amount) }}
          </td>
          <td class="text-center">
            {{  date('M d, Y', strtotime($so->date))  }}
          </td>
          <td class="text-center">{{ $so->created_at->diffForHumans() }}</td>
          <td class="text-center">
            @if(!$so->deleted_at)
            <!-- Start of Index Actions -->
            <span class="text-nowrap">
              @if($so->currentStatus()->name == 'Draft')
                @can('update salesorders')
                <a class="me-1 update-record" data-id="{{ $so->id }}" href="{{route('portal.sales-orders.edit',vaultin($so->code))}}" role="button" aria-controls="offcanvasEnd"><i class="ti ti-edit"></i>
                </a>
                @endcan
              @endif
              @can('delete salesorders')
              <a class="me-1 delete-record" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('portal.sales-orders.destroy', $so->id) }}"><i class="ti ti-trash"></i>
              </a>
              @endcan
            </span>
            @can('view salesorders')
            <a style="cursor:pointer;" class="px-0 py-2" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
              <i class="ti ti-dots-vertical"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li>
                <a class="dropdown-item" href=" {{ route('portal.sales-orders.show', vaultin($so->code)) }}">
                  <i class="ti ti-eye me-1"></i>View Details
                </a>
              </li>
            </ul>
            @endcan
            <!-- End of Index Actions -->
            @else
              <!--Start of Archive Actions -->
              <span class="text-nowrap">
                @can('permanent-delete salesorders')
                <a class="me-1 delete-record" href="javascript:void(0);"
                  data-url="{{ route('portal.sales-orders.forceDelete', $so->id) }}"
                  data-bs-toggle="modal" data-bs-target="#entity-delete"
                  data-bs-toggle="tooltip" data-bs-placement="top" title="Permanent Delete">
                  <i class="ti ti-trash icon"></i>
                </a>
                @endcan
                @can('restore salesorders')
                <a class="me-1 restore-record" href="javascript:void(0);"
                  data-url="{{ route('portal.sales-orders.restore', $so->id) }}"
                  data-bs-toggle="modal" data-bs-target="#entity-restore"
                  data-bs-toggle="tooltip" data-bs-placement="top" title="Restore Record">
                  <i class="ti ti-repeat icon"></i>
                </a>
                @endcan
              </span>
              <!--End of Archive Actions -->
            @endif
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="13" class="text-center">
            <div class="empty">
              <div class="mb-4">
                <img src="{{ asset('doi/assets/illustrations/No data-amico.svg') }}" height="128" alt="">
              </div>
              <p class="empty-title text-muted fs-3">No entries found</p>
              <p class="empty-subtitle text-muted">
                Click on + New Sales Invoice button to add new entries.
              </p>
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
    </div>
    <div class="px-3">
      {!! $salesOrders->render() !!}
    </div>
</div>
