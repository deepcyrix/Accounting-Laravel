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
    background: white;
    box-shadow: rgba(17, 17, 26, 0.1) 1px 0px 5px;
    padding-right: 2em;
  }
</style>
<div class="table-scroll ">
  <table id="dt-fund-trans" class="table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
    <thead>
      <tr>
        <th style="background: #fff; color: #206bc4;"><input class="form-check-input my-0 align-middle checkAll" style="margin-right: 15px" type="checkbox" aria-label="Select all record">@sortablelink('code', 'Fund Code')</th>
        <th style="background: #fff; color: #206bc4;">@sortablelink('date', 'Trans Date')</th>
        <th style="background: #fff; color: #206bc4;">@sortablelink('desc', 'Description')</th>
        <th style="background: #fff; color: #206bc4;" class="text-end">@sortablelink('withdrawal', 'Expenses')</th>
        <th style="background: #fff; color: #206bc4;" class="text-end">@sortablelink('deposit', 'Replenishment')</th>
        <th style="background: #fff; color: #206bc4;" class="text-end">@sortablelink('balance')</th>
        <th style="background: #fff; color: #206bc4;" class="text-end">Variance</th>
        <th style="background: #fff; color: #206bc4;">@sortablelink('remarks')</th>
        <th style="background: #fff; color: #206bc4;">@sortablelink('reference', 'Reference ID')</th>
        <th style="background: #fff; color: #206bc4;">Source <br/ >Docs</th>
        <th style="background: #fff; color: #206bc4;">@sortablelink('vat_input', 'VAT Input')</th>
        <th style="background: #fff; color: #206bc4;">@sortablelink('vat_output', 'VAT Output')</th>
        <th style="background: #fff; color: #206bc4;">@sortablelink('created_at', 'Created At')</th>
        <th style="background: #fff; color: #206bc4;">Created By</th>
        <th style="background: #fff; color: #206bc4;" class="text-end">Actions</th>
      </tr>
    </thead>
    <tbody id="entitybody">
      <tr>
        <td>
          <input type="checkbox" class="dt-checkboxes form-check-input my-0" style="margin-right: 12px" value="0">
          <span class="text-primary font-bold">Beginning Balance: </span>
        </td>
        <td></td>
        <td colspan="3"></td>
        <td class="text-end">{{ numReport($fundAcct->balances()->beginning()->first()?->balance) }}</td>
        <td colspan="9"></td>
      </tr>
      @forelse ($fundTransactions as $date => $items)
      <tr>
        @foreach ($items as $item)
          <tr>
            <td>
              <input type="checkbox" class="dt-checkboxes form-check-input my-0" style="margin-right: 12px" value="{{ $item->id }}">
              <a href="#">{{ $item->code }}</a>
            </td>
            <td>{{ date('Y-m-d', strtotime($item->date)) }}</td>
            <td>{{ $item->desc }}</td>
            <td class="text-end">{{ format2Dec($item->withdrawal) }}</td>
            <td class="text-end">{{ format2Dec($item->deposit) }}</td>
            <td class="text-end">{{ format2Dec($item->balance) }}</td>
            @php
              $cbalance = $item->previousBalance - $item->withdrawal + $item->deposit;
              $variance = $item->balance - $cbalance;
            @endphp
            <td class="text-end text-danger">{{ format2Dec($variance) }}</td>
            <td>{{ $item->remarks }}</td>
            <td>{{ $item->reference }}</td>
            @if($item->attachments()->first())
            <td class="text-center">
              <a href="{{ route(userside().'.media-files.retrieve', $item->attachments()->latest()->first()->uuid) }}" class="file-attach text-center " target="_blank">
                <i class="ti ti-file" data-bs-toggle="tooltip" data-bs-placement="top" title="Download File"></i>
              </a>
            </td>
            @else
            <td>-</td>
            @endif
            <td>{{ $item->vat_input }}</td>
            <td>{{ $item->vat_output }}</td>
            <td>{{ date('M j, Y h:i A', strtotime($item->created_at)) }}</td>
            <td>{{ $item->creator?->full_name }}</td>
            <td class="text-end">
                @can('update fund-transactions')
                <span class="text-nowrap"><a class="me-1 edit-record text-decoration-none cursor-pointer" data-bs-toggle="modal" data-bs-target="#addFundTrans"
                data-id="{{ encrypt($item->code) }}"><i class="ti ti-edit"></i></a>
                </span>
                @endcan
                @cannot('update fund-transactions')
                <span class="text-nowrap disabled-tbl-action cursor-not-allowed"><a><i class="ti ti-edit"></i></a>
                </span>
                @endcannot
                @can('delete fund-transactions')
                <a class="delete-record text-hover me-1 text-decoration-none" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route(userside().'.fund-transactions.destroy', $item->id) }}">
                  <i class="ti ti-trash"></i>
                </a>
                @endcan
                @cannot('delete fund-transactions')
                <a class="delete-record me-1 disabled-tbl-action cursor-not-allowed">
                  <i class="ti ti-trash"></i>
                </a>
                @endcannot
                <a class="px-0 py-2 text-decoration-none cursor-pointer" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
                  <i class="ti ti-dots-vertical"></i>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                  <li>
                    @php
                      $modelClass = addslashes(get_class($item->getModel()));
                    @endphp
                    <a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#entity-activity-logs"
                    onclick='handleActivityLog("{{ $modelClass }}", {{ $item->id }})'>
                      <i class="ti ti-notebook me-1"></i>
                      View Activity Log
                    </a>
                  </li>
                </ul>
            </td>
          </tr>
        @endforeach
      </tr>
      @empty
      <tr>
        <td colspan="16" class="text-center">
          @include('_partials.empty-with-add')
        </td>
      </tr>
      @endforelse
    </tbody>
  </table>
  <div class="px-3">
    {!! $fundTransactions->render() !!}
  </div>
</div>

@push('scripts')
  <script>
    // document.addEventListener('livewire:init', function () {
      function handleActivityLog(model, modelId) {
          if (typeof Livewire !== 'undefined') {
              Livewire.dispatch('showActivityLog', [model, modelId]);
          } else {
              console.error('Livewire is not loaded.');
          }
      }
    // });
  </script>
@endpush
