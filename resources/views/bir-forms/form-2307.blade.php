@extends('_layouts.'.userside())

@section('title', 'Form 2307')

@section('vendor-styles')
  @include('_partials.tables.styles.header-dark')
  <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
@endsection

@section('page-styles')
  <style>
    .filter-group { display: flex; gap: 0.5rem; align-items: center; flex-wrap: wrap; }
    .filter-group .form-select { min-width: 180px; }
    .filter-group .form-control { min-width: 220px; }
    .filter-group .daterangepicker-input { min-width: 200px; }
    .filter-group > * { margin-right: 0.75rem; margin-bottom: 0.5rem; }
    .filters-row { display: flex; gap: 0.75rem; flex-wrap: wrap; width: 100%; }
    .filters-row > * { flex: 1; min-width: 160px; }
    .sticky-check { position: sticky; left: 0; background: #fff; z-index: 3; }
    .sticky-code { position: sticky; left: 40px; background: #fff; z-index: 2; }
    .table th.sticky-check, .table th.sticky-code { z-index: 3; }
    .table td.sticky-check, .table td.sticky-code { background: #fff; }
    .table td { background: #fff; }

    /* Fixed-height table bodies so both tables keep the same size
       regardless of how many rows they currently hold. */
    .bir2307-table-scroll {
      height: var(--bir2307-table-height, 60vh);
      overflow-y: auto;
      flex-shrink: 0;
    }

    /* "To Be Generated" fills whatever height its card has. Cards in the
       same row are equal height, so this makes tb2 cover the full column
       instead of leaving empty space under a capped table. */
    .bir2307-table-scroll-fill {
      flex: 1 1 auto;
      min-height: 0;
      overflow-y: auto;
    }

    /* Sticky header rows - both tables scroll inside their own
       .table-responsive wrapper, so the header sticks to its top edge.
       Background comes from .dtheader (light/dark aware). */
    #consolidated-table thead th,
    #generated-table thead th {
      position: sticky;
      top: 0;
      z-index: 5;
    }
    /* Header cells are also horizontally sticky, so they must sit above
       the body cells that use the same columns. */
    #consolidated-table thead th.sticky-check,
    #generated-table thead th.sticky-check { left: 0; z-index: 6; }
    #consolidated-table thead th.sticky-code,
    #generated-table thead th.sticky-code { z-index: 6; }
    /* Separator so rows read as passing "under" the header. */
    #consolidated-table thead th.dtheader,
    #generated-table thead th.dtheader { box-shadow: inset 0 -1px 0 var(--bs-border-color, #dee2e6); }
    #generate2307Modal, #generate2307Modal * {
      color: #1e293b !important;
    }
    #generate2307Modal .form-control {
      background-color: #fff !important;
      border-color: #dee2e6 !important;
    }
    #generate2307Modal .btn-close { filter: none !important; }
    #generate2307Modal .btn-link { color: #206bc4 !important; }
    #generate2307Modal #btn-confirm-generate,
    #generate2307Modal #btn-confirm-generate .icon { color: #fff !important; }
    #generate2307Modal .modal-status { color: unset !important; }
    #generate2307Modal .bg-light { background-color: #f8f9fa !important; }
    #generate2307Modal .table { color: #1e293b !important; }
    #generate2307Modal .badge { color: #fff !important; }

    /* Per-form missing-data icon: keep it warning-colored despite the
       modal's blanket text-color rule above. The tooltip stays default. */
    #generate2307Modal .bir2307-missing-tip,
    #generate2307Modal .bir2307-missing-tip * {
      color: var(--tblr-warning, #f59f00) !important;
    }

    /* Accounting rule for the totals row: a single rule above the total and
       a double rule beneath it, per standard bookkeeping presentation. */
    #generate2307Modal .bir2307-total-row th,
    #generate2307Modal .bir2307-total-row td {
      font-weight: 600;
      border-top: 1px solid #1e293b !important;
      border-bottom: 3px double #1e293b !important;
      padding-top: 0.35rem;
      padding-bottom: 0.35rem;
    }
  </style>
@endsection

