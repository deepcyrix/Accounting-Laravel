<div>
  <!-- Loading Indicator -->
  <div class="text-center">
    <div class="text-center" wire:loading>
      <div class="spinner-grow text-blue" role="status"></div><br>
      <span>Loading..</span>
    </div>
  </div>

  <!-- Table -->
  <div class="table-responsive table-scroll" wire:loading.remove>
    <table class="table card-table table-vcenter text-nowrap datatable" data-model="allocation">
      <thead>
        <tr>
          <th class="dtheader">Account Code</th>
          <th class="dtheader">Account Name</th>
          <th class="dtheader">Debit Amount</th>
          <th class="dtheader">Credit Amount</th>
          @if ($journalEntryItems->first()?->customer)
            <th class="dtheader">Customer</th>
          @elseif ($journalEntryItems->first()?->vendor)
            <th class="dtheader">Vendor</th>
          @else
            <th class="dtheader">Counterparty</th>
          @endif
          
        </tr>
      </thead>
      <tbody>
        @forelse ($journalEntryItems as $item)
          <tr>
            <!-- Account Code -->
            <td>{{ $item->chartOfAccount->code ?? '—' }}</td>
            <!-- Account Name -->
            <td>{{ $item->chartOfAccount->label_name ?? '—' }}</td>
            <!-- Debit Amount -->
            <td>
              @if ($item->debit > 0)
                {{ format2Dec($item->debit) }}
              @else
                —
              @endif
            </td>
            <!-- Credit Amount -->
            <td>
              @if ($item->credit > 0)
                {{ format2Dec($item->credit) }}
              @else
                —
              @endif
            </td>
            <!-- Counterparty -->
            <td>
              @if ($item->customer)
                <span class="badge badge-outline text-info">
                  {{ $item->customer->entry }}
                </span>
              @elseif ($item->vendor)
                <span class="badge badge-outline text-warning">
                  {{ $item->vendor->entry }}
                </span>
              @else
                <span class="text-muted">—</span>
              @endif
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="7">
              <i class="ti ti-inbox-off me-2"></i>
              <span>No line items found for this journal entry.</span>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

@push('scripts')
@endpush
