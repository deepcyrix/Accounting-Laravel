@props([
  'route' => '',
  'listedStatus' => null,
  'hasVoucher' => false,
  'hasRequirementsFilter' => false,
  'requirementsFilterLabel' => null,
  'hasJournalFilter' => false,
  'hasApprover' => false,
  'hasReviewer' => false,
  'permissionModule' => null,
  'hasTaxCode' => null,
  'hasDocumentType' => false,
  'hasBankReconStatus' => false,
  'documentTypes' => [],
  'hideDateRange' => false,
  'hideListedStatus' => false,
  'hasCustomerStatus' => false,
  'hasCustomerType' => false,
  'hasDataQuality' => false,
  'dataQualityOptions' => null,
  'hasVendorSelect' => false,
  'vendorOptions' => [],
  'hasCustomerSelect' => false,
  'customerOptions' => [],
  'hasVendorDocumentType' => false,
  'vendorDocumentTypes' => [],
  'hasProjectAttachments' => false,
  'projectAttachmentOptions' => [],
  'usePeriodDateRange' => false,
  'periodDateRangeName' => 'date_range',
  'periodDateRangeLabel' => 'Date Range',
  'periodDateRangePeriods' => null,
  'periodStart' => '',
  'periodEnd' => '',
  'useAsOfDate' => false,
  'asOfDateName' => 'as_of_date',
  'asOfDateLabel' => 'As Of Date',
  'asOfDateValue' => '',
  'hasPostingStatusFilter' => false,
  'hasYearSelect' => false,
  'yearSelectName' => 'year',
  'yearSelectLabel' => 'Filter by Year',
  'yearSelectValue' => null,
])

@php
  $dataQualityOptions = $dataQualityOptions ?? [
    'missing_files' => 'Missing Contract Files',
    'duplicates' => 'Duplicates',
  ];

  $excludedParams = ['daterange', 'status', 'type', 'data_quality', 'document_type', 'vendor_id', 'customer_id', 'attachments', 'recon_status'];
  if ($hasPostingStatusFilter) {
    $excludedParams[] = 'posting_status';
  }
  if ($usePeriodDateRange) {
    $excludedParams[] = $periodDateRangeName . '_start';
    $excludedParams[] = $periodDateRangeName . '_end';
    $excludedParams[] = $periodDateRangeName;
    $excludedParams[] = 'from';
    $excludedParams[] = 'to';
  }
  if ($useAsOfDate) {
    $excludedParams[] = $asOfDateName;
  }
  if ($hasYearSelect) {
    $excludedParams[] = $yearSelectName;
  }
@endphp

