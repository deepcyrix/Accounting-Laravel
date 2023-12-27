<div class="table-responsive">
<table id="dt-bank-trans" class="table table-responsive table-nowrap card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
  <thead>
    <tr>
      <th id="checksort-rem" class="w-1" style="background: #fff; color: #206bc4;">
        <input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all record">
      </th>
      <th style="background: #fff; color: #206bc4;">Bank Code</th>
      <th style="background: #fff; color: #206bc4;">Trans Date</th>
      <th style="background: #fff; color: #206bc4;">Description</th>
      <th style="background: #fff; color: #206bc4;" class="text-end">Withdrawal</th>
      <th style="background: #fff; color: #206bc4;" class="text-end">Deposit</th>
      <th style="background: #fff; color: #206bc4;" class="text-end">Balance</th>
      {{-- <th style="background: #fff; color: #206bc4;" class="text-end">Previous Balance</th> --}}
      <th style="background: #fff; color: #206bc4;" class="text-end">Variance</th>
      <th style="background: #fff; color: #206bc4;">Remarks</th>
      <th style="background: #fff; color: #206bc4;">Reference ID</th>
      <th style="background: #fff; color: #206bc4;">Source <br/ >Docs</th>
      <th style="background: #fff; color: #206bc4;" class="text-end">VAT Input</th>
      <th style="background: #fff; color: #206bc4;" class="text-end">VAT Output</th>
      <th style="background: #fff; color: #206bc4;">Created At</th>
      <th style="background: #fff; color: #206bc4;">Action</th>
    </tr>
  </thead>
  <tbody id="entitybody">
    @forelse ($transactions as $date => $items)
      <td colspan="16" style="background-color: rgb(217, 231, 243); left: 0px; position: sticky;" class="dtfc-fixed-left">
        <div class="d-flex fw-bolder">
          <div>{{ $date }}</div>
          @if($items->first()->hasBankStatementFile())
          <a href="{{ route(userSide(). '.media-files.retrieve', $items->first()->hasBankStatementFile()->uuid) }}" id="view-bs" target="_blank" class="ms-auto">
            <i class="ti ti-file-invoice"></i>  View Bank Statement
          </a>
          @else
          <label id="upload-bs" class="ms-auto">
            <input id="input-upload-bs" type="file" style="display:none">
            <a data-id="{{ $items->first()->bank_account_id }}" data-group="{{ $items->first()->formattedDate }}" data-bs-toggle="modal" href="#uploadFile" role="button" class="text-muted" id="uploadBank">
              <i class="ti ti-upload"></i>  Upload Bank Statement
            </a>
          </label>
          @endif
          @if ($items->first()->confirmedBeb())
          <div class="mx-3">
            <a href="#" data-beb_date="{{ $items->first()->formattedDate }}" id="unconfirmed-beb" target="_blank" class="text-green" data-bs-toggle="modal" data-bs-target="#modal-unconfirm-beb">
            <i class="ti ti-circle-check"></i> Confirmed BEB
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
      </td>
      @foreach ($items as $item)
      <tr>
        <td>
          <input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="{{ $item->id }}">
        </td>
        <td><a href="#">{{ $item->code }}</a></td>
        <td>{{ $item->formattedDate }}</td>
        <td>{{ $item->desc }}</td>
        <td class="text-end">{{ format2Dec($item->withdrawal) }}</td>
        <td class="text-end">{{ format2Dec($item->deposit) }}</td>
        <td class="text-end">{{ format2Dec($item->balance) }}</td>
        {{-- <td class="text-end">{{ format2Dec($item->previousBalance) }}</td> --}}
        @php
          $cbalance = $item->previousBalance - $item->withdrawal + $item->deposit;
          $variance = $item->balance - $cbalance;
        @endphp
        <td class="text-end text-danger">{{ format2Dec($variance) }}</td>
        <td>{{ $item->remarks }}</td>
        <td>{{ $item->reference }} </td>
        @if($item->hasSourceDoc())
        <td>
          <a href="{{ route(userSide(). '.media-files.retrieve', $item->getUuidAttribute()) }}" target="_blank">View</a>
        </td>
        @else
        <td> None </td>
        @endif
        <td class="text-end">{{ format2Dec($item->vat_input) }}</td>
        <td class="text-end">{{ format2Dec($item->vat_output) }}</td>
        <td>{{ $item->created_at->diffForHumans() }}</td>
        <td>
          @can('update banktransactions')
          <span class="text-nowrap">
            <a class="me-1 edit-record" data-bs-toggle="offcanvas" href="#addBankTrans" data-id="{{ $item->vaultInCode }}">
              <i class="ti ti-edit"></i>
            </a>
            @else
            <label id="upload-bs" class="ms-auto">
              <input id="input-upload-bs" type="file" style="display:none">
              <a data-id="{{ $items->first()->bank_account_id }}" data-group="{{ $items->first()->formattedDate }}" data-bs-toggle="modal" href="#uploadFile" role="button" class="text-muted" id="uploadBank">
                <i class="ti ti-upload"></i>  Upload Bank Statement
              </a>
            </label>
            @endif
            @if ($items->first()->confirmedBeb())
            <div class="mx-3">
              <a href="#" data-beb_date="{{ $items->first()->formattedDate }}" id="unconfirmed-beb" target="_blank" class="text-green" data-bs-toggle="modal" data-bs-target="#modal-unconfirm-beb">
              <i class="ti ti-circle-check"></i> Confirmed BEB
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
        </td>
        @foreach ($items as $item)
        <tr>
          <td>
            <input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="{{ $item->id }}">
          </td>
          <td><a href="#">{{ $item->code }}</a></td>
          <td>{{ $item->formattedDate }}</td>
          <td>{{ $item->desc }}</td>
          <td class="text-end">{{ format2Dec($item->withdrawal) }}</td>
          <td class="text-end">{{ format2Dec($item->deposit) }}</td>
          <td class="text-end">{{ format2Dec($item->balance) }}</td>
          <td>{{ $item->remarks }}</td>
          <td>{{ $item->reference }} </td>
          @if($item->hasSourceDoc())
          <td>
            <a href="{{ route(userSide(). '.media-files.retrieve', $item->getUuidAttribute()) }}" target="_blank">View</a>
          </td>
          @else
          <td> None </td>
          @endif
          <td class="text-end">{{ format2Dec($item->vat_input) }}</td>
          <td class="text-end">{{ format2Dec($item->vat_output) }}</td>
          <td>{{ $item->created_at->diffForHumans() }}</td>
          <td>
            @can('update banktransactions')
            <span class="text-nowrap">
              <a class="me-1 edit-record" data-bs-toggle="offcanvas" href="#addBankTrans" data-id="{{ $item->vaultInCode }}">
                <i class="ti ti-edit"></i>
              </a>
            </span>
            @endcan
            @can('delete banktransactions')
            <a class="delete-record me-1" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route(userSide(). '.bank-transactions.destroy', $item->id)}}"><i class="ti ti-trash"></i></a></span>
            @endcan
          </td>
        </tr>
        @endforeach
      @empty
      <tr>
        <td colspan="14" class="text-center">
          @include('_partials.empty-table')
        </td>
      </tr>
      @endforelse
    </tbody>
  </table>
  <div class="px-3">
    {!! $transactions->render() !!}
  </div>
</div>
