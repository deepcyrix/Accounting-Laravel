<div class="tab-pane {{ request()->get('tab') === 'unreconciledTransactions' ? 'active' : '' }}" id="tab-unrecon-tranx">
  <div class="row pt-0 mt-0 ps-2">
    {{-- Bank Account Balance --}}
    <div class="col-sm-6 col-lg-2 mb-2" id="card-widget">
      <a href="#" class="card-link card card-sm border-0 p-0">
        <div class="card-body p-2">
          <div class="row align-items-center">
            <div class="col-auto">
              <span class="avatar avatar-xs fs-3 bg-primary-lt"><i class="ti ti-building-bank"></i></span>
            </div>
            <div class="col ps-1">
              <div class="subheader">Bank Running Balance</div>
              <div class="fw-bold fs-4">
                {{ format2Dec($latestRunningBalance) }}
              </div>
            </div>
          </div>
        </div>
      </a>
    </div>	
    {{-- Bank Inflows --}}
    <div class="col-sm-6 col-lg-2 mb-2" id="card-widget">
      <a href="#" class="card-link card card-sm border-0 p-0">
        <div class="card-body p-2">
          <div class="row align-items-center">
            <div class="col-auto">
              <span class="avatar avatar-xs fs-3 bg-teal-lt"><i class="ti ti-file-import"></i></span>
            </div>
            <div class="col ps-1">
              <div class="subheader">Bank Inflows</div>
              <div class="fw-bold fs-4">{{ format2Dec($bankInflowsTotal) }}</div>
            </div>
          </div>
        </div>
      </a>
    </div>	
    {{-- Bank Outflows --}}
    <div class="col-sm-6 col-lg-2 mb-2" id="card-widget">
      <a href="#" class="card-link card card-sm border-0 p-0">
        <div class="card-body p-2">
          <div class="row align-items-center">
            <div class="col-auto">
              <span class="avatar avatar-xs fs-3 bg-pink-lt"><i class="ti ti-file-export"></i></span>
            </div>
            <div class="col ps-1">
              <div class="subheader">Bank Outflows</div>
              <div class="fw-bold fs-4">{{ format2Dec($bankOutflowsTotal) }}</div>
            </div>
          </div>
        </div>
      </a>
    </div>	
  </div>
  <div class="card mb-3">
    <div class="table-responsive">
      <table class="table table-vcenter card-table text-nowrap">
        <thead>
          <tr>
            <th id="checksort-rem" class="show-default bg-white text-primary w-1">
              <input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all record">
            </th>
            <th class="show-all d-none bg-white text-primary">Bank Code</th>
            <th class="show-default bg-white text-primary">Date</th>
            <th class="show-default bg-white text-primary">Description</th>
            <th class="show-default bg-white text-primary">Reference ID</th>
            <th class="show-default text-end bg-white text-primary ">Withdrawal</th>
            <th class="show-default text-end bg-white text-primary ">Deposit</th>
            <th class="show-default text-end bg-white text-primary ">Running Balance</th>
            <th class="show-all d-none text-end bg-white text-primary">Variance</th>
            @if ($iso_code !== 'PHP')
                <th class="show-all d-none text-end bg-white text-primary ">Conversion Rate</th>
                <th class="show-all d-none text-end bg-white text-primary ">PHP Withdrawal</th>
                <th class="show-all d-none text-end bg-white text-primary ">PHP Deposit</th>
                <th class="show-all d-none text-end bg-white text-primary ">PHP Running Balance</th>
              @endif
            <th class="show-default bg-white text-primary">Remarks</th>
            {{-- <th class="show-default bg-white text-primary">Data Source</th> --}}
            <th class="show-default bg-white text-primary">Recon Status</th>
            {{-- <th class="show-all d-none text-end bg-white text-primary ">VAT Input</th>
            <th class="show-all d-none text-end bg-white text-primary ">VAT Output</th> --}}
            <th class="show-all d-none bg-white text-primary bg-white text-primary ">Source Doc</th>
            <th class="show-all d-none bg-white text-primary ">Added At</th>
            <th class="show-all d-none bg-white text-primary ">Added By</th>
            <th class="show-all d-none bg-white text-primary " class="text-end">Action</th>
          </tr>
        </thead>
        <tbody id="entitybody">
          @forelse ($transactions as $date => $items)
            @foreach ($items as $item)
              @php
                $cbalance = $item->previousBalance - $item->withdrawal + $item->deposit;
                $variance = round($item->balance - $cbalance);
              @endphp
              <tr>
                {{-- Checkbox --}}
                <td class="show-default">
                  <input class="form-check-input align-middle m-0" style="margin-right: 12px" type="checkbox" aria-label="Select row" value="{{ $item->id }}">
                </td>
                {{-- Bank Code --}}
                <td class="show-all d-none">
                  <a href="#">
                    {{ $item->code }}
                  </a>
                </td>
                {{-- Date --}}
                <td class="show-default">
                  {{-- Sep 25, 2024 --}}
                  {{ date('M d, Y', strtotime($item->date)) }}
                </td>
                {{-- Description --}}
                <td class="show-default">
                  @if ($variance != 0)
                    <i class="ti ti-alert-triangle text-danger" 
                    title="Balance variance detected" data-bs-toggle="tooltip" data-bs-placement="bottom"></i>
                  @endif
                  <a class="cursor-pointer" 
                    data-bs-toggle="modal" 
                    data-bs-target="#mdl-banktrans-info"
                    onclick="Livewire.dispatch('setTransactionDetailsFormTab', {cipher: '{{ encrypt($item->code) }}'} )"
                  >
                    {{ $item->desc }}
                  </a>
                </td>
                {{-- Reference ID --}}
                <td class="show-default">
                  {{ $item->reference }}
                </td>
                {{-- Withdrawal --}}
                <td class="show-default text-end">
                  {{ $item->withdrawal > 0 ? format2Dec($item->withdrawal) : '' }}
                </td>
                {{-- Deposit --}}
                <td class="show-default text-end">
                  {{ $item->deposit > 0 ? format2Dec($item->deposit) : '' }}
                </td>
                {{-- Running Balance --}}
                <td class="show-default text-end">
                  {{ $item->balance > 0 ? format2Dec($item->balance) : '0.00' }}
                </td>
                <!-- Variance -->
                <td class="show-all d-none text-end text-danger">
                  {{ format2Dec($variance) }}
                </td>
                @if ($iso_code !== 'PHP')
                  {{-- Conversion Rate --}}
                  <td class="show-all d-none  text-end">
                    {{ $item?->conversion_rate }}
                  </td>

                  <!-- PHP Withdrawal -->
                  <td class="show-all d-none  text-end">
                    {{ format2Dec($item->withdrawal_converted_to_php) }}
                  </td>
                  <!-- PHP Deposit -->
                  <td class="show-all d-none  text-end">
                    {{ format2Dec($item->deposit_converted_to_php) }}
                  </td>
                  <!-- PHP Running Balance -->
                  <td class="show-all d-none  text-end">
                    {{ format2Dec($item->balance_converted_to_php) }}
                  </td>
                @endif
                {{-- Remarks --}}
                <td class="show-default">
                  {!! nl2br($item->remarks) !!}
                </td>
                {{-- Data Source --}}
                {{-- <td class="show-default">
                  @php
                    if ($item->data_source == 'manual') {
                      $data_source = 'Manual Input';
                    }
                    else{
                      $data_source = 'System Generated';
                    }
                  @endphp
                  {{ $data_source }}
                </td> --}}
                {{-- Recon Status --}}
                <td class="show-default">
                  @if ($item->recon_status == 'unreconciled')
                    <a href="#" 
                    class="unrecon-entry-link text-yellow fw-500"
                    data-bs-toggle="modal" 
                    data-bs-target="#mdl-banktrans-info"
                    onclick="Livewire.dispatch('setTransactionReconDetailsTab', {cipher: '{{ encrypt($item->code) }}'} )"
                    >
                      Unreconciled
                    </a>
                  @elseif ($item->recon_status == 'reconciled')
                    <a href="#" class="recon-entry-link text-green fw-500"
                    data-bs-toggle="modal" 
                    data-bs-target="#mdl-banktrans-info"
                    onclick="Livewire.dispatch('setTransactionReconDetailsTab', {cipher: '{{ encrypt($item->code) }}'} )"
                    >
                      Reconciled
                    </a>
                  @endif
                </td>
                <!-- VAT Input -->
                {{-- <td class="show-all d-none text-end">
                  {{ $item->vat_input !== null ? format2Dec($item->vat_input) : '' }}
                </td>
                <!-- VAT Output -->
                <td class="show-all d-none  text-end">
                  {{ $item->vat_output !== null ? format2Dec($item->vat_output) : '' }}
                </td> --}}
                {{-- Source Doc --}}
                <td class="show-all d-none ">
                  @if ($item->bankStatements->count() > 0)
                    <a href="#" class="badge badge-link bg-muted-lt text-decoration-none fw-normal fs-4">	
                      <i class="ti ti-paperclip"></i>
                      {{ $item->bankStatements->count() }}
                    </a>
                  @endif
                </td>
                {{-- Added At --}}
                <td class="show-all d-none ">
                  {{-- Mar 2, 2024 02:13 AM --}}
                  {{ date('M d, Y h:i A', strtotime($item->created_at)) }}
                </td>
                {{-- Added By --}}
                <td class="show-all d-none ">
                  {{ $item->creator->full_name }}
                </td>
                {{-- Actions --}}
                <td class="show-all d-none ">
                  <span class="text-nowrap">
                    <a class="me-1 edit-record ">
                      <i class="ti ti-edit"></i>
                    </a>
                    <a class="delete-record me-1 text-hover text-decoration-none cursor-pointer" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url=""><i class="ti ti-trash"></i></a>
                    {{-- <a class="px-0 py-2 text-decoration-none cursor-pointer" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
                      <i class="ti ti-dots-vertical"></i>
                    </a> --}}
                  </span>
                </td>
              </tr>
            @endforeach
          @empty
            <tr>
              <td colspan="10" class="text-center">
                <div class="empty">
                  <div class="mb-4">
                    <img src="{{ asset('doi/assets/illustrations/No data-amico.svg') }}" height="128" alt="">
                  </div>
                  <p class="empty-title text-muted fs-3">No entries found</p>
                  <p class="empty-subtitle text-muted">
                    Set-up an Opening Balance first before adding bank transactions.
                  </p>
                  {{-- <div class="empty-action">
                    <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#mdl-openbal">
                      Record Opening Balance
                    </a>
                  </div>
                </div> --}}
              </td>
            </tr>
          @endforelse
          @if ($transactions->count() > 0)
            <tr>
              <td class="show-default"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all record"></td>
              <td class="show-all d-none"><a href="#"></a></td>
              <td class="show-default">{{ date('M d, Y', strtotime($bankAcct->opening_date)) }}</td>
              <td class="show-default">Opening Balance:</td>
              <td class="show-default"></td>
              <td class="show-default"></td>
              <td class="show-default"></td>
              <td class="show-default text-end">
                {{ $bankAcct->opening_balance !== null ? format2Dec($bankAcct->opening_balance) : '' }}
              </td>
              <td class="show-default"></td>
              <td class="show-default"></td>
              <td class="show-default"></td>
              <td class="show-all d-none text-end"></td>
              <td class="show-all d-none text-end"></td>
              <td class="show-all d-none text-end"></td>
              <td class="show-all d-none text-end"></td>
              <td class="show-all d-none">{{ date('M d, Y h:i A', strtotime($bankAcct->created_at)) }}</td>
              <td class="show-all d-none">{{ $bankAcct->creator->full_name }}</td>
              <td class="show-all d-none">
                {{-- <span class="text-nowrap">
                  <a class="me-1 edit-record ">
                    <i class="ti ti-edit"></i>
                  </a>
                  <a class="delete-record me-1 text-hover text-decoration-none cursor-pointer" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url=""><i class="ti ti-trash"></i></a>
                  <a class="px-0 py-2 text-decoration-none cursor-pointer" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
                    <i class="ti ti-dots-vertical"></i>
                  </a>
                </span> --}}
              </td>
            </tr>
          @endif
        </tbody>
      </table>
    </div>
    <div class="card-footer align-items-center py-1 bg-transparent px-3">
      {!! $transactions->appends(request()->input())->links() !!}
    </div>
  </div>
</div>