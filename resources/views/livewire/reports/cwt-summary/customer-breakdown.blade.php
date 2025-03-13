<div>
  {{-- Loading Indicator --}}
    <div class="text-center">
      <div class="text-center" wire:loading>
        <div class="spinner-grow text-blue" role="status"></div><br>
        <span>Loading..</span>
      </div>
    </div>

  {{-- Table --}}
  <table class="table table-sm mb-0" wire:loading.remove>
    <thead style="background-color: #f9fbfd">
        <tr class="text-end">
            <th class="dtheader"></th>
            <th class="dtheader text-start">INVID</th>
            <th class="dtheader text-center">Project</th>
            <th class="dtheader ar-item"></th>
            <th class="dtheader">Total Tax Cert Receivables</th>
            <th class="dtheader">Total Tax Cert On-hand</th>
        </tr>
    </thead>
    <tbody class="text-primary">
      @forelse ($invoices as $invoice)
        <tr class="text-center">
          <td></td>
          <td class="text-start">
            <a href="{{ route(userSide().".{$invoice->category}-invoices.show", encrypt($invoice->code)) }}" target="_blank">
              {{ $invoice->code ?? 'N/A' }}
            </a>
          </td>
          <td class="text-center">
              {{ $invoice->project->name ?? 'N/A' }}
          </td>
          <td class="text-center"></td>
          <td class="text-end">
            @if ($invoice->total_fully_collected > 0)
              {{ numReport($invoice->ewt) }}
            @endif
          </td>
          <td class="text-end">
            @if ($invoice->total_tax_cert_on_hand > 0)
              {{ numReport($invoice->ewt) }}
            @endif
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="6">
            @include('_partials.empty-state')
          </td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>