<form action="{{ $route }}" method="GET">
  @csrf
    @foreach(request()->except($excludedParams) as $key => $value)
      @if(is_array($value))
        @foreach($value as $v)
          <input type="hidden" name="{{ $key }}[]" value="{{ $v }}">
        @endforeach
      @else
        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
      @endif
    @endforeach
    @if($hasYearSelect)
      @livewire('components.year-select', [
        'label_name' => $yearSelectLabel,
        'name' => $yearSelectName,
        'selected' => $yearSelectValue ?? request($yearSelectName),
        'table_type' => 'normal',
      ])
    @endif
    @if(!$hideDateRange)
      @if($useAsOfDate)
        @livewire('components.as-of-date-input', [
          'label_name' => $asOfDateLabel,
          'name' => $asOfDateName,
          'value' => $asOfDateValue,
          'table_type' => 'normal',
        ])
      @elseif($usePeriodDateRange)
        @livewire('components.period-date-range', [
          'label_name' => $periodDateRangeLabel,
          'name' => $periodDateRangeName,
          'start_date' => $periodStart,
          'end_date' => $periodEnd,
          'table_type' => 'normal',
          'periods' => $periodDateRangePeriods,
        ])
      @else
      <div class="form-floating mb-3">
        <input type="text" name="daterange" class="form-control floating-daterange" id="floating-input" autocomplete="off">
        <label for="floating-input">Date</label>
      </div>
      @endif
    @endif

    @if ($hasPostingStatusFilter)
      <div class="my-2 mb-2">
        <label class="form-label d-block">Journal Entry Status</label>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="posting_status" id="posting_status_posted" value="Posted" @checked(request('posting_status', 'Posted') === 'Posted')>
          <label class="form-check-label" for="posting_status_posted">Posted</label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="posting_status" id="posting_status_for_posting" value="For Posting" @checked(request('posting_status') === 'For Posting')>
          <label class="form-check-label" for="posting_status_for_posting">For Posting</label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="posting_status" id="posting_status_all" value="All" @checked(request('posting_status') === 'All')>
          <label class="form-check-label" for="posting_status_all">All</label>
        </div>
      </div>
    @endif
    @if(!$hideListedStatus && ($listedStatus ?? null))
      @if(is_array($listedStatus))
      <div class="my-2 mb-2">
        <label for="statusSort" class="form-label">Status</label>
        <select name="status" class="form-select" id="statusSort">
          <option value="all">All status</option>
          @if(Arr::isAssoc($listedStatus))
          @foreach ($listedStatus as $key => $value)
            <option value="{{ $key }}" @selected($key == request('status'))>{{ $value }}</option>
          @endforeach
          @else
          @foreach ($listedStatus as $status)
            <option value="{{ $status }}" @selected($status == request('status'))>{{ $status }}</option>
          @endforeach
          @endif
        </select>
      </div>
      @endif
    @endif

    @if ($hasCustomerStatus)
      <div class="my-2">
        <label for="statusFilter" class="form-label">Status</label>
        <select name="status" class="form-select" id="statusFilter">
          <option value="">All Status</option>
          <option value="active" @selected('active' == request('status'))>Active</option>
          <option value="deactivated" @selected('deactivated' == request('status'))>Inactive</option>
        </select>
      </div>
    @endif

    @if ($hasCustomerType)
      <div class="my-2">
        <label for="typeFilter" class="form-label">Type</label>
        <select name="type" class="form-select" id="typeFilter">
          <option value="">All Types</option>
          <option value="individual" @selected('individual' == request('type'))>Individual</option>
          <option value="corporate" @selected('corporate' == request('type'))>Corporate</option>
        </select>
      </div>
    @endif

    @if ($hasDataQuality)
      <div class="my-2">
        <label for="dataQualityFilter" class="form-label">Data Quality</label>
        <select name="data_quality" class="form-select" id="dataQualityFilter">
          <option value="">All</option>
          @foreach ($dataQualityOptions as $key => $label)
            <option value="{{ $key }}" @selected($key == request('data_quality'))>{{ $label }}</option>
          @endforeach
        </select>
      </div>
    @endif

    @if ($hasVendorSelect && count($vendorOptions))
      <div class="my-2">
        @livewire('task-select', [
          'name' => 'vendor_id',
          'label' => 'Vendors related to this document',
          'placeholder' => 'All Vendors',
          'searchable' => true,
          'clearable' => true,
          'options' => collect($vendorOptions)->toArray(),
          'preselected' => old('vendor_id', request('vendor_id')),
        ])
      </div>
    @endif

    @if ($hasCustomerSelect && count($customerOptions))
      <div class="my-2">
        @livewire('task-select', [
          'name' => 'customer_id',
          'label' => 'Customers related to this document',
          'placeholder' => 'All Customers',
          'searchable' => true,
          'clearable' => true,
          'options' => collect($customerOptions)->toArray(),
          'preselected' => old('customer_id', request('customer_id')),
        ])
      </div>
    @endif

    @if ($hasProjectAttachments && count($projectAttachmentOptions))
      <div class="my-2">
        @livewire('task-select', [
          'name' => 'attachments',
          'label' => 'Project Attachments',
          'placeholder' => 'Any Project Attachment',
          'searchable' => true,
          'clearable' => true,
          'multiple' => true,
          'options' => collect($projectAttachmentOptions)->toArray(),
          'preselected' => array_values((array) old('attachments', request('attachments', []))),
        ])
      </div>
    @endif

    @if ($hasDocumentType && !empty($documentTypes))
      <div class="my-2">
        <label for="documentTypeFilter" class="form-label">Document Type</label>
        <select name="document_type" class="form-select" id="documentTypeFilter">
          <option value="">All Document Types</option>
          @foreach ($documentTypes as $key => $label)
            <option value="{{ $key }}" @selected($key == request('document_type'))>{{ $label }}</option>
          @endforeach
        </select>
      </div>
    @endif

    @if ($hasVendorDocumentType && !empty($vendorDocumentTypes))
      <div class="my-2">
        <label for="vendorDocumentTypeFilter" class="form-label">Document Type</label>
        <select name="document_type" class="form-select" id="vendorDocumentTypeFilter">
          <option value="">All Document Types</option>
          @foreach ($vendorDocumentTypes as $key => $label)
            <option value="{{ $key }}" @selected($key == request('document_type'))>{{ $label }}</option>
          @endforeach
        </select>
      </div>
    @endif

    @if ($hasVoucher)
      <div class="my-2">
        <label for="voucherFilter" class="form-label">Voucher Status</label>
        <select name="has_voucher" class="form-select" id="voucherFilter">
          <option value="">All Documents</option>
          <option value="with voucher" @selected('with voucher' == request('has_voucher'))>With Voucher</option>
          <option value="without voucher" @selected('without voucher' == request('has_voucher'))>Without Voucher</option>
        </select>
      </div>
    @endif

    @if ($hasRequirementsFilter)
      @livewire('components.boolean-filter', [
        'label' => $requirementsFilterLabel ?? 'PRF Closing Requirements',
        'name' => 'requirements_satisfied',
        'field' => 'requirements_satisfied',
        'trueLabel' => 'Requirements Satisfied',
        'falseLabel' => 'Requirements Not Satisfied',
        'selected' => request('requirements_satisfied', ''),
        'table_type' => 'normal',
      ])
    @endif

    @if ($hasReviewer && isApprovalPolicyEnabledForDocType($permissionModule))
      <div class="my-2">
        <label for="approverFilter" class="form-label">Approver Status</label>
        <select name="has_approver" class="form-select" id="approverFilter">
          <option value="">All Documents</option>
          <option value="with approver" @selected('with approver' == request('has_approver'))>With Approver</option>
          <option value="without approver" @selected('without approver' == request('has_approver'))>Without Approver</option>
        </select>
      </div>
    @endif

    @if ($hasReviewer && isApprovalPolicyEnabledForDocType($permissionModule))
      <div class="my-2">
        <label for="reviewerFilter" class="form-label">Reviewer Status</label>
        <select name="has_reviewer" class="form-select" id="reviewerFilter">
          <option value="">All Documents</option>
          <option value="with reviewer" @selected('with reviewer' == request('has_reviewer'))>With Reviewer</option>
          <option value="without reviewer" @selected('without reviewer' == request('has_reviewer'))>Without Reviewer</option>
        </select>
      </div>
    @endif


    @if ($hasApprover && $permissionModule)
      @livewire('components.assignee-user-select', [
        'label_name' => 'Approver',
        'name' => 'approver_select',
        'select_id' => 'approverFilterSelect',
        'permissionModule' => $permissionModule,
        'type' => 'approver'
      ])
    @endif

    @if ($hasReviewer && $permissionModule)

      @livewire('components.assignee-user-select', [
        'label_name' => 'Reviewer',
        'name' => 'reviewer_select',
        'select_id' => 'reviewerFilterSelect',
        'permissionModule' => $permissionModule,
        'type' => 'review'
      ])
    @endif

    @if ($hasBankReconStatus)
      <div class="my-2">
        <label for="bankReconStatusFilter" class="form-label">Bank Recon Status</label>
        <select name="recon_status" class="form-select" id="bankReconStatusFilter">
          <option value="" @selected(!request()->filled('recon_status') || strcasecmp((string) request()->get('recon_status'), 'All') === 0)>All</option>
          <option value="Unreconciled" @selected(request()->get('recon_status') == 'Unreconciled')>Unreconciled</option>
          <option value="Partially Reconciled" @selected(request()->get('recon_status') == 'Partially Reconciled')>Partially Reconciled</option>
          <option value="Fully Reconciled" @selected(request()->get('recon_status') == 'Fully Reconciled')>Fully Reconciled</option>
        </select>
      </div>
    @endif

    @can('list journal-entries')
    @if ($hasJournalFilter)
      <div class="my-2">
        <label for="journalEntryFilter" class="form-label">Journal Entry Status</label>
        <select name="has_journal_entry" class="form-select" id="journalEntryFilter">
          <option value="">All Documents</option>
          <option value="with journal entry" @selected('with journal entry' == request('has_journal_entry'))>With Journal Entry</option>
          <option value="without journal entry" @selected('without journal entry' == request('has_journal_entry'))>Without Journal Entry</option>
        </select>
      </div>
    @endif
    @endcan

    @if ($hasTaxCode)
      <div class="my-2">
        <label for="taxCodeFilter" class="form-label">With Tax Code</label>
        <select name="has_tax_code" class="form-select" id="taxCodeFilter">
          <option value="">All Documents</option>
          <option value="with tax code" @selected('with tax code' == request('has_tax_code'))>With Tax Code</option>
          <option value="without tax code" @selected('without tax code' == request('has_tax_code'))>Without Tax Code</option>
        </select>
      </div>
    @endif



    <div class="mt-3">
      <button class="btn" type="reset" data-bs-dismiss="offcanvas">
          Dismiss
      </button>
      <a href="{{ $route }}" class="btn">Reset</a>
      <button class="btn btn-primary" type="submit" data-bs-dismiss="offcanvas">
          Generate
      </button>
    </div>
