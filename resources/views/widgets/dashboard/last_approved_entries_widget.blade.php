@canany([
  // Outflows
  'approver payment-requests', 
  'approver cash-advances',
  'approver project-cash-advances',
  'approver cash-vouchers',
  'approver check-vouchers',
  'approver petty-cash-vouchers',
  'approver telex-vouchers',

  // Inflows
  'approver sales-invoices',
  'approver service-invoices',
  'approver progress-billing-invoices',
])

@if ($approvables->count() > 0)
<div class="card h-100">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h3 class="card-title mb-0">Your Recent Approvals</h3>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead>
          <tr>
            <th class="dtheader text-start">Module</th>
            <th class="dtheader text-start">Code</th>
            <th class="dtheader text-start">Amount</th>
            <th class="dtheader text-center">Approved Date</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($approvables as  $entry)
            <tr>
              <!-- Module --> 
              <td>{{ $entry->module }}</td>
              <!-- Code -->
              <td>
                <a href="{{ $entry->url }}" target="_blank">
                  {{ $entry->code ?? 'N/A' }}
                </a>
              </td>
              <!-- Amount -->
              <td>
                {{ $entry->amount }}
              </td>
              <!-- Approved Date -->
              <td class="text-center">{{ $entry->approved_date }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <div class="text-center py-3">
      <a href="{{ route('account.approvedEntries') }}" class="btn btn-sm btn-outline-primary">
        View All
      </a>
    </div>
  </div>
</div>
@endif

@endcanany