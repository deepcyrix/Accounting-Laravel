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
        {{-- <th style="background: #fff; color: #206bc4;">Tags</th> --}}
        <th style="background: #fff; color: #206bc4;">@sortablelink('created_at', 'Created At')</th>
        <th style="background: #fff; color: #206bc4;">Created By</th>
        <th style="background: #fff; color: #206bc4;" class="text-end">Actions</th>
      </tr>
    </thead>
    <tbody id="entitybody">
      @forelse ($fundTransactions as $date => $items)
      <tr>
        {{-- <td colspan="15" style="background-color:#d9e7f3">
          <div class="d-flex">
            <div class="font-weight-bold ">{{ $date }}</div>
            @if($items->first()->hasFundStatement())
            <a href="{{ route(userside().'.media-files.retrieve', $items->first()->hasFundStatementFile()->uuid) }}" id="view-bs" target="_blank" class="ms-auto">
              <i class="ti ti-file-invoice"></i>  View fund Statement
            </a>
            @else
            <label id="upload-bs" class="ms-auto">
              <input id="input-upload-bs" type="file" style="display:none" />
              <a data-id="{{ $items->first()->fund_account_id }}" data-group="{{ $date }}" data-bs-toggle="modal" href="#uploadFile" role="button" class="disabled-tbl-action" id="uploadfund">
                <i class="ti ti-upload"></i>  Upload Fund Statement
              </a>
            </label>
            @endif

            @if($items->first()->confirmedBeb())
            <div class="mx-3">
              <a href="#" data-beb_date="{{ $items->first()->formattedDate }}" id="unconfirmed-beb" target="_blank" class="text-green" data-bs-toggle="modal" data-bs-target="#modal-unconfirm-beb">
                <i class="ti ti-circle-check"></i>  Confirmed BEB
              </a>
            </div>
            @else
            <div class="mx-3">
              <a data-beb_date="{{ $items->first()->formattedDate }}" id="confirm-beb" class="text-yellow" data-bs-toggle="modal" data-bs-target="#modal-confirm-beb">
                <i class="ti ti-circle-dashed"></i>  Confirm BEB
              </a>
            </div>
            @endif
          </div>
        </td> --}}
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
              <a href="{{ route(userside().'.media-files.retrieve', $item->attachments()->first()->uuid) }}" class="file-attach text-center " target="_blank">
                <i class="ti ti-file" data-bs-toggle="tooltip" data-bs-placement="top" title="Download File"></i>
              </a>
            </td>
            @else
            <td>-</td>
            @endif
            <td>{{ $item->vat_input }}</td>
            <td>{{ $item->vat_output }}</td>
            <td>{{ date('M j, Y h:m A', strtotime($item->created_at)) }}</td>
            <td>{{ $item->creator_id == auser()->id ? 'You' : $item->creator?->full_name }}</td>
            <td class="text-end">
                @can('update fund-transactions')
                <span class="text-nowrap"><a class="me-1 edit-record text-decoration-none" data-bs-toggle="modal" data-bs-target="#addFundTrans"
                data-id="{{ encrypt($item->code) }}"><i class="ti ti-edit"></i></a>
                </span>
                @endcan
                @cannot('update fund-transactions')
                <span style="cursor:not-allowed;" class="text-nowrap disabled-tbl-action"><a><i class="ti ti-edit"></i></a>
                </span>
                @endcannot
                @can('delete fund-transactions')
                <a class="delete-record text-hover me-1 text-decoration-none" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route(userside().'.fund-transactions.destroy', $item->id) }}">
                  <i class="ti ti-trash"></i>
                </a>
                @endcan
                @cannot('delete fund-transactions')
                <a style="cursor:not-allowed;" class="delete-record me-1 disabled-tbl-action">
                  <i class="ti ti-trash"></i>
                </a>
                @endcannot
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
