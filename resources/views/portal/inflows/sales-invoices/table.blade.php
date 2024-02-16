<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          <th class="dtheader">@sortablelink('code','INVID')<x-sorter/></th>
          <th class="dtheader">Status</th>
          <th class="dtheader">@sortablelink('customer_id','Customer')<x-sorter/></th>
          <th class="dtheader text-end">@sortablelink('total','Amount(PHP)')<x-sorter/></th>
          <th class="dtheader text-center">Collection Status</th>
          <th class="dtheader text-center">@sortablelink('inv_date','Invoice Date')<x-sorter/></th>
          <th class="dtheader text-center">@sortablelink('due_date','Due Date')<x-sorter/></th>
          <th class="dtheader text-center">@sortablelink('created_at', 'Created At')<x-sorter/></th>
          <th class="dtheader text-center">Created By</th>
          <th class="dtheader text-center">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($invoices as $item)
        <tr data-cy="sales-invoice-entries">
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="{{ $item->id }}">
          </td>
          <td class="text-primary">
            @if($item->deleted_at)
            {{ $item->code }}
            @else
            <a class="show-record" href="{{ route('portal.sales-invoices.show',encrypt($item->code)) }}">{{ $item->code }}</a>
            @endif
          </td>
          <td class="text-start">
            @switch($item->currentStatus()->name)
              @case('Draft')
                <span class="badge badge-outline text-secondary text-capitalize fw-normal fs-6">Draft</span>
                @break
              @case('Sent to client')
                <span class="badge badge-outline text-cyan text-capitalize fw-normal fs-6">Sent to client</span>
                @break
              @case('Partially collected')
                <span class="badge badge-outline text-yellow text-capitalize fw-normal fs-6">Partially collected</span>
                @break
              @case('Fully collected')
                <span class="badge badge-outline text-green text-capitalize fw-normal fs-6">Fully collected</span>
                @break
              @case('Tax certificate on-hand')
                <span class="badge badge-outline text-azure text-capitalize fw-normal fs-6">Tax cert on-hand</span>
                @break
              @default
                <span class="badge badge-outline text-info text-capitalize fw-normal fs-6">None</span>
            @endswitch
          </td>
          <td>
            {{ $item->customer ? ucwords($item->customer?->entry) : '-' }}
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
          <td class="text-center">{{ $item->created_at?->diffForHumans() }}</td>
          <td class="text-center">{{ $item->creator_id == auser()->id ? 'You' : $item->creator?->full_name }}</td>
          <td class="text-center">
            @if(!$item->deleted_at)
            <!-- Start of Index Actions -->
            <span class="text-nowrap">
              @if($item->currentStatus()->name == 'Draft')
                @can('update sales-invoices')
                <a class="me-1 update-record" data-id="{{ $item->id }}"
                  data-cy="sales-invoice-update-btn"
                  href="
                  {{ route('portal.sales-invoices.edit',encrypt($item->code)) }}
                  "
                  role="button" aria-controls="offcanvasEnd"><i class="ti ti-edit"></i>
                </a>
                @endcan
              @endif
              @can('delete sales-invoices')
              <a class="me-1 delete-record" data-cy="sales-invoice-delete-btn" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('portal.sales-invoices.destroy', $item->id) }}"><i class="ti ti-trash"></i>
              </a>
              @endcan
            </span>
            @can('view sales-invoices')
            <a style="cursor:pointer;" class="px-0 py-2" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
              <i class="ti ti-dots-vertical"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li>
                <a class="dropdown-item" href="{{ route('portal.sales-invoices.show',encrypt($item->code)) }}">
                  <i class="ti ti-eye me-1"></i>View Details
                </a>
              </li>
            </ul>
            @endcan
            <!-- End of Index Actions -->
            @else
              <!--Start of Archive Actions -->
              <span class="text-nowrap">
                @can('permanent-delete sales-invoices')
                <a class="me-1 delete-record" href="javascript:void(0);"
                  data-url="{{ route('portal.sales-invoices.forceDelete', $item->id) }}"
                  data-bs-toggle="modal" data-bs-target="#entity-delete"
                  data-bs-toggle="tooltip" data-bs-placement="top" title="Permanent Delete"
                  data-cy="permanent-delete-btn">
                  <i class="ti ti-trash icon"></i>
                </a>
                @endcan
                @can('restore sales-invoices')
                <a class="me-1 restore-record" href="javascript:void(0);"
                  data-url="{{ route('portal.sales-invoices.restore', $item->id) }}"
                  data-bs-toggle="modal" data-bs-target="#entity-restore"
                  data-bs-toggle="tooltip" data-bs-placement="top" title="Restore Record"
                  data-cy="restore-btn">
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
            @include('_partials.empty-with-add')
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
