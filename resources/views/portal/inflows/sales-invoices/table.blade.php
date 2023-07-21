<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          <th class="dtheader">@sortablelink('code','INVID')<x-sorter/></th>
          <th class="dtheader text-start">@sortablelink('status')<x-sorter/></th>
          <th class="dtheader">@sortablelink('customer_id','Customer')<x-sorter/></th>
          <th class="dtheader text-end">@sortablelink('total','Amount(PHP)')<x-sorter/></th>
          <th class="dtheader text-end">@sortablelink('collection_status','Collection Status')<x-sorter/></th>
          <th class="dtheader text-center">Invoice Date</th>
          <th class="dtheader text-center">@sortablelink('due_date','Due Date')<x-sorter/></th>
          <th class="dtheader text-center">@sortablelink('created_at', 'Created At')<x-sorter/></th>
          <th class="dtheader text-center">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($invoices as $item)
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="{{ $item->id }}">
          </td>
          <td class="text-primary">
            <a class="show-record" href="{{ route('portal.sales-invoices.show',vaultin($item->code)) }}">{{ $item->code }}</a>
          </td>
          <td class="text-start">
            @switch($item->currentStatus()->name)
              @case('Draft')
                <span class="mt-2 badge badge-outline text-secondary text-capitalize fw-normal fs-6 mb-2">Draft</span>
                @break
              @case('Sent to client')
                <span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Sent to client</span>
                @break
              @case('Partially collected')
                <span class="mt-2 badge badge-outline text-primary text-capitalize fw-normal fs-6 mb-2">Partially collected</span>
                @break
              @case('Fully collected')
                <span class="mt-2 badge badge-outline text-warning text-capitalize fw-normal fs-6 mb-2">Fully collected</span>
                @break
              @case('Tax certificate on-hand')
                <span class="mt-2 badge badge-outline text-warning text-capitalize fw-normal fs-6 mb-2">Tax certificate on-hand</span>
                @break
              @default
                <span class="mt-2 badge badge-outline text-info text-capitalize fw-normal fs-6 mb-2">Draft</span>
            @endswitch
          </td>
          <td>
            {{ $item->customer ? ucwords($item->customer->entry) : '-' }}
          </td>
          <td style="max-width: 300px;" class="text-end">
            {{ accting_format($item->total) }}
          </td>
          <td class="text-center">
            {{ ucfirst($item->collection_status) }}
          </td>
          <td class="text-center">
            {{ date('M d, Y', strtotime($item->inv_date)) }}
          </td>
          <td class="text-center">
            {{ date('M d, Y', strtotime($item->due_date)) }}
          </td>
          <td class="text-center">{{ $item->created_at->diffForHumans() }}</td>
          <td class="text-center">
            @if(!$item->deleted_at)
            <!-- Start of Index Actions -->
            <span class="text-nowrap">
              @if($item->currentStatus()->name == 'Draft')
                @can('update invoices')
                <a class="me-1 update-record" data-id="{{ $item->id }}"
                  href="
                  {{ route('portal.sales-invoices.edit',vaultin($item->code)) }}
                  "
                  role="button" aria-controls="offcanvasEnd"><i class="ti ti-edit"></i>
                </a>
                @endcan
              @endif
              @can('delete invoices')
              <a class="me-1 delete-record" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('portal.sales-invoices.destroy', $item->id) }}"><i class="ti ti-trash"></i>
              </a>
              @endcan
            </span>
            @can('view invoices')
            <a style="cursor:pointer;" class="px-0 py-2" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
              <i class="ti ti-dots-vertical"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li>
                <a class="dropdown-item" href="{{ route('portal.sales-invoices.show',vaultin($item->code)) }}">
                  <i class="ti ti-eye me-1"></i>View Details
                </a>
              </li>
            </ul>
            @endcan
            <!-- End of Index Actions -->
            @else
              <!--Start of Archive Actions -->
              <span class="text-nowrap">
                @can('permanent-delete invoices')
                <a class="me-1 delete-record" href="javascript:void(0);"
                  data-url="{{ route('portal.sales-invoices.forceDelete', $item->id) }}"
                  data-bs-toggle="modal" data-bs-target="#entity-delete"
                  data-bs-toggle="tooltip" data-bs-placement="top" title="Permanent Delete">
                  <i class="ti ti-trash icon"></i>
                </a>
                @endcan
                @can('restore invoices')
                <a class="me-1 restore-record" href="javascript:void(0);"
                  data-url="{{ route('portal.sales-invoices.restore', $item->id) }}"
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
      {!! $invoices->render() !!}
    </div>
</div>
