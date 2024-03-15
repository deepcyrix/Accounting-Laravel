<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          <th class="dtheader">@sortablelink('code','JOID')</th>
          <th class="dtheader">Status</th>
          <th class="dtheader">@sortablelink('customer_id','Customer')</th>
          <th class="dtheader text-end">@sortablelink('Currency')</th>
          <th class="dtheader text-end">@sortablelink('amount', 'Amount')</th>
          <th class="dtheader text-center">@sortablelink('date')</th>
          <th class="dtheader text-center">@sortablelink('created_at', 'Created At')</th>
          <th class="dtheader text-center">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($orders as $jo)
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="{{ $jo->id }}">
          </td>
          <td class="text-primary">
            <a class="show-record" href="{{ route('deep.job-orders.show', encrypt($jo->code)) }}">{{ $jo->code }}</a>
          </td>
          <td>
            @switch($jo->currentStatus()->name)
              @case('Draft')
                <span class="mt-2 badge badge-outline text-secondary text-capitalize fw-normal fs-6 mb-2">Draft</span>
                @break
              @case('Sent to client')
                <span class="mt-2 badge badge-outline text-cyan text-capitalize fw-normal fs-6 mb-2">Sent to client</span>
                @break
              @case('Approved by client')
                <span class="mt-2 badge badge-outline text-lime text-capitalize fw-normal fs-6 mb-2">Approved by client</span>
                @break
              @case('With service invoice')
                <span class="mt-2 badge badge-outline text-azure text-capitalize fw-normal fs-6 mb-2">With service invoice</span>
                @break
              @case('Served')
                <span class="mt-2 badge badge-outline text-teal text-capitalize fw-normal fs-6 mb-2">Job order served</span>
                @break
              @default
                <span class="mt-2 badge badge-outline text-info text-capitalize fw-normal fs-6 mb-2">None</span>
            @endswitch
          </td>
          <td>
            {{ ucwords($jo->customer?->entry ?? '-') }}
          </td>
          <td>
            {{ $jo->moneyable()->currency()->iso_code }}
          </td>
          <td style="max-width: 300px;" class="text-end">
            {{ accting_format($jo->amount) }}
          </td>
          <td class="text-center">
            {{  date('M d, Y', strtotime($jo->date))  }}
          </td>
          <td class="text-center">{{ date('M j, Y h:m A', strtotime($jo->created_at)) }}</td>
          <td class="text-center">
            @if(!$jo->deleted_at)
            <!-- Start of Index Actions -->
            <span class="text-nowrap">
              @if($jo->currentStatus()->name == 'Draft')
                @can('update salesorders')
                <a class="me-1 update-record" data-id="{{ $jo->id }}" href="{{route('deep.job-orders.edit',encrypt($jo->code))}}" role="button" aria-controls="offcanvasEnd"><i class="ti ti-edit text-decoration-none"></i>
                </a>
                @endcan
              @endif
              @can('delete salesorders')
              <a class="me-1 delete-record" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('deep.job-orders.destroy', $jo->id) }}"><i class="ti ti-trash text-decoration-none"></i>
              </a>
              @endcan
            </span>
            @can('view salesorders')
            <a style="cursor:pointer;" class="px-0 py-2" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
              <i class="ti ti-dots-vertical text-decoration-none"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li>
                <a class="dropdown-item" href=" {{ route('deep.job-orders.show', encrypt($jo->code)) }}">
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
                  data-url="{{ route('deep.job-orders.forceDelete', $jo->id) }}"
                  data-bs-toggle="modal" data-bs-target="#entity-delete"
                  data-bs-toggle="tooltip" data-bs-placement="top" title="Permanent Delete">
                  <i class="ti ti-trash text-decoration-none icon"></i>
                </a>
                @endcan
                @can('restore salesorders')
                <a class="me-1 restore-record" href="javascript:void(0);"
                  data-url="{{ route('deep.job-orders.restore', $jo->id) }}"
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