@section('content')
<div class="container-fluid">
  <div class="row">
    {{-- Left: Consolidated Vouchers (50%) --}}
    <div class="col-md-6">
      <div class="card h-100 d-flex flex-column">
        <div class="card-header flex-shrink-0 d-flex flex-column align-items-start gap-2">
          <h3 class="card-title mb-0">Consolidated Vouchers</h3>

          <form method="GET" action="{{ request()->url() }}" class="filter-group w-100" style="gap: 0.75rem;">
            {{-- Retain date range across submissions --}}
            <input type="hidden" name="date_range_start" value="{{ request('date_range_start', '') }}">
            <input type="hidden" name="date_range_end" value="{{ request('date_range_end', '') }}">

            {{-- Search --}}
            <livewire:components.search-input
              name="search"
              placeholder="Search code, vendor, type, ATC..."
              :value="request('search', '')"
              table_type="normal"
              class="w-auto"
              style="min-width: 250px;"
            />
            {{-- Filters --}}
            <div class="filters-row">
              @livewire('task-select', [
                'name' => 'vendor',
                'options' => $vendorOptions,
                'selected' => request('vendor', ''),
                'placeholder' => 'Vendor',
                'searchable' => true,
                'clearable' => true,
                'style' => 'min-width: 200px;',
              ])

              @livewire('task-select', [
                'name' => 'type',
                'options' => [
                  '' => ['id' => '', 'text' => 'All Types'],
                  'Cash Voucher' => ['id' => 'Cash Voucher', 'text' => 'Cash Voucher'],
                  'Check Voucher' => ['id' => 'Check Voucher', 'text' => 'Check Voucher'],
                  'Petty Cash Voucher' => ['id' => 'Petty Cash Voucher', 'text' => 'Petty Cash Voucher'],
                  'Telex Voucher' => ['id' => 'Telex Voucher', 'text' => 'Telex Voucher'],
                  'Disbursement Voucher' => ['id' => 'Disbursement Voucher', 'text' => 'Disbursement Voucher'],
                ],
                'selected' => request('type', ''),
                'placeholder' => 'Type',
                'searchable' => false,
                'clearable' => true,
                'style' => 'min-width: 160px;',
              ])

              @livewire('task-select', [
                'name' => 'atc',
                'options' => $atcOptions,
                'selected' => request('atc', ''),
                'placeholder' => 'ATC Code',
                'searchable' => true,
                'clearable' => true,
                'style' => 'min-width: 160px;',
              ])

              @livewire('components.period-date-range', [
                'label_name' => 'Date',
                'name' => 'date_range',
                'start_date' => request('date_range_start', ''),
                'end_date' => request('date_range_end', ''),
                'table_type' => 'normal',
              ])
            </div>

            {{-- Submit / Clear / Move --}}
            <div class="d-flex gap-2 align-items-center flex-wrap w-100">
              <button type="submit" class="btn btn-primary"><i class="ti ti-filter me-1"></i> Filter</button>
              <a href="{{ request()->url() }}" class="btn btn-outline-secondary">Clear</a>
              <button type="button" class="btn btn-outline-success ms-auto" id="btn-move-selected"><i class="ti ti-arrow-right me-1"></i> Move</button>
            </div>
          </form>
        </div>

        <div class="table-responsive bir2307-table-scroll">
          @include('bir-forms._partials.form-2307-table', [
            'tableId' => 'consolidated-table',
            'items' => $vouchers,
            'moved' => false,
          ])
        </div>
        <div class="px-3 py-2 flex-shrink-0" id="consolidated-pagination">
          @include('bir-forms._partials.form-2307-pagination', ['paginator' => $vouchers])
        </div>
      </div>
    </div>

    {{-- Right: Generated (50%) --}}
    <div class="col-md-6">
      <div class="card h-100 d-flex flex-column">
        <div class="card-header flex-shrink-0 d-flex justify-content-between align-items-center">
          <h3 class="card-title mb-0">To Be Generated</h3>
          <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-success" id="btn-move-back">
              <i class="ti ti-arrow-left me-1"></i> Move Back
            </button>
            @can('export', \App\Policies\BirForm2307Policy::class)
            <button type="button" class="btn btn-primary" id="btn-generate-form">
              <i class="ti ti-file-text me-1"></i> Generate Form
            </button>
            @endcan
          </div>
        </div>
        <div class="table-responsive bir2307-table-scroll-fill">
          @include('bir-forms._partials.form-2307-table', [
            'tableId' => 'generated-table',
            'items' => $movedVouchers,
            'moved' => true,
          ])
        </div>
        <div class="px-3 py-2 flex-shrink-0" id="generated-pagination">
          @include('bir-forms._partials.form-2307-pagination', ['paginator' => $movedVouchers])
        </div>
      </div>
    </div>
  </div>
