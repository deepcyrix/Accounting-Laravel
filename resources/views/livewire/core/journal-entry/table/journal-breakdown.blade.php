<div>
  @unless ($hiddenDuringCardEdit)
    <div class="text-center" wire:loading>
      <div class="spinner-grow text-blue" role="status"></div><br>
      <span>Loading..</span>
    </div>

    <div class="table-responsive table-scroll" wire:loading.remove>
      <table class="table card-table table-vcenter text-nowrap datatable" data-model="allocation">
      <thead>
        <tr>
          <th class="dtheader">Account Code</th>
          <th class="dtheader">Account Name</th>
          <th class="dtheader">Debit Amount</th>
          <th class="dtheader">Credit Amount</th>
          @if ($hasCustomer && !$hasVendor)
            <th class="dtheader">Customer</th>
          @elseif ($hasVendor && !$hasCustomer)
            <th class="dtheader">Vendor</th>
          @else
            <th class="dtheader">Counterparty</th>
          @endif
        </tr>
      </thead>
      <tbody>
        @forelse ($journalEntryItems as $item)
          <tr wire:key="je-line-{{ $item->id }}">
            <td>{{ $item->chartOfAccount?->display_code ?: '' }}</td>
            <td title="{{ $item->chartOfAccount->label_name ?? '' }}">{{ $item->chartOfAccount?->label_name ? \Illuminate\Support\Str::limit($item->chartOfAccount->label_name, 50, '…') : '—' }}</td>
            <td class="text-end">
              @if ($item->debit > 0)
                {{ format2Dec($item->debit) }}
              @endif
            </td>
            <td class="text-end">
              @if ($item->credit > 0)
                {{ format2Dec($item->credit) }}
              @endif
            </td>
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
            <td colspan="5">
              <i class="ti ti-inbox-off me-2"></i>
              <span>No line items found for this journal entry.</span>
            </td>
          </tr>
        @endforelse
      </tbody>
      </table>
    </div>
  @endunless
</div>
