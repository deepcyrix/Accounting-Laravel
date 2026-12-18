<div class="je-line-repeater">
  <style>
    .je-line-repeater .je-line-grid { font-size: .85rem; margin-bottom: 0; min-width: 1800px; width: max-content; table-layout: auto; }
    .je-line-repeater .je-line-grid th, .je-line-repeater .je-line-grid td { padding: .55rem .65rem; vertical-align: middle; white-space: nowrap; }
    .je-line-repeater .je-line-grid thead th { font-size: .72rem; font-weight: 600; white-space: nowrap; }
    .je-line-repeater .je-line-grid .form-control, .je-line-repeater .je-line-grid .form-select { font-size: .82rem; min-height: 32px; padding: .2rem .35rem; }
    .je-line-repeater .je-line-grid .num-input { text-align: right; font-variant-numeric: tabular-nums; }
    .je-line-repeater .je-line-grid .total-field { font-weight: 700; font-size: .9rem; background: #f8f9fa; }
    .je-line-repeater .je-line-grid tfoot td { background: #fff; }
    .je-line-repeater .je-line-grid .totals-row td { background: #f8f9fa; }
    .je-line-repeater .je-add-line { font-size: .82rem; }
    .je-line-repeater .je-shared-cell { position: relative; min-width: 150px; }
    .je-line-repeater .je-shared-cell.wide { min-width: 240px; }
    .je-line-repeater .je-shared-input { min-width: 140px; }
    .je-line-repeater .je-shared-cell.wide .je-shared-input { min-width: 220px; }
    .je-line-repeater .je-col-compact { min-width: 110px !important; width: 110px; max-width: 140px; }
    .je-line-repeater .je-col-compact .je-shared-input,
    .je-line-repeater .je-col-compact .je-shared-display { min-width: 90px; width: 100%; font-size: .8rem; }
    .je-line-repeater .je-col-qtr { min-width: 72px !important; width: 72px; max-width: 80px; }
    .je-line-repeater .je-col-qtr .je-shared-input,
    .je-line-repeater .je-col-qtr .je-shared-display { min-width: 60px; font-size: .78rem; padding-left:.25rem; padding-right:.25rem; }
    .je-line-repeater .je-col-wide-remarks { min-width: 240px !important; width: 240px; }
    .je-line-repeater .je-col-wide-remarks .je-shared-input,
    .je-line-repeater .je-col-wide-remarks .je-shared-display { min-width: 220px; width: 100%; }
    .je-line-repeater .je-shared-display { display:block; padding:.35rem .5rem; font-size:.85rem; color:#212529; font-weight:500; white-space:nowrap; min-height:34px; line-height:1.5; background:#f8f9fa; border-radius:.25rem; }
    .je-line-repeater td { position: relative; overflow: visible; }
  </style>

  @php
    $showGov = !empty($isInflowGovModel) || !empty($hasCustomer);
    $showOutflow = !empty($isOutflowModel) || !empty($hasVendor);
  @endphp

  <div class="d-flex justify-content-between align-items-center mb-2">
    <div class="je-compact-label mb-0" style="font-size:.72rem;font-weight:600;text-transform:uppercase;letter-spacing:.02em;color:#6c757d;">Journal Entry Table</div>
    <button type="button" class="btn btn-outline-primary btn-sm new-item je-add-line" id="addRow" wire:click.prevent="addrowDefault">
      <i class="ti ti-plus"></i> Add Line
    </button>
  </div>
  <div class="table-responsive">
  <table class="table table-bordered table-sm align-middle je-line-grid" id="journalRepeater">
            <thead>
      <tr>
        @if ($showOutflow)
          <th class="dtheader">Tax Date</th>
          <th class="dtheader">Counterparty</th>
          <th class="dtheader">Description</th>
          <th class="dtheader">VAT Category</th>
          <th class="dtheader">Deductibility</th>
          @if ($showProject)
            <th class="dtheader">Project Name</th>
          @endif
          <th class="dtheader">GL Account</th>
          <th class="dtheader text-right">Debit</th>
          <th class="dtheader text-right">Credit</th>
          <th class="dtheader je-col-wide-remarks">Supporting Doc</th>
          <th class="dtheader">Posting Date</th>
          <th class="dtheader je-col-wide-remarks">Remarks</th>
          <th class="dtheader je-col-compact je-col-qtr">VAT Qtr</th>
          <th class="dtheader je-col-compact je-col-qtr">ITR Qtr</th>
          <th class="dtheader je-col-compact je-col-qtr">EWT Qtr</th>
          <th class="dtheader">Receipt Date</th>
        @else
          <th class="dtheader">Tax Date</th>
          <th class="dtheader">Counterparty</th>
          <th class="dtheader">Description</th>
          @if ($showProject)
            <th class="dtheader">Project Name</th>
          @endif
          <th class="dtheader">GL Account</th>
          <th class="dtheader text-right">Debit</th>
          <th class="dtheader text-right">Credit</th>
          <th class="dtheader je-col-wide-remarks">Supporting Doc</th>
          <th class="dtheader">Posting Date</th>
          <th class="dtheader je-col-wide-remarks">Remarks</th>
          <th class="dtheader je-col-compact je-col-qtr">VAT Qtr</th>
          <th class="dtheader je-col-compact je-col-qtr">ITR Qtr</th>
          <th class="dtheader je-col-compact je-col-qtr">EWT Qtr</th>
        @endif
        <th class="dtheader text-center">Action</th>
      </tr>
    </thead>

                <tbody>
      @foreach ($itemArray as $itemIndex => $item)
        @php $rowNum = $loop->iteration; $isFirst = $loop->first; @endphp
        <tr class="je-line-row" data-row="{{ $itemIndex }}" wire:key="je-line-{{ $item['id'] ?? $item['uid'] ?? $itemIndex }}">
          @if ($showOutflow)
          <td class="je-shared-cell">
            @if ($isFirst)
              <input type="date" class="form-control je-shared-input" data-shared="tax_date" value="{{ $shared['tax_date'] ?? '' }}" autocomplete="off">
            @else
              <span class="je-shared-display" data-shared="tax_date">{{ $shared['tax_date'] ?? '—' }}</span>
            @endif
          </td>
          @if ($hasCustomer || $hasVendor || !empty($isGeneral) || (empty($hasCustomer) && empty($hasVendor)))
            <td>
              @if (!empty($isGeneral) || (empty($hasCustomer) && empty($hasVendor)))
                <div wire:ignore>
                  @php
                    $selectedParty = 'na-selected';
                    if (!empty($item['customer_id']) && $item['customer_id'] !== 'na-selected') {
                        $selectedParty = 'customer:' . $item['customer_id'];
                    } elseif (!empty($item['vendor_id']) && $item['vendor_id'] !== 'na-selected') {
                        $selectedParty = 'vendor:' . $item['vendor_id'];
                    } elseif (($item['relate_id'] ?? '') === 'na-selected' || empty($item['relate_id'])) {
                        $selectedParty = 'na-selected';
                    }
                  @endphp
                  <select class="form-select form-control itemselect" name="journal_lines[{{ $rowNum }}][relate_id]">
                    <option value="" selected disabled>Select Counterparty</option>
                    <option value="na-selected" {{ $selectedParty === 'na-selected' ? 'selected' : '' }}>(None)</option>
                    <optgroup label="Vendors">
                      @foreach ($vendor_options as $option)
                        @php $partyValue = 'vendor:' . $option['value']; @endphp
                        <option value="{{ $partyValue }}" {{ $selectedParty === $partyValue ? 'selected' : '' }}>{{ $option['label'] }}</option>
                      @endforeach
                    </optgroup>
                    <optgroup label="Customers">
                      @foreach ($customer_options as $option)
                        @php $partyValue = 'customer:' . $option['value']; @endphp
                        <option value="{{ $partyValue }}" {{ $selectedParty === $partyValue ? 'selected' : '' }}>{{ $option['label'] }}</option>
                      @endforeach
                    </optgroup>
                  </select>
                  @include('_partials.validation', [])
                </div>
              @else
                @if ($hasVendor)
                  <div wire:ignore>
                    <select class="form-select form-control itemselect" name="journal_lines[{{ $rowNum }}][relate_id]" required>
                      <option value="" selected disabled>Select Counterparty</option>
                      <option value="na-selected" {{ ($item['relate_id'] ?? '') == 'na-selected' ? 'selected' : '' }}>(None)</option>
                      @foreach ($vendor_options as $option)
                        <option value="{{ $option['value'] }}" {{ $option['value'] == ($item['relate_id'] ?? null) ? 'selected' : ( $option['value'] == ($model?->payee_id ?? $model?->vendor_id) && ($item['relate_id'] ?? null) == null ? 'selected' : '') }}>{{ $option['label'] }}</option>
                      @endforeach
                    </select>
                    @include('_partials.validation', [])
                  </div>
                @endif
                @if ($hasCustomer)
                  <div wire:ignore>
                    <select class="form-select form-control itemselect" name="journal_lines[{{ $rowNum }}][relate_id]" required>
                      <option value="" selected disabled>Select Customer</option>
                      <option value="na-selected" {{ ($item['relate_id'] ?? '') == 'na-selected' ? 'selected' : '' }}>(None)</option>
                      @foreach ($customer_options as $option)
                        <option value="{{ $option['value'] }}" {{ $option['value'] == ($item['relate_id'] ?? null) ? 'selected' : ( $option['value'] == $model?->customer_id && ($item['relate_id'] ?? null) == null ? 'selected' : '') }}>{{ $option['label'] }}</option>
                      @endforeach
                    </select>
                    @include('_partials.validation', [])
                  </div>
                @endif
              @endif
            </td>
          @endif
          <td class="je-shared-cell wide">
            @if ($isFirst)
              <input type="text" class="form-control je-shared-input" data-shared="description" value="{{ $shared['description'] ?? '' }}" placeholder="Description" autocomplete="off">
            @else
              <span class="je-shared-display" data-shared="description" title="{{ $shared['description'] ?? '' }}">{{ filled($shared['description'] ?? null) ? \Illuminate\Support\Str::limit($shared['description'], 50, '…') : '—' }}</span>
            @endif
          </td>
          <td class="je-shared-cell">
            @if ($isFirst)
              <select class="form-control form-select je-shared-input" data-shared="vat_category">
                <option value="">--</option>
                <option value="domestic_purchase_of_goods" {{ ($shared['vat_category'] ?? '') == 'domestic_purchase_of_goods' ? 'selected' : '' }}>Domestic Purchase of Goods</option>
                <option value="domestic_purchase_of_services" {{ ($shared['vat_category'] ?? '') == 'domestic_purchase_of_services' ? 'selected' : '' }}>Domestic Purchase of Services</option>
                <option value="purchases_not_qualified_for_input_vat" {{ ($shared['vat_category'] ?? '') == 'purchases_not_qualified_for_input_vat' ? 'selected' : '' }}>Purchases Not Qualified For Input VAT</option>
                <option value="importations_of_goods" {{ ($shared['vat_category'] ?? '') == 'importations_of_goods' ? 'selected' : '' }}>Importations of Goods</option>
                <option value="others" {{ ($shared['vat_category'] ?? '') == 'others' ? 'selected' : '' }}>Others</option>
                <option value="non_deductible" {{ ($shared['vat_category'] ?? '') == 'non_deductible' ? 'selected' : '' }}>Non-Deductible</option>
              </select>
            @else
              <span class="je-shared-display" data-shared="vat_category">{{ $shared['vat_category'] ?? '—' }}</span>
            @endif
          </td>
          <td class="je-shared-cell">
            @if ($isFirst)
              <select class="form-control form-select je-shared-input" data-shared="deductibility">
                <option value="">--</option>
                <option value="deductible" {{ ($shared['deductibility'] ?? '') == 'deductible' ? 'selected' : '' }}>Deductible</option>
                <option value="non_deductible" {{ ($shared['deductibility'] ?? '') == 'non_deductible' ? 'selected' : '' }}>Non-Deductible</option>
              </select>
            @else
              <span class="je-shared-display" data-shared="deductibility">{{ $shared['deductibility'] ?? '—' }}</span>
            @endif
          </td>
            @if ($showProject)
              <td class="je-shared-cell wide">
                @if ($isFirst && $editableProject)
                  <select class="form-control form-select je-shared-input" data-shared="project_id">
                    <option value="">--</option>
                    @foreach ($projectOptions as $projectId => $projectName)
                      <option value="{{ $projectId }}" {{ (string) ($shared['project_id'] ?? '') === (string) $projectId ? 'selected' : '' }}>{{ $projectName }}</option>
                    @endforeach
                  </select>
                @else
                  <span class="je-shared-display" data-shared="project_id">{{ ($projectOptions[$shared['project_id'] ?? ''] ?? null) ?? ($shared['project_id'] ? $shared['project_id'] : '—') }}</span>
                @endif
              </td>
            @endif
          <td>
            <input type="hidden" name="journal_lines[{{ $rowNum }}][particular_id]" value="{{ $item['id'] ?? '' }}">
            <div wire:ignore>
              <select class="form-select form-control itemselect" name="journal_lines[{{ $rowNum }}][account_id]" required>
                <option value="">Select Account</option>
                @foreach ($account_options as $option)
                  <option value="{{ $option['value'] }}" {{ $option['value'] == ($item['account_id'] ?? '') ? 'selected' : '' }}>{{ $option['label'] }}</option>
                @endforeach
              </select>
              @include('_partials.validation', [])
            </div>
          </td>
          <td>
            <input type="text" inputmode="decimal" name="journal_lines[{{ $rowNum }}][debit]" class="form-control debit num-input js-money" placeholder="0.00" wire:model.blur="itemArray.{{ $itemIndex }}.debit" @if(!empty($item['credit'])) readonly @endif @if(empty($item['credit'])) required @endif>
            @include('_partials.validation', [])
          </td>
          <td>
            <input type="text" inputmode="decimal" class="form-control credit num-input js-money" name="journal_lines[{{ $rowNum }}][credit]" placeholder="0.00" wire:model.blur="itemArray.{{ $itemIndex }}.credit" @if(!empty($item['debit'])) readonly @endif @if(empty($item['debit'])) required @endif>
            @include('_partials.validation', [])
          </td>
          <td class="je-shared-cell je-col-wide-remarks">
            @if ($isFirst)
              <input type="text" class="form-control je-shared-input" data-shared="supporting_document" value="{{ $shared['supporting_document'] ?? '' }}" maxlength="255">
            @else
              <span class="je-shared-display" data-shared="supporting_document" title="{{ $shared['supporting_document'] ?? '' }}">{{ filled($shared['supporting_document'] ?? null) ? \Illuminate\Support\Str::limit($shared['supporting_document'], 50, '…') : '—' }}</span>
            @endif
          </td>
          <td class="je-shared-cell">
            @if ($isFirst)
              <input type="date" class="form-control je-shared-input" data-shared="journal_date" value="{{ $shared['journal_date'] ?? '' }}" autocomplete="off">
            @else
              <span class="je-shared-display" data-shared="journal_date">{{ $shared['journal_date'] ?? '—' }}</span>
            @endif
          </td>
          <td class="je-shared-cell je-col-wide-remarks">
            @if ($isFirst)
              <input type="text" class="form-control je-shared-input" data-shared="remarks" value="{{ $shared['remarks'] ?? '' }}" maxlength="255">
            @else
              <span class="je-shared-display" data-shared="remarks" title="{{ $shared['remarks'] ?? '' }}">{{ filled($shared['remarks'] ?? null) ? \Illuminate\Support\Str::limit($shared['remarks'], 50, '…') : '—' }}</span>
            @endif
          </td>
          <td class="je-shared-cell je-col-compact je-col-qtr">
            @if ($isFirst)
              <select class="form-control form-select je-shared-input" data-shared="vat_quarter_filled">
                <option value="">--</option>
                <option value="q1" {{ ($shared['vat_quarter_filled'] ?? '') == 'q1' ? 'selected' : '' }}>Q1</option>
                <option value="q2" {{ ($shared['vat_quarter_filled'] ?? '') == 'q2' ? 'selected' : '' }}>Q2</option>
                <option value="q3" {{ ($shared['vat_quarter_filled'] ?? '') == 'q3' ? 'selected' : '' }}>Q3</option>
                <option value="q4" {{ ($shared['vat_quarter_filled'] ?? '') == 'q4' ? 'selected' : '' }}>Q4</option>
              </select>
            @else
              <span class="je-shared-display" data-shared="vat_quarter_filled">{{ strtoupper($shared['vat_quarter_filled'] ?? '') ?: '—' }}</span>
            @endif
          </td>
          <td class="je-shared-cell je-col-compact je-col-qtr">
            @if ($isFirst)
              <select class="form-control form-select je-shared-input" data-shared="itr_quarter">
                <option value="">--</option>
                <option value="q1" {{ ($shared['itr_quarter'] ?? '') == 'q1' ? 'selected' : '' }}>Q1</option>
                <option value="q2" {{ ($shared['itr_quarter'] ?? '') == 'q2' ? 'selected' : '' }}>Q2</option>
                <option value="q3" {{ ($shared['itr_quarter'] ?? '') == 'q3' ? 'selected' : '' }}>Q3</option>
                <option value="q4" {{ ($shared['itr_quarter'] ?? '') == 'q4' ? 'selected' : '' }}>Q4</option>
              </select>
            @else
              <span class="je-shared-display" data-shared="itr_quarter">{{ strtoupper($shared['itr_quarter'] ?? '') ?: '—' }}</span>
            @endif
          </td>
          <td class="je-shared-cell je-col-compact je-col-qtr">
            @if ($isFirst)
              <select class="form-control form-select je-shared-input" data-shared="ewt_quarter">
                <option value="">--</option>
                <option value="q1" {{ ($shared['ewt_quarter'] ?? '') == 'q1' ? 'selected' : '' }}>Q1</option>
                <option value="q2" {{ ($shared['ewt_quarter'] ?? '') == 'q2' ? 'selected' : '' }}>Q2</option>
                <option value="q3" {{ ($shared['ewt_quarter'] ?? '') == 'q3' ? 'selected' : '' }}>Q3</option>
                <option value="q4" {{ ($shared['ewt_quarter'] ?? '') == 'q4' ? 'selected' : '' }}>Q4</option>
              </select>
            @else
              <span class="je-shared-display" data-shared="ewt_quarter">{{ strtoupper($shared['ewt_quarter'] ?? '') ?: '—' }}</span>
            @endif
          </td>
          <td class="je-shared-cell">
            @if ($isFirst)
              <input type="date" class="form-control je-shared-input" data-shared="receipt_date" value="{{ $shared['receipt_date'] ?? '' }}" autocomplete="off">
            @else
              <span class="je-shared-display" data-shared="receipt_date">{{ $shared['receipt_date'] ?? '—' }}</span>
            @endif
          </td>
          <td class="text-center">
            @if (count($itemArray) > 2)
              <a href="#" class="btn btn-outline-danger btn-sm remove-row" wire:click.prevent="removeItem({{ $itemIndex }})" data-item_index="{{ $itemIndex }}">
                <i class="ti ti-trash"></i>
              </a>
            @endif
          </td>
          @else
          <td class="je-shared-cell">
            @if ($isFirst)
              <input type="date" class="form-control je-shared-input" data-shared="tax_date" value="{{ $shared['tax_date'] ?? '' }}" autocomplete="off">
            @else
              <span class="je-shared-display" data-shared="tax_date">{{ $shared['tax_date'] ?? '—' }}</span>
            @endif
          </td>
          @if ($hasCustomer || $hasVendor || !empty($isGeneral) || (empty($hasCustomer) && empty($hasVendor)))
            <td>
              @if (!empty($isGeneral) || (empty($hasCustomer) && empty($hasVendor)))
                <div wire:ignore>
                  @php
                    $selectedParty = 'na-selected';
                    if (!empty($item['customer_id']) && $item['customer_id'] !== 'na-selected') {
                        $selectedParty = 'customer:' . $item['customer_id'];
                    } elseif (!empty($item['vendor_id']) && $item['vendor_id'] !== 'na-selected') {
                        $selectedParty = 'vendor:' . $item['vendor_id'];
                    } elseif (($item['relate_id'] ?? '') === 'na-selected' || empty($item['relate_id'])) {
                        $selectedParty = 'na-selected';
                    }
                  @endphp
                  <select class="form-select form-control itemselect" name="journal_lines[{{ $rowNum }}][relate_id]">
                    <option value="" selected disabled>Select Counterparty</option>
                    <option value="na-selected" {{ $selectedParty === 'na-selected' ? 'selected' : '' }}>(None)</option>
                    <optgroup label="Vendors">
                      @foreach ($vendor_options as $option)
                        @php $partyValue = 'vendor:' . $option['value']; @endphp
                        <option value="{{ $partyValue }}" {{ $selectedParty === $partyValue ? 'selected' : '' }}>{{ $option['label'] }}</option>
                      @endforeach
                    </optgroup>
                    <optgroup label="Customers">
                      @foreach ($customer_options as $option)
                        @php $partyValue = 'customer:' . $option['value']; @endphp
                        <option value="{{ $partyValue }}" {{ $selectedParty === $partyValue ? 'selected' : '' }}>{{ $option['label'] }}</option>
                      @endforeach
                    </optgroup>
                  </select>
                  @include('_partials.validation', [])
                </div>
              @else
                @if ($hasVendor)
                  <div wire:ignore>
                    <select class="form-select form-control itemselect" name="journal_lines[{{ $rowNum }}][relate_id]" required>
                      <option value="" selected disabled>Select Counterparty</option>
                      <option value="na-selected" {{ ($item['relate_id'] ?? '') == 'na-selected' ? 'selected' : '' }}>(None)</option>
                      @foreach ($vendor_options as $option)
                        <option value="{{ $option['value'] }}" {{ $option['value'] == ($item['relate_id'] ?? null) ? 'selected' : ( $option['value'] == ($model?->payee_id ?? $model?->vendor_id) && ($item['relate_id'] ?? null) == null ? 'selected' : '') }}>{{ $option['label'] }}</option>
                      @endforeach
                    </select>
                    @include('_partials.validation', [])
                  </div>
                @endif
                @if ($hasCustomer)
                  <div wire:ignore>
                    <select class="form-select form-control itemselect" name="journal_lines[{{ $rowNum }}][relate_id]" required>
                      <option value="" selected disabled>Select Customer</option>
                      <option value="na-selected" {{ ($item['relate_id'] ?? '') == 'na-selected' ? 'selected' : '' }}>(None)</option>
                      @foreach ($customer_options as $option)
                        <option value="{{ $option['value'] }}" {{ $option['value'] == ($item['relate_id'] ?? null) ? 'selected' : ( $option['value'] == $model?->customer_id && ($item['relate_id'] ?? null) == null ? 'selected' : '') }}>{{ $option['label'] }}</option>
                      @endforeach
                    </select>
                    @include('_partials.validation', [])
                  </div>
                @endif
              @endif
            </td>
          @endif
          <td class="je-shared-cell wide">
            @if ($isFirst)
              <input type="text" class="form-control je-shared-input" data-shared="description" value="{{ $shared['description'] ?? '' }}" placeholder="Description" autocomplete="off">
            @else
              <span class="je-shared-display" data-shared="description" title="{{ $shared['description'] ?? '' }}">{{ filled($shared['description'] ?? null) ? \Illuminate\Support\Str::limit($shared['description'], 50, '…') : '—' }}</span>
            @endif
          </td>
            @if ($showProject)
              <td class="je-shared-cell wide">
                @if ($isFirst && $editableProject)
                  <select class="form-control form-select je-shared-input" data-shared="project_id">
                    <option value="">--</option>
                    @foreach ($projectOptions as $projectId => $projectName)
                      <option value="{{ $projectId }}" {{ (string) ($shared['project_id'] ?? '') === (string) $projectId ? 'selected' : '' }}>{{ $projectName }}</option>
                    @endforeach
                  </select>
                @else
                  <span class="je-shared-display" data-shared="project_id">{{ ($projectOptions[$shared['project_id'] ?? ''] ?? null) ?? ($shared['project_id'] ? $shared['project_id'] : '—') }}</span>
                @endif
              </td>
            @endif
          <td>
            <input type="hidden" name="journal_lines[{{ $rowNum }}][particular_id]" value="{{ $item['id'] ?? '' }}">
            <div wire:ignore>
              <select class="form-select form-control itemselect" name="journal_lines[{{ $rowNum }}][account_id]" required>
                <option value="">Select Account</option>
                @foreach ($account_options as $option)
                  <option value="{{ $option['value'] }}" {{ $option['value'] == ($item['account_id'] ?? '') ? 'selected' : '' }}>{{ $option['label'] }}</option>
                @endforeach
              </select>
              @include('_partials.validation', [])
            </div>
          </td>
          <td>
            <input type="text" inputmode="decimal" name="journal_lines[{{ $rowNum }}][debit]" class="form-control debit num-input js-money" placeholder="0.00" wire:model.blur="itemArray.{{ $itemIndex }}.debit" @if(!empty($item['credit'])) readonly @endif @if(empty($item['credit'])) required @endif>
            @include('_partials.validation', [])
          </td>
          <td>
            <input type="text" inputmode="decimal" class="form-control credit num-input js-money" name="journal_lines[{{ $rowNum }}][credit]" placeholder="0.00" wire:model.blur="itemArray.{{ $itemIndex }}.credit" @if(!empty($item['debit'])) readonly @endif @if(empty($item['debit'])) required @endif>
            @include('_partials.validation', [])
          </td>
          <td class="je-shared-cell je-col-wide-remarks">
            @if ($isFirst)
              <input type="text" class="form-control je-shared-input" data-shared="supporting_document" value="{{ $shared['supporting_document'] ?? '' }}" maxlength="255">
            @else
              <span class="je-shared-display" data-shared="supporting_document" title="{{ $shared['supporting_document'] ?? '' }}">{{ filled($shared['supporting_document'] ?? null) ? \Illuminate\Support\Str::limit($shared['supporting_document'], 50, '…') : '—' }}</span>
            @endif
          </td>
          <td class="je-shared-cell">
            @if ($isFirst)
              <input type="date" class="form-control je-shared-input" data-shared="journal_date" value="{{ $shared['journal_date'] ?? '' }}" autocomplete="off">
            @else
              <span class="je-shared-display" data-shared="journal_date">{{ $shared['journal_date'] ?? '—' }}</span>
            @endif
          </td>
          <td class="je-shared-cell je-col-wide-remarks">
            @if ($isFirst)
              <input type="text" class="form-control je-shared-input" data-shared="remarks" value="{{ $shared['remarks'] ?? '' }}" maxlength="255">
            @else
              <span class="je-shared-display" data-shared="remarks" title="{{ $shared['remarks'] ?? '' }}">{{ filled($shared['remarks'] ?? null) ? \Illuminate\Support\Str::limit($shared['remarks'], 50, '…') : '—' }}</span>
            @endif
          </td>
          <td class="je-shared-cell je-col-compact je-col-qtr">
            @if ($isFirst)
              <select class="form-control form-select je-shared-input" data-shared="vat_quarter_filled">
                <option value="">--</option>
                <option value="q1" {{ ($shared['vat_quarter_filled'] ?? '') == 'q1' ? 'selected' : '' }}>Q1</option>
                <option value="q2" {{ ($shared['vat_quarter_filled'] ?? '') == 'q2' ? 'selected' : '' }}>Q2</option>
                <option value="q3" {{ ($shared['vat_quarter_filled'] ?? '') == 'q3' ? 'selected' : '' }}>Q3</option>
                <option value="q4" {{ ($shared['vat_quarter_filled'] ?? '') == 'q4' ? 'selected' : '' }}>Q4</option>
              </select>
            @else
              <span class="je-shared-display" data-shared="vat_quarter_filled">{{ strtoupper($shared['vat_quarter_filled'] ?? '') ?: '—' }}</span>
            @endif
          </td>
          <td class="je-shared-cell je-col-compact je-col-qtr">
            @if ($isFirst)
              <select class="form-control form-select je-shared-input" data-shared="itr_quarter">
                <option value="">--</option>
                <option value="q1" {{ ($shared['itr_quarter'] ?? '') == 'q1' ? 'selected' : '' }}>Q1</option>
                <option value="q2" {{ ($shared['itr_quarter'] ?? '') == 'q2' ? 'selected' : '' }}>Q2</option>
                <option value="q3" {{ ($shared['itr_quarter'] ?? '') == 'q3' ? 'selected' : '' }}>Q3</option>
                <option value="q4" {{ ($shared['itr_quarter'] ?? '') == 'q4' ? 'selected' : '' }}>Q4</option>
              </select>
            @else
              <span class="je-shared-display" data-shared="itr_quarter">{{ strtoupper($shared['itr_quarter'] ?? '') ?: '—' }}</span>
            @endif
          </td>
          <td class="je-shared-cell je-col-compact je-col-qtr">
            @if ($isFirst)
              <select class="form-control form-select je-shared-input" data-shared="ewt_quarter">
                <option value="">--</option>
                <option value="q1" {{ ($shared['ewt_quarter'] ?? '') == 'q1' ? 'selected' : '' }}>Q1</option>
                <option value="q2" {{ ($shared['ewt_quarter'] ?? '') == 'q2' ? 'selected' : '' }}>Q2</option>
                <option value="q3" {{ ($shared['ewt_quarter'] ?? '') == 'q3' ? 'selected' : '' }}>Q3</option>
                <option value="q4" {{ ($shared['ewt_quarter'] ?? '') == 'q4' ? 'selected' : '' }}>Q4</option>
              </select>
            @else
              <span class="je-shared-display" data-shared="ewt_quarter">{{ strtoupper($shared['ewt_quarter'] ?? '') ?: '—' }}</span>
            @endif
          </td>
          <td class="text-center">
            @if (count($itemArray) > 2)
              <a href="#" class="btn btn-outline-danger btn-sm remove-row" wire:click.prevent="removeItem({{ $itemIndex }})" data-item_index="{{ $itemIndex }}">
                <i class="ti ti-trash"></i>
              </a>
            @endif
          </td>
          @endif
        </tr>
      @endforeach
    </tbody>

    <tfoot>
      <tr class="totals-row">
        @php
  $showCounterparty = $hasCustomer || $hasVendor || !empty($isGeneral) || (empty($hasCustomer) && empty($hasVendor));
  if ($showOutflow) {
    $beforeDebitCols = 1 /*Tax*/ + ($showCounterparty ? 1 : 0) + 1 /*Desc*/ + 2 /*VAT Cat, Deduct*/ + (!empty($showProject) ? 1 : 0) + 1 /*GL*/;
    $afterDebitCols = 1 /*Supporting*/ + 1 /*Posting*/ + 1 /*Remarks*/ + 3 /*Qtrs*/ + 1 /*Receipt*/ + 1 /*Action*/;
  } else {
    $beforeDebitCols = 1 /*Tax*/ + ($showCounterparty ? 1 : 0) + 1 /*Desc*/ + (!empty($showProject) ? 1 : 0) + 1 /*GL*/;
    $afterDebitCols = 1 /*Supporting*/ + 1 /*Posting*/ + 1 /*Remarks*/ + 3 /*Qtrs*/ + 1 /*Action*/;
  }
@endphp
        @if ($beforeDebitCols > 1)
          <td colspan="{{ $beforeDebitCols - 1 }}"></td>
        @endif
        <td class="text-right total-field">Total</td>
        <td>
          <input class="form-control text-right total-field num-input" id="totalDebit" name="total_debit" value="{{ number_format($total_debit, 2, '.', ',') }}" readonly>
        </td>
        <td>
          <input class="form-control text-right total-field num-input" id="totalCredit" name="total_credit" value="{{ number_format($total_credit, 2, '.', ',') }}" readonly>
        </td>
        <td colspan="{{ $afterDebitCols }}">
          <span id="je-balance-warning" class="text-danger small font-weight-bold" style="{{ $total_debit !== $total_credit ? '' : 'display:none;' }}">
            <i class="ti ti-alert-circle me-1"></i> Totals are not balanced — debit and credit must be equal.
          </span>
        </td>
      </tr>
    </tfoot>
  </table>
  </div>
</div>

@push('scripts')
  <script>
    (function() {
      function canonical(name) { return document.getElementById('je-shared-' + name); }
      function displayValue(input) {
        if (!input) return '';
        if (input.tagName === 'SELECT') {
          var opt = input.options[input.selectedIndex];
          return opt ? opt.text : input.value;
        }
        return input.value;
      }
      function syncDisplays(name) {
        var src = document.querySelector('.je-shared-input[data-shared="' + name + '"]');
        if (!src) return; // no editable input for this field; keep server-rendered label
        var text = displayValue(src);
        document.querySelectorAll('.je-shared-display[data-shared="' + name + '"]').forEach(function(el) {
          el.textContent = text || '—';
        });
      }
      function syncFromInput(name) {
        var src = document.querySelector('.je-shared-input[data-shared="' + name + '"]');
        if (!src) return;
        var c = canonical(name);
        if (c) c.value = src.value;
        syncDisplays(name);
      }
      function syncFromCanonical() {
        document.querySelectorAll('[id^="je-shared-"]').forEach(function(c) {
          var name = c.id.replace('je-shared-', '');
          var src = document.querySelector('.je-shared-input[data-shared="' + name + '"]');
          if (src && src.value !== c.value) {
            src.value = c.value;
            if (src.tagName === 'SELECT') { src.value = c.value; }
          }
          syncDisplays(name);
        });
      }

      function parseMoney(val) {
        if (val === null || val === undefined) return 0;
        var n = parseFloat(String(val).replace(/,/g, ''));
        return isNaN(n) ? 0 : n;
      }
      function formatMoney(n) {
        return Number(n || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
      }
      function recalcTotals() {
        var debit = 0, credit = 0;
        document.querySelectorAll('#journalRepeater input.debit').forEach(function(el){ debit += parseMoney(el.value); });
        document.querySelectorAll('#journalRepeater input.credit').forEach(function(el){ credit += parseMoney(el.value); });
        var d = document.getElementById('totalDebit');
        var c = document.getElementById('totalCredit');
        var balanced = Math.abs(debit - credit) < 0.005;
        if (d) { d.value = formatMoney(debit); d.style.borderColor = balanced ? '' : '#dc3545'; d.style.color = balanced ? '' : '#dc3545'; d.style.background = balanced ? '' : '#fff5f5'; }
        if (c) { c.value = formatMoney(credit); c.style.borderColor = balanced ? '' : '#dc3545'; c.style.color = balanced ? '' : '#dc3545'; c.style.background = balanced ? '' : '#fff5f5'; }
        var warn = document.getElementById('je-balance-warning');
        if (warn) warn.style.display = balanced ? 'none' : '';
      }

      function syncDebitCredit(el) {
        var row = el.closest('tr');
        if (!row) return;
        var isDebit = el.classList.contains('debit');
        var other = row.querySelector(isDebit ? 'input.credit' : 'input.debit');
        if (!other) return;
        var hasValue = parseMoney(el.value) > 0;
        if (hasValue) {
          other.value = '';
          other.readOnly = true;
          other.required = false;
        } else {
          other.readOnly = false;
          // required when other is also empty
          var otherHas = parseMoney(other.value) > 0;
          el.required = !otherHas;
          other.required = !otherHas;
        }
      }

      document.addEventListener('input', function(e) {
        if (e.target.classList && e.target.classList.contains('je-shared-input')) {
          syncFromInput(e.target.dataset.shared);
          return;
        }
        if (e.target.classList && (e.target.classList.contains('debit') || e.target.classList.contains('credit'))) {
          syncDebitCredit(e.target);
          recalcTotals();
        }
      });
      document.addEventListener('change', function(e) {
        if (e.target.classList && e.target.classList.contains('je-shared-input')) {
          syncFromInput(e.target.dataset.shared);
        }
        if (e.target.classList && (e.target.classList.contains('debit') || e.target.classList.contains('credit'))) {
          syncDebitCredit(e.target);
          recalcTotals();
        }
      });

      document.addEventListener('focus', function(e) {
        if (e.target.classList && e.target.classList.contains('js-money')) {
          var raw = parseMoney(e.target.value);
          e.target.value = raw > 0 ? String(raw) : '';
        }
      }, true);

      document.addEventListener('blur', function(e) {
        if (e.target.classList && e.target.classList.contains('js-money')) {
          var v = parseMoney(e.target.value);
          e.target.value = v > 0 ? formatMoney(v) : '';
          e.target.dispatchEvent(new Event('input', { bubbles: true }));
          syncDebitCredit(e.target);
          recalcTotals();
        }
      }, true);

      document.addEventListener('livewire:init', function() {
        if (window.Livewire && Livewire.hook) {
          Livewire.hook('morph.updated', function() {
            syncFromCanonical();
            recalcTotals();
            if (window.jQuery) { jQuery('.itemselect').select2({ dropdownAutoWidth: true }); }
          });
        }
      });
      document.addEventListener('DOMContentLoaded', function(){ syncFromCanonical(); recalcTotals(); });
      setTimeout(function(){ syncFromCanonical(); recalcTotals(); }, 300);
    })();
  </script>
@endpush

@push('scripts')
  <script>
    $('.itemselect').select2({ dropdownAutoWidth: true });
    $(document).on('click', '.new-item', function() {
      setTimeout(function() { $('.itemselect').select2({ dropdownAutoWidth: true }) }, 500)
    });
  </script>
@endpush
