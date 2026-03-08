@props([
  'route' => '',
  'listedStatus' => null,
  'hasVoucher' => false,
  'hasJournalFilter' => false,
  'hasApprover' => false,
  'hasReviewer' => false,
  'permissionModule' => null,
  'hasTaxCode' => null,
])

<form action="{{ $route }}" method="GET">
  @csrf
    @foreach(request()->except(['daterange', 'status']) as $key => $value)
      @if(is_array($value))
        @foreach($value as $v)
          <input type="hidden" name="{{ $key }}[]" value="{{ $v }}">
        @endforeach
      @else
        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
      @endif
    @endforeach
    <div class="form-floating mb-3">
      <input type="text" name="daterange" class="form-control floating-daterange" id="floating-input" autocomplete="off">
      <label for="floating-input">Date</label>
    </div>
    @if($listedStatus ?? null)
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
      <button class="btn" type="reset">
          Reset
      </button>
      <button class="btn btn-primary" type="submit" data-bs-dismiss="offcanvas">
          Generate
      </button>
    </div>
</form>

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
