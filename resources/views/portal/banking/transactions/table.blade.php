<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable" id="dt-bank-trans" style="width:100%">
      <thead>
        <tr>
          <th class="w-1 dtheader dtfc-fixed-left"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all invoices"></th>
          <th class="dtheader dtfc-fixed-left">@sortablelink('code','Bank Code')</th>
          <th class="dtheader dtfc-fixed-left">@sortablelink('date','Trans Date')</th>
          <th class="dtheader dtfc-fixed-left">@sortablelink('desc','Desctription')</th>
          <th class="dtheader">Withdrawal</th>
          <th class="dtheader">Deposit</th>
          <th class="dtheader">Balance</th>
          <th class="dtheader">Remarks</th>
          <th class="dtheader">Reference ID</th>
          <th class="dtheader">Source DOCS</th>
          <th class="dtheader">VAT input</th>
          <th class="dtheader">VAT output</th>
          <th class="dtheader text-center">Created At</th>
          <th class="dtheader text-center">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($transactions as $key => $rows)
          <tr class="group group-start">
            <td colspan="14" style="background-color: rgb(217, 231, 243); left: 0px; position: sticky;">
              <div class="text-blue">
                {{ date('d-M-y', strtotime($key)) }}
              </div>
            </td>
          </tr>
        @foreach($rows as $item)
        <tr>
          <td class="dtfc-fixed-left" style="left: 0px; position: sticky;">
            <input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="{{ $item->id }}">
          </td>
          <td class="text-primary dtfc-fixed-left" style="left: 44px; position: sticky;">
            <a href="{{ route('portal.acknowledgement-receipts.show', vaultin($item->code)) }}">{{ $item->code }}</a>
          </td>
          <td class="dtfc-fixed-left" style="left: 198.172px; position: sticky;">
            {{ date('d-M-y', strtotime($item->date)) }}
          </td>
          <td class="dtfc-fixed-left" style="left: 300.766px; position: sticky;">
            {{ $item->desc }}
          </td>
          <td style="max-width: 300px;">
            {{ monefy($item->withdrawal) }}
          </td>
          <td class="text-end">
            {{ monefy($item->deposit) }}
          </td>
          <td class="text-end">
            {{ monefy($item->balance) }}
          </td>
          <td class="text-truncate" style="max-width: 150px;">
            {{ $item->remarks }}
          </td>
          <td class="text-truncate" style="max-width: 150px;">
            {{ $item->bankAccount->label }}
          </td>
          <td>
            <a href="#">{{ $item->source_doc ?? 'No File Attached' }}</a>
          </td>
          <td>
            {{ monefy($item->vat_input) }}
          </td>
          <td>
            {{ monefy($item->vat_output) }}
          </td>
          <td class="text-center">{{ $item->created_at->diffForHumans() }}</td>
          <td class="text-center">
            <span class="text-nowrap">
              <a class="me-1 edit-record" data-id="{{ vaultin($item->code) }}"  href="#addBankTrans" data-bs-toggle="offcanvas" role="button" aria-controls="offcanvasEnd"><i class="ti ti-edit"></i>
              </a>
              <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('portal.bank-transactions.destroy', $item->id) }}"><i class="ti ti-trash"></i>
              </a>
            </span>
            <a style="cursor:pointer;" class="px-0 py-2" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
              <i class="ti ti-dots-vertical"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li>
                {{-- <a class="dropdown-item" href=" {{ route('portal.bank-transactions.show', vaultin($item->code)) }}">
                  <i class="ti ti-eye me-1"></i>View Details
                </a> --}}
                <a href="javascript:void(0);" class="dropdown-item">
                  <i class="ti ti-eye me-1"></i>  View Details
                </a>
              </li>
            </ul>
          </td>
        </tr>
        @endforeach
        @empty
        <tr>
          <td colspan="13" class="text-center">
            <div class="empty">
              <div class="mb-3">
                <i class="ti ti-mood-sad icon" style="font-size: 3rem"></i>
              </div>
              <p class="empty-title">No results found</p>
              <p class="empty-subtitle text-muted">
                Try adjusting your search or filter to find what you're looking for.
              </p>
            </div>
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
    </div>
    <div class="px-3">
      {!! $transactions->render() !!}
    </div>
</div>