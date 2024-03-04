<div class="table-responsive ">
  <table id="dt-fund-trans" class="table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
    <thead>
      <tr>
        <th id="checksort-rem" class="w-1" style="background: #fff; color: #206bc4;">
          <input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all record">
        </th>
        <th style="background: #fff; color: #206bc4;">@sortablelink('code', 'Fund Code') <x-sorter /></th>
        <th style="background: #fff; color: #206bc4;">@sortablelink('date', 'Trans Date') <x-sorter /></th>
        <th style="background: #fff; color: #206bc4;">@sortablelink('desc', 'Description') <x-sorter /></th>
        <th style="background: #fff; color: #206bc4;">@sortablelink('withdrawal', 'Expenses')<x-sorter /></th>
        <th style="background: #fff; color: #206bc4;">@sortablelink('deposit', 'Replenishment') <x-sorter /></th>
        <th style="background: #fff; color: #206bc4;">@sortablelink('balance') <x-sorter /></th>
        <th style="background: #fff; color: #206bc4;" class="text-end">Variance</th>
        <th style="background: #fff; color: #206bc4;">@sortablelink('remarks') <x-sorter /></th>
        <th style="background: #fff; color: #206bc4;">@sortablelink('reference', 'Reference ID') <x-sorter /></th>
        <th style="background: #fff; color: #206bc4;">Source <br/ >Docs</th>
        <th style="background: #fff; color: #206bc4;">@sortablelink('vat_input', 'VAT Input') <x-sorter /></th>
        <th style="background: #fff; color: #206bc4;">@sortablelink('vat_output', 'VAT Output') <x-sorter /></th>
        {{-- <th style="background: #fff; color: #206bc4;">Tags</th> --}}
        <th style="background: #fff; color: #206bc4;">@sortablelink('created_at', 'Created At') <x-sorter /></th>
        <th style="background: #fff; color: #206bc4;">Created By</th>
        <th style="background: #fff; color: #206bc4;">Actions</th>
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
              <a data-id="{{ $items->first()->fund_account_id }}" data-group="{{ $date }}" data-bs-toggle="modal" href="#uploadFile" role="button" class="text-muted" id="uploadfund">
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
              <input type="checkbox" class="dt-checkboxes form-check-input" value="{{ $item->id }}">
            </td>
            <td>
              <a href="#">{{ $item->code }}</a>
            </td>
            <td>{{ date('Y-m-d', strtotime($item->date)) }}</td>
            <td>{{ $item->desc }}</td>
            <td>{{ $item->withdrawal }}</td>
            <td>{{ $item->deposit }}</td>
            <td >{{ $item->balance }}</td>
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
            <td>{{ date('M j, Y H:m A', strtotime($item->created_at)) }}</td>
            <td>{{ $item->creator_id == auser()->id ? 'You' : $item->creator?->full_name }}</td>
            <td>
              @can('update fund-transactions')
                <span class="text-nowrap"><a class="me-1 edit-record" data-bs-toggle="modal" data-bs-target="#addFundTrans"
                data-id="{{ encrypt($item->code) }}"><i class="ti ti-edit"></i></a>
                </span>
                @endcan
                @can('delete fund-transactions')
                <a class="delete-record me-1" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route(userside().'.fund-transactions.destroy', $item->id) }}">
                  <i class="ti ti-trash"></i>
                </a>
                @endcan
                <a style="cursor:pointer;" class="px-0 py-2" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
                  <i class="ti ti-dots-vertical"></i>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                  <li><a class="dropdown-item" href=""><i class="ti ti-eye me-1"></i>View Details</a></li>
                  <li class="mt-0 mb-0">
                    <hr class="dropdown-divider">
                  </li>
                  <li><a class="dropdown-item" href="javascript:void(0);"><i class="ti ti-file-symlink me-1"></i>View PRF</a></li>
                  <li><a class="dropdown-item" href="javascript:void(0);"><i class="ti ti-file-report me-1"></i>View Liquidation</a></li>
                  <li>
                    <hr class="dropdown-divider">
                  </li>
                  <li><a class="dropdown-item" href="javascript:void(0);">Separated link</a></li>
                </ul>
            </td>
          </tr>
        @endforeach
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
  <div class="px-3">
    {!! $fundTransactions->render() !!}
  </div>
</div>
