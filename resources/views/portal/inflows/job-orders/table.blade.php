<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          <th class="dtheader">@sortablelink('code','JOID')</th>
          <th class="dtheader">Status</th>
          <th class="dtheader">@sortablelink('customer_id','Customer')</th>
          <th class="dtheader text-end">@sortablelink('currency')</th>
          <th class="dtheader text-end">@sortablelink('amount')</th>
          <th class="dtheader text-center">@sortablelink('date')</th>
          <th class="dtheader">@sortablelink('created_at', 'Created At')</th>
          <th class="dtheader">Created By</th>
          <th class="dtheader text-end">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($orders as $item)
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="{{ $item->id }}">
          </td>
          <td class="text-primary">
            @if($item->deleted_at)
            {{ $item->code }}
            @else
            <a class="show-record" href="{{ route('portal.job-orders.show', encrypt($item->code)) }}">{{ $item->code }}</a>
            @endif
          </td>
          <td>
            @switch($item->currentStatus()->name)
              @case('Draft')
                <span class="badge badge-outline text-muted text-capitalize fw-normal fs-6">Draft</span>
                @break
              @case('Sent to client')
                <span class="badge badge-outline text-cyan text-capitalize fw-normal fs-6">Sent to client</span>
                @break
              @case('Approved by client')
                <span class="badge badge-outline text-lime text-capitalize fw-normal fs-6">Approved by client</span>
                @break
              @case('With service invoice')
                <span class="badge badge-outline text-azure text-capitalize fw-normal fs-6">With invoice</span>
                @break
              @case('Served')
                <span class="badge badge-outline text-teal text-capitalize fw-normal fs-6">Served</span>
                @break
              @default
                <span class="badge badge-outline text-info text-capitalize fw-normal fs-6">None</span>
            @endswitch
          </td>
          <td>
            {{ ucwords($item->customer?->entry ?? '-') }}
          </td>
          <td style="max-width: 50px;" class="text-end">
            {{ $item->moneyable?->iso_code ?? 'PHP' }}
          </td>
          <td style="max-width: 300px;" class="text-end">
            {{ accting_format($item->amount) }}
          </td>
          <td class="text-center">
            {{  date('M d, Y', strtotime($item->date))  }}
          </td>
          <td>{{ date('M j, Y h:i A', strtotime($item->created_at)) }}</td>
          <td>{{ $item->creator?->full_name }}</td>
          <td class="text-end">
            @if(!$item->deleted_at)
            <!-- Start of Index Actions -->
            <span class="text-nowrap">
              @if($item->currentStatus()->name == 'Draft')
                @can('update job-orders')
                <a class="me-1 update-record text-decoration-none cursor-pointer" data-id="{{ $item->id }}" href="{{route('portal.job-orders.edit',encrypt($item->code))}}" role="button" aria-controls="offcanvasEnd"><i class="ti ti-edit"></i>
                </a>
                @endcan
                @cannot('update job-orders')
                <a class="me-1 update-record disabled-tbl-action cursor-not-allowed" disabled><i class="ti ti-edit"></i>
                </a>
                @endcannot
              @else
                @can('update job-orders')
                <a class="me-1 update-record disabled-tbl-action cursor-not-allowed" disabled><i class="ti ti-edit"></i>
                </a>
                @endcan
                @cannot('update job-orders')
                <a class="me-1 update-record disabled-tbl-action cursor-not-allowed" disabled><i class="ti ti-edit"></i>
                </a>
                @endcannot
              @endif
              @can('delete job-orders')
                @php
                  $unsafeList = ['Approved by client', 'With service invoice', 'Served'];
                @endphp
                {{-- @if(in_array($item->currentStatus()->name, $unsafeList))
                  <a class="me-1 delete-record disabled-tbl-action cursor-not-allowed"><i class="ti ti-trash"></i>
                  </a>
                @else --}}
                  <a class="me-1 delete-record text-hover text-decoration-none cursor-pointer" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('portal.job-orders.destroy', $item->id) }}"><i class="ti ti-trash"></i>
                  </a>
                {{-- @endif --}}
              @endcan
              @cannot('delete job-orders')
              <a class="me-1 delete-record disabled-tbl-action cursor-not-allowed"><i class="ti ti-trash"></i>
              </a>
              @endcannot
            </span>
            @can('view job-orders')
            <a class="px-0 py-2 text-decoration-none cursor-pointer" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
              <i class="ti ti-dots-vertical"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li>
                <a class="dropdown-item text-decoration-none" href=" {{ route('portal.job-orders.show', encrypt($item->code)) }}">
                  <i class="ti ti-eye me-1"></i>View Details
                </a>
              </li>
              <li>
                @include('_partials.copy-row')
              </li>
            </ul>
            @endcan
            @cannot('view job-orders')
            <a class="px-0 py-2 disabled-tbl-action cursor-not-allowed">
              <i class="ti ti-dots-vertical"></i>
            </a>
            @endcannot
            <!-- End of Index Actions -->
            @else
              <!--Start of Archive Actions -->
              <span class="text-nowrap">
                @can('permanent-delete job-orders')
                <a class="me-1 delete-record text-hover text-decoration-none cursor-pointer"
                  data-url="{{ route('portal.job-orders.forceDelete', $item->id) }}"
                  data-bs-toggle="modal" data-bs-target="#entity-delete"
                  data-bs-toggle="tooltip" data-bs-placement="top" title="Permanent Delete">
                  <i class="ti ti-trash"></i>
                </a>
                @endcan
                @cannot('permanent-delete job-orders')
                <a class="me-1 delete-record disabled-tbl-action cursor-not-allowed">
                  <i class="ti ti-trash"></i>
                </a>
                @endcannot
                @can('restore job-orders')
                <a class="me-1 restore-record text-decoration-none" href="javascript:void(0);"
                  data-url="{{ route('portal.job-orders.restore', $item->id) }}"
                  data-bs-toggle="modal" data-bs-target="#entity-restore"
                  data-bs-toggle="tooltip" data-bs-placement="top" title="Restore Record">
                  <i class="ti ti-repeat"></i>
                </a>
                @endcan
                @cannot('restore job-orders')
                <a class="me-1 restore-record disabled-tbl-action cursor-not-allowed">
                  <i class="ti ti-repeat"></i>
                </a>
                @endcannot
              </span>
              <!--End of Archive Actions -->
            @endif
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="10" class="text-center">
            @include('_partials.empty-with-add')
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
    </div>
    <div class="px-3">
      {!! $orders->render() !!}
    </div>
</div>