</div>

{{-- No-selection notice modal --}}
@include('_partials.modals.confirm', [
  'modalId' => 'selectVoucherModal',
  'centered' => true,
  'modalTitle' => 'No vouchers selected',
  'subline' => 'Please select at least one voucher.',
  'submitBtnId' => 'select-voucher-modal-ok',
  'submitBtnLabel' => 'OK',
])

{{-- Batch generate confirmation modal --}}
@can('export', \App\Policies\BirForm2307Policy::class)
<div class="modal modal-blur fade" id="generate2307Modal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
    <div class="modal-content">
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      <div class="modal-status bg-primary"></div>
      <div class="modal-body py-4">
        <h3 class="mb-1">Generate BIR Form 2307</h3>
        <p class="text-muted small mb-3" id="generate2307-mode-hint">
          Vouchers are grouped per vendor and quarter. Each form holds a maximum of 5 ATC codes;
          groups with more ATCs are split into multiple forms.
        </p>

        <div class="mb-3" role="group" aria-label="Row grouping mode">
          <div class="btn-group w-100" role="group">
            <input type="radio" class="btn-check" name="generate2307-group-mode" id="mode-grouped" value="grouped" checked>
            <label class="btn btn-outline-primary" for="mode-grouped">
              <i class="ti ti-layout-rows me-1"></i>Grouped
            </label>

            <input type="radio" class="btn-check" name="generate2307-group-mode" id="mode-individual" value="individual">
            <label class="btn btn-outline-primary" for="mode-individual">
              <i class="ti ti-list me-1"></i>Individual
            </label>
          </div>
        </div>

        <div id="generate2307-warnings"></div>

        <div id="generate2307-forms" class="mb-3">
          <div class="text-muted">Loading preview...</div>
        </div>
      </div>
      <div class="modal-footer">
        <div class="w-100">
          <div class="row">
            <div class="col">
              <a href="#" class="btn w-100" data-bs-dismiss="modal">Cancel</a>
            </div>
            <div class="col">
              <form id="generate2307-form" method="POST" action="{{ route('portal.bir-forms.generate') }}">
                @csrf
                <input type="hidden" name="mode" id="generate2307-mode" value="grouped">
                <button type="submit" class="btn btn-primary w-100" id="btn-confirm-generate">
                  <i class="ti ti-file-text icon"></i> Generate &amp; Download ZIP
                </button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endcan
@endsection

@section('vendor-scripts')
@endsection

