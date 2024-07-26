<style>
.table-scroll {
    position: relative;
    width:100%;
    z-index: 1;
    overflow: auto;
    max-height: 88vh;
  }
  .table-scroll table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    white-space: nowrap;
  }
th:nth-child(1),
td:nth-child(1) {
  position: -webkit-sticky;
  position: sticky;
  left: 0;
  z-index: 10;
  border-right: 0px solid #ccd6e6;
  color: #2487c8;
  font-weight: normal;
  background-color: white;
  box-shadow: rgba(17, 17, 26, 0.1) 1px 0px 5px;
  padding-right: 2em;
}

</style>
<div class="card">
  <div class="table-scroll">
    <table class="table card-table table-vcenter table-responsive text-nowrap datatable">
      <thead>
        <tr>
          <th class="dtheader"><input class="form-check-input align-middle checkAll my-0" style="margin-right: 15px;" type="checkbox" aria-label="Select all records">@sortablelink('code','ARID')</th>
          <th class="dtheader">Status</th>
          <th class="dtheader">@sortablelink('received_from','Received From')</th>
          <th class="dtheader">@sortablelink('bank_id','Bank')</th>
          <th class="dtheader">@sortablelink('receiver')</th>
          <th class="dtheader text-end">@sortablelink('currency')</th>
          <th class="dtheader text-end">@sortablelink('amount')</th>
          <th class="dtheader">@sortablelink('reference')</th>
          <th class="dtheader">@sortablelink('purpose')</th>
          <th class="dtheader">@sortablelink('received_date','Received Date')</th>
          <th class="dtheader">@sortablelink('created_at', 'Created At')</th>
          <th class="dtheader">Created By</th>
          <th class="dtheader text-end">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($receipts as $item)
        <tr>
          <td class="text-primary">
            <input class="form-check-input m-0 align-middle my-0" style="margin-right: 12px !important;" type="checkbox" aria-label="Select row" value="{{ $item->id }}">
            @if($item->deleted_at)
            {{ $item->code }}
            @else
            <a class="show-record" href="{{ route('portal.acknowledgement-receipts.show', encrypt($item->code)) }}">{{ $item->code }}</a>
            @endif
          </td>
          <td>
            @switch($item->currentStatus()->name)
            @case('Draft')
              <span class="badge badge-outline text-muted text-capitalize fw-normal fs-6">Draft</span>
              @break
            @case('Pending')
              <span class="badge badge-outline text-yellow text-capitalize fw-normal fs-6">Pending</span>
              @break
            @case('Received')
              <span class="badge badge-outline text-green text-capitalize fw-normal fs-6">Received</span>
              @break
            @default
              <span class="badge badge-outline text-info text-capitalize fw-normal fs-6">None</span>
          @endswitch
          </td>
          <td style="max-width: 300px;">
            {{ substr($item->received_from, 0, 20).'...' }}
          </td>
          <td>
            {{ isset($item->bank) ? $item->bank->name : '' }}
          </td>
          <td style="max-width: 300px;">
            {{ substr($item->receiver, 0, 20).'...' }}
          </td>
          <td style="max-width: 50px;" class="text-end">
            {{ $item->moneyable?->iso_code ?? 'PHP' }}
          </td>
          <td class="text-end">
            {{ accting_format($item->amount) }}
          </td>
          <td>
            {{ $item->reference }}
          </td>
          <td style="max-width: 300px;">
            {{ substr($item->purpose, 0, 20).'...' }}
          </td>
          <td>
            {{ date('M d, Y', strtotime($item->received_date)) }}
          </td>
          <td>{{ date('M j, Y h:i A', strtotime($item->created_at)) }}</td>
          <td>{{ $item->creator?->full_name }}</td>
          <td class="text-end">
            @if(!$item->deleted_at)
            <!-- Start of Index Actions -->
            <span class="text-nowrap">
              @if($item->currentStatus()->name == 'Draft')
                @can('update acknowledgment-receipts')
                <a class="me-1 update-record text-decoration-none cursor-pointer" data-id="{{ $item->id }}" href="{{route('portal.acknowledgement-receipts.edit',encrypt($item->code))}}" role="button" aria-controls="offcanvasEnd"><i class="ti ti-edit"></i>
                </a>
                @endcan
                @cannot('update acknowledgment-receipts')
                <a class="me-1 update-record disabled-tbl-action cursor-not-allowed"><i class="ti ti-edit"></i>
                </a>
                @endcannot
              @else
                @can('update acknowledgment-receipts')
                <a class="me-1 update-record disabled-tbl-action cursor-not-allowed"><i class="ti ti-edit"></i>
                </a>
                @endcan
                @cannot('update acknowledgment-receipts')
                  <a class="me-1 update-record disabled-tbl-action cursor-not-allowed"><i class="ti ti-edit"></i>
                  </a>
                @endcannot
              @endif
              @can('delete acknowledgment-receipts')
              @if($item->currentStatus()->name == 'Received')
                <a class="me-1 delete-recordn disabled-tbl-action cursor-not-allowed"><i class="ti ti-trash"></i>
                </a>
              @else
                <a class="me-1 delete-record text-hover text-decoration-none cursor-pointer" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('portal.acknowledgement-receipts.destroy', $item->id) }}"><i class="ti ti-trash"></i>
                </a>
              @endif
              @endcan
              @cannot('delete acknowledgment-receipts')
              <a class="me-1 delete-recordn disabled-tbl-action cursor-not-allowed"><i class="ti ti-trash"></i>
              </a>
              @endcannot
            </span>
            @can('view acknowledgment-receipts')
            <a class="px-0 py-2 text-decoration-none cursor-pointer" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
              <i class="ti ti-dots-vertical"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li>
                <a class="dropdown-item text-decoration-none" href=" {{ route('portal.acknowledgement-receipts.show', encrypt($item->code)) }}">
                  <i class="ti ti-eye me-1"></i>View Details
                </a>
              </li>
              <li>
                @include('_partials.copy-row')
              </li>
            </ul>
            @endcan
            @cannot('view acknowledgment-receipts')
            <a class="px-0 py-2 disabled-tbl-action cursor-not-allowed">
              <i class="ti ti-dots-vertical"></i>
            </a>
            @endcannot
            <!-- End of Index Actions -->
            @else
              <!--Start of Archive Actions -->
              <span class="text-nowrap">
                @can('permanent-delete acknowledgment-receipts')
                <a class="me-1 delete-record text-decoration-none cursor-pointer" 
                  data-url="{{ route('portal.acknowledgement-receipts.forceDelete', $item->id) }}"
                  data-bs-toggle="modal" data-bs-target="#entity-delete"
                  data-bs-toggle="tooltip" data-bs-placement="top" title="Permanent Delete">
                  <i class="ti ti-trash"></i>
                </a>
                @endcan
                @cannot('permanent-delete acknowledgment-receipts')
                <a class="me-1 delete-record disabled-tbl-action cursor-not-allowed" >
                  <i class="ti ti-trash"></i>
                </a>
                @endcannot
                @can('restore acknowledgment-receipts')
                <a class="me-1 restore-record text-decoration-none cursor-pointer"
                  data-url="{{ route('portal.acknowledgement-receipts.restore', $item->id) }}"
                  data-bs-toggle="modal" data-bs-target="#entity-restore"
                  data-bs-toggle="tooltip" data-bs-placement="top" title="Restore Record">
                  <i class="ti ti-repeat"></i>
                </a>
                @endcan
                @cannot('restore acknowledgment-receipts')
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
          <td colspan="14" class="text-center">
            @include('_partials.empty-with-add')
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
    </div>
    <div class="px-3">
      {!! $receipts->render() !!}
    </div>
</div>