</form>

@if(!$usePeriodDateRange && !$useAsOfDate && !$hideDateRange)
@push('scripts')
<script type="text/javascript">
  $(function() {
    @if(emptyFlag(request()->daterange))
      momentStart = moment().subtract(3, 'months').endOf('month');
      momentEnd = moment().endOf('month');
    @else
      momentStart = moment('{{ request()->get('startdate')->format('m/d/Y') }}').format('MM/DD/YYYY hh:mm:ss');
      momentEnd = moment('{{ request()->get('enddate')->format('m/d/Y') }}').format('MM/DD/YYYY hh:mm:ss');
    @endif
    $('.floating-daterange').daterangepicker({
      ranges: {
        'Today': [moment(), moment()],
        'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
        'Last 7 Days': [moment().subtract(6, 'days'), moment()],
        'Last 30 Days': [moment().subtract(29, 'days'), moment()],
        'This Month': [moment().startOf('month'), moment().endOf('month')],
        'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
      },
      alwaysShowCalendars: true,
      startDate: moment(momentStart, "MM/DD/YYYY hh:mm:ss"),
      endDate: moment(momentEnd, "MM/DD/YYYY hh:mm:ss")
    },
    function(start, end, label) {
      // add functions here to retrieve start and end dates
    });
  });
</script>

@endpush
@endif