@section('page-scripts')
  <script>
    document.addEventListener('show.bs.modal', function (event) {
      var button = event.relatedTarget;
      if (!button) return;

      var itemId = button.getAttribute('data-item_id');
      var typeKey = button.getAttribute('data-type_key');
      if (!itemId || !typeKey) return;

      var modelClass = {
        'cash-vouchers': 'App\\Models\\Outflows\\CashVoucher',
        'check-vouchers': 'App\\Models\\Outflows\\CheckVoucher',
        'petty-cash-vouchers': 'App\\Models\\Outflows\\PettyCashVoucher',
        'telex-vouchers': 'App\\Models\\Outflows\\TelexVoucher',
        'vouchers': 'App\\Models\\Outflows\\Voucher',
      }[typeKey];

      if (!modelClass) return;

      var modalId = button.classList.contains('modal-trigger-particular') ? 'particularModal' : 'breakdownModal';
      var eventName = button.classList.contains('modal-trigger-particular') ? 'loadParticularModal' : 'loadBreakdownModal';

      if (typeof Livewire !== 'undefined') {
        Livewire.dispatch(eventName, { itemId: itemId, modelClass: modelClass });
      }
    });

    // Livewire filter event handlers for normal table - sync native form values only (no auto-submit)
    if (typeof Livewire !== 'undefined') {
      // TaskSelect (type, atc) - updates native select value
      Livewire.on('taskSelectChanged', function (payload) {
        var name = payload.name;
        var value = payload.value;
        var $form = $('form.filter-group');
        var $select = $form.find('select[name="' + name + '"]').first();

        if ($select.length) {
          $select.val(value);
        }
      });

      // SearchInput and PeriodDateRange - updates native input value
      Livewire.on('filter-changed', function (payload) {
        var name = payload.name;
        var value = payload.value;
        var $form = $('form.filter-group');

        // Update or add native input
        var $input = $form.find('input[name="' + name + '"]').first();
        if ($input.length) {
          $input.val(value);
        } else {
          $('<input>').attr({ type: 'hidden', name: name, value: value }).appendTo($form);
        }
      });
    }

    // ---- Shared selection state for both tables ----
    // selection[tableId] = array of "type_key:id" when select-all is active,
    // otherwise null and only the visible page's checked rows are used.
    var selection = {
      'consolidated-table': null,
      'generated-table': null
    };
    var currentPage = {
      'consolidated-table': {{ $vouchers->currentPage() }},
      'generated-table': {{ $movedVouchers->currentPage() }}
    };

    var TABLES = {
      'consolidated-table': {
        url: '{{ route('portal.bir-forms.consolidated') }}',
        idsUrl: '{{ route('portal.bir-forms.filtered-ids') }}',
        pageParam: 'page',
        paginationId: '#consolidated-pagination',
        extraData: function () { return $('form.filter-group').serialize(); }
      },
      'generated-table': {
        url: '{{ route('portal.bir-forms.generated') }}',
        idsUrl: '{{ route('portal.bir-forms.generated-ids') }}',
        pageParam: 'gpage',
        paginationId: '#generated-pagination',
        extraData: function () { return ''; }
      }
    };

    // Header checkbox: checks the visible page and resolves the FULL set
    // (all pages) from the server so select-all behaves the same in both tables.
    $(document).on('change', '.checkAll', function () {
      var tableId = $(this).closest('table').attr('id');
      var cfg = TABLES[tableId];
      if (!cfg) return;

      var $table = $(this).closest('table');
      $table.find('tbody input.form-check-input').prop('checked', this.checked);

      if (!this.checked) {
        selection[tableId] = null;
        updateCheckAll();
        return;
      }

      $.ajax({
        url: cfg.idsUrl,
        method: 'GET',
        data: cfg.extraData(),
        success: function (data) {
          selection[tableId] = data.ids;
          updateCheckAll();
        },
        error: function () {
          selection[tableId] = null;
          updateCheckAll();
        }
      });
    });

    // Individual row toggle keeps the full-set selection in sync
    $(document).on('change', 'tbody input.form-check-input', function () {
      var tableId = $(this).closest('table').attr('id');
      if (!selection[tableId]) {
        updateCheckAll();
        return;
      }

      var value = $(this).val();
      if (this.checked) {
        if (selection[tableId].indexOf(value) === -1) selection[tableId].push(value);
      } else {
        selection[tableId] = selection[tableId].filter(function (id) { return id !== value; });
      }

      if (selection[tableId].length === 0) {
        selection[tableId] = null;
        $('#' + tableId + ' .checkAll').prop('checked', false);
      }

      updateCheckAll();
    });

    function updateCheckAll() {
      ['consolidated-table', 'generated-table'].forEach(function (tableId) {
        var $rows = $('#' + tableId + ' tbody input.form-check-input');
        var $checked = $rows.filter(':checked');
        $('#' + tableId + ' .checkAll').prop('checked',
          $checked.length > 0 && $checked.length === $rows.length
        );
      });
    }

    // Vouchers to act on: full-set selection when select-all is active,
    // otherwise the rows checked on the visible page.
    function selectedValues(tableId) {
      if (selection[tableId]) {
        return selection[tableId].slice();
      }
      return $('#' + tableId + ' tbody input.form-check-input:checked')
        .map(function () { return $(this).val(); })
        .get();
    }

    function resetSelection(tableId) {
      selection[tableId] = null;
    }

    // One refresh implementation shared by both tables.
    function refreshTable(tableId, page) {
      var cfg = TABLES[tableId];

      if (page !== undefined && page !== null && !isNaN(page)) currentPage[tableId] = page;

      var params = {};
      params[cfg.pageParam] = currentPage[tableId];
      var extra = cfg.extraData();

      $.ajax({
        url: cfg.url,
        method: 'GET',
        data: extra ? $.param(params) + '&' + extra : $.param(params),
        success: function (data) {
          // Guard against a missing/invalid value - an undefined page would
          // otherwise be sent as "page=" on the next refresh and blow up the
          // server-side paginator.
          if (data.page !== undefined && data.page !== null && !isNaN(data.page)) {
            currentPage[tableId] = data.page;
          }
          resetSelection(tableId);
          $('#' + tableId + ' tbody').html(data.rows);
          if (data.pagination !== undefined) {
            $(cfg.paginationId).html(data.pagination);
          }
          updateCheckAll();
        },
        error: function () {
          console.error('Failed to refresh ' + tableId);
          location.reload();
        }
      });
    }

    // Pagination links load the next page via AJAX (no full reload)
    $(document).on('click', '#consolidated-pagination a, #generated-pagination a', function (event) {
      event.preventDefault();

      var tableId = $(this).closest('#consolidated-pagination').length
        ? 'consolidated-table'
        : 'generated-table';
      var cfg = TABLES[tableId];

      var pageUrl = new URL($(this).attr('href'), window.location.href);
      var page = pageUrl.searchParams.get(cfg.pageParam) || 1;

      refreshTable(tableId, page);
    });

    function refreshConsolidatedTable() {
      refreshTable('consolidated-table');
    }

    function refreshGeneratedTable() {
      refreshTable('generated-table');
    }

    // Move selected button handler - server-driven (rows + pagination refreshed from server)
    $(document).on('click', '#btn-move-selected', function () {
      var voucherValues = selectedValues('consolidated-table');

      if (voucherValues.length === 0) {
        bootstrap.Modal.getOrCreateInstance(document.getElementById('selectVoucherModal')).show();
        return;
      }

      $.ajax({
        url: '{{ route('portal.bir-forms.move') }}',
        method: 'POST',
        data: {
          voucher_ids: voucherValues,
          _token: '{{ csrf_token() }}'
        },
        success: function (response) {
          refreshGeneratedTable();
          refreshConsolidatedTable();
        },
        error: function () {
          console.error('Failed to move vouchers');
        }
      });
    });

    // Generate Form button handler - opens confirmation modal with grouped preview
    function money(value) {
      return (value || 0).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    }

    var generateModeHints = {
      grouped: 'Vouchers are grouped per vendor and quarter. Each form holds a maximum of 10 ATC codes; groups with more ATCs are split into multiple forms.',
      individual: 'Each voucher prints on its own row, grouped per vendor and quarter. Each form holds a maximum of 10 rows; groups with more vouchers are split into multiple forms.',
    };

    // Global "some vendors are missing data" alert above the preview list.
    // Built server-side by generate-preview from the same blank checks the
    // single-voucher modal uses.
    function renderMissingSummary(summary) {
      var $box = $('#generate2307-warnings');
      $box.empty();

      if (!summary || !summary.vendors_affected) return;

      var fieldList = Object.keys(summary.fields || {}).map(function (field) {
        return field + ' (' + summary.fields[field] + ')';
      }).join(', ');

      $box.html(
        '<div class="alert alert-warning" role="alert">' +
        summary.vendors_affected + ' of ' + summary.total_vendors +
        ' vendor(s) are missing information: ' + fieldList + '.' +
        ' These fields will appear blank on the generated forms.' +
        '</div>'
      );
    }

    function loadGeneratePreview(mode) {
      var $formsBox = $('#generate2307-forms');
      $formsBox.html('<div class="text-muted">Loading preview...</div>');
      $('#generate2307-mode-hint').text(generateModeHints[mode] || generateModeHints.grouped);
      $('#generate2307-mode').val(mode);

      $.ajax({
        url: '{{ route('portal.bir-forms.generate-preview') }}',
        method: 'GET',
        data: { mode: mode },
        success: function (data) {
          renderMissingSummary(data.missing_summary);
          if (!data.forms || data.forms.length === 0) {
            $formsBox.html('<div class="alert alert-warning mb-0">There are no vouchers in the To Be Generated table.</div>');
            $('#btn-confirm-generate').prop('disabled', true);
          } else {
            var showVoucherCol = data.mode === 'individual';
            var html = '';
            data.forms.forEach(function (form, index) {
              var missing = form.missing_fields || [];
              var missingIcon = missing.length
                ? ' <span class="text-warning bir2307-missing-tip" data-bs-toggle="tooltip" data-bs-placement="top"' +
                  ' title="Missing: ' + missing.join(', ') + '">' +
                  '<i class="ti ti-alert-triangle"></i></span>'
                : '';
              html += '<div class="card mb-2">';
              html += '<div class="card-header py-2 d-flex justify-content-between align-items-center">';
              html += '<strong>' + form.vendor + missingIcon + '</strong>';
              html += '<span class="badge bg-primary">' + form.quarter + ' · Form ' + (index + 1) + '</span>';
              html += '</div>';
              html += '<div class="card-body py-2">';
              html += '<div class="table-responsive"><table class="table table-sm table-bordered mb-2">';
              html += '<thead><tr>' + (showVoucherCol ? '<th>Voucher</th>' : '') + '<th>ATC</th><th>Description</th><th class="text-end">Amount</th><th class="text-end">Tax</th></tr></thead><tbody>';
              form.atcs.forEach(function (atc) {
                html += '<tr>';
                if (showVoucherCol) {
                  html += '<td>' + (atc.voucher_code || '') + '</td>';
                }
                html += '<td>' + atc.code + '</td><td>' + (atc.description || '') + '</td>';
                html += '<td class="text-end">' + money(atc.amount) + '</td>';
                html += '<td class="text-end">' + money(atc.tax) + '</td></tr>';
              });
              html += '</tbody>';
              // Totals come from the server, which accumulates them from the
              // same values it renders per ATC line, so they always agree.
              html += '<tfoot><tr class="bir2307-total-row">';
              html += '<td' + (showVoucherCol ? ' colspan="2"' : '') + '></td><td class="text-end">Total</td>';
              html += '<td class="text-end">' + money(form.total_amount) + '</td>';
              html += '<td class="text-end">' + money(form.total_tax) + '</td>';
              html += '</tr></tfoot>';
              html += '</table></div>';
              html += '<div class="small text-muted mb-2">' + form.voucher_count + ' voucher(s)</div>';

              // Per-form signatories. Form 1 is the template; later forms
              // mirror it until the user edits their fields.
              var syncNote = index === 0
                ? '<div class="form-hint small text-muted mb-2">Other forms mirror these values until customized.</div>'
                : '<div class="form-hint small text-muted mb-2">Mirrors Form 1 — edit any field to customize this form.</div>';
              var repFields = [
                { name: 'payee_representative', label: 'Payee Representative Name', required: true },
                { name: 'payee_title', label: 'Payee Representative Title', required: false },
                { name: 'payor_representative', label: 'Payor Representative Name', required: true },
                { name: 'payor_title', label: 'Payor Representative Title', required: false },
              ];
              html += '<div class="border rounded p-2 bg-light">';
              html += '<div class="fw-bold small mb-2"><i class="ti ti-signature me-1"></i>Representatives' +
                (index === 0 ? '' : ' <button type="button" class="btn btn-sm btn-link p-0 ms-1 sync-from-first" data-form-index="' + index + '">reset to Form 1</button>') +
                '</div>';
              html += syncNote;
              html += '<div class="row g-2">';
              repFields.forEach(function (field) {
                var inputId = 'rep_' + field.name + '_' + index;
                html += '<div class="col-md-6">';
                html += '<label class="form-label small' + (field.required ? ' required' : '') + '" for="' + inputId + '">' + field.label + '</label>';
                html += '<input type="text" id="' + inputId + '"' +
                  ' name="signatories[' + index + '][' + field.name + ']"' +
                  ' data-field="' + field.name + '" data-form-index="' + index + '"' +
                  ' class="form-control form-control-sm rep-input"' +
                  ' maxlength="100" form="generate2307-form"' +
                  (field.required ? ' required' : '') + '>';
                html += '</div>';
              });
              html += '</div></div>';

              html += '</div></div>';
            });
            $formsBox.html(html);
            // Dynamically injected icons miss the auto-init pass, so create
            // their tooltips here (normal styling, zero delay for a snappy
            // reaction on hover).
            $formsBox.find('[data-bs-toggle="tooltip"]').each(function () {
              new bootstrap.Tooltip(this, {
                delay: { show: 0, hide: 0 },
              });
            });
            bindRepMirror();
            $('#btn-confirm-generate').prop('disabled', false);
          }
        },
        error: function () {
          alert('Failed to load generation preview. Please try again.');
        }
      });
    }

    $(document).on('click', '#btn-generate-form', function () {
      var mode = $('input[name="generate2307-group-mode"]:checked').val() || 'grouped';
      new bootstrap.Modal(document.getElementById('generate2307Modal')).show();
      loadGeneratePreview(mode);
    });

    // Flipping Grouped/Individual re-renders the preview in place
    $(document).on('change', 'input[name="generate2307-group-mode"]', function () {
      loadGeneratePreview(this.value);
    });

    // Per-form representative mirroring: forms 2+ follow Form 1 until edited
    function bindRepMirror() {
      // Seed later forms from Form 1
      $('#generate2307-forms .rep-input').each(function () {
        var field = $(this).data('field');
        var index = $(this).data('form-index');
        if (index > 0) {
          var master = $('#generate2307-forms .rep-input[data-form-index="0"][data-field="' + field + '"]').val();
          $(this).val(master || '');
        }
      });
    }

    $(document).on('input', '#generate2307-forms .rep-input[data-form-index="0"]', function () {
      var field = $(this).data('field');
      var value = $(this).val();
      $('#generate2307-forms .rep-input').each(function () {
        if ($(this).data('field') === field && $(this).data('form-index') > 0 && !$(this).data('customized')) {
          $(this).val(value);
        }
      });
    });

    // Editing a later form's field stops it from mirroring Form 1
    $(document).on('input', '#generate2307-forms .rep-input:not([data-form-index="0"])', function () {
      $(this).data('customized', true);
    });

    // "reset to Form 1" re-syncs that form's fields
    $(document).on('click', '#generate2307-forms .sync-from-first', function () {
      var index = $(this).data('form-index');
      $('#generate2307-forms .rep-input').each(function () {
        if ($(this).data('form-index') === index) {
          var master = $('#generate2307-forms .rep-input[data-form-index="0"][data-field="' + $(this).data('field') + '"]').val();
          $(this).val(master || '');
          $(this).removeData('customized');
        }
      });
    });

    // Move Back button handler - moves selected from Generated back to Consolidated
    $(document).on('click', '#btn-move-back', function () {
      var voucherValues = selectedValues('generated-table');

      if (voucherValues.length === 0) {
        bootstrap.Modal.getOrCreateInstance(document.getElementById('selectVoucherModal')).show();
        return;
      }

      // Server-driven: session updated server-side, both tables refreshed from server
      $.ajax({
        url: '{{ route('portal.bir-forms.move-back') }}',
        method: 'POST',
        data: {
          voucher_ids: voucherValues,
          _token: '{{ csrf_token() }}'
        },
        success: function (response) {
          refreshGeneratedTable();
          refreshConsolidatedTable();
        },
        error: function () {
          console.error('Failed to move back vouchers');
        }
      });
    });
  </script>
@endsection
