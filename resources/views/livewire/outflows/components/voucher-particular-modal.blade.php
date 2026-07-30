<div>
  <div class="text-center" wire:loading>
    <div class="spinner-grow text-blue" role="status"></div>
    <div class="mt-2">Loading particular items...</div>
  </div>

  <div wire:loading.remove>
    @if ($voucher)
      <div class="mb-4 pb-3 border-bottom">
        <div class="row">
          <div class="col-md-6">
            <small class="text-muted d-block">Voucher Code</small>
            <strong>{{ $voucher->code }}</strong>
          </div>
          <div class="col-md-6">
            <small class="text-muted d-block">Vendor</small>
            <strong>{{ $voucher->payee?->entry ?? '-' }}</strong>
          </div>
          <div class="col-md-6 mt-3">
            <small class="text-muted d-block">Voucher Date</small>
            <strong>{{ $voucher->date ? date('M d, Y', strtotime($voucher->date)) : '-' }}</strong>
          </div>
          <div class="col-md-6 mt-3">
            <small class="text-muted d-block">Voucher Amount</small>
            <strong>{{ numReport($voucher->total_amt ?? 0) }}</strong>
          </div>
        </div>
      </div>
    @endif

    <div class="table-responsive table-scroll">
      <table class="table card-table table-vcenter text-nowrap">
        <thead>
          <tr>
            <th class="dtheader">Particular</th>
            <th class="dtheader text-end">Amount</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($items as $item)
            <tr>
              <td>
                <div class="fw-semibold">{{ $item->name ?? '-' }}</div>
                @if (!empty($item->vat_type))
                  <span class="badge badge-outline text-secondary text-capitalize fw-normal fs-6">
                    {{ ucwords(str_replace('_', ' ', $item->vat_type)) }}
                  </span>
                @endif
              </td>
              <td class="text-end">{{ moneyFormat($item->amt ?? 0, false, true) }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="2" class="text-center py-4">
                @include('_partials.empty-state')
              </td>
            </tr>
          @endforelse
        </tbody>

        @if ($items->isNotEmpty())
          <tfoot>
            @if ($voucher->ewt > 0)
              <tr class="text-end" style="border-top: 2px solid #000;">
                <td class="text-end fw-bold p-2">Subtotal</td>
                <td class="p-2 fw-bold">
                  <span style="float:right;">{{ moneyFormat($voucher->total_amt, false, true) }}</span>
                </td>
              </tr>
              <tr class="text-end">
                <td class="text-end fw-bold p-2">EWT Amount</td>
                <td class="p-2">
                  <span style="float:right;">{{ moneyFormat($voucher->ewt, false, true) }}</span>
                </td>
              </tr>
            @endif
            <tr style="border-top: 3px double #000;">
              <td class="text-end fw-bold p-2">TOTAL:</th>
              <td class="p-2"><span style="float:right;">
                @if ($voucher->taxCode)
                  <strong>{{ moneyFormat($voucher->total_lewt, false, true) }}</strong></span>
                @else
                  <strong>{{ moneyFormat($voucher->total_amt, false, true) }}</strong></span>
                @endif
              </td>
            </tr>
          </tfoot>
        @endif
      </table>
    </div>
  </div>
</div>
