<div>
  <!-- Loading Indicator -->
  @if ($pdfView == false)
    <div class="text-center">
      <div class="text-center" wire:loading>
        <div class="spinner-grow text-blue" role="status"></div><br>
        <span>Loading..</span>
      </div>
    </div>
  @endif
  

  <!-- Table -->
  <div class="table-reponsive table-scroll" @if($pdfView == false ) wire:loading.remove @endif>
    <table class="table table-hover mb-2">
      <thead>
        <tr>
          <th class="dtheader">Code</th>
          <th class="dtheader">Expected Date</th>
          <th class="dtheader">Frequency</th>
          <th class="dtheader text-center">Expected Amount</th>
        </tr>
      </thead>
      <tbody class="text-black text-center">
        @foreach ($otherInflows as $inflow)
          <tr>
            <!-- Code -->
            <td>
              @if ($pdfView)
                {{-- Static checkbox for PDF --}}
                <input type="checkbox"
                    class="form-check-input m-0 align-middle me-2"
                    {{ $inflow->pivot->included ? 'checked' : '' }}
                    disabled
                />
                <span class="text-primary">
                  {{ $inflow->code }}
                </span>
              @else
                <input type="checkbox" 
                class="form-check-input m-0 align-middle me-2" 
                wire:change="toggleInflow({{ $inflow->id }}, $event.target.checked)"
                {{ $inflow->pivot->included ? 'checked' : '' }}
                />
                <a href="{{ route('portal.other-inflows.show', encrypt($inflow->code)) }}" target="_blank">
                  {{ $inflow->code }}
                </a>
              @endif
            </td>
            <!-- Expected Date -->
            <td>
              {{ date('M d Y', strtotime($inflow->expected_date)) }}
            </td>
            <!-- Frequency -->
            <td>
              {{ ucfirst($inflow->frequency) }}
            </td>
            <!-- Expected Amount -->
            <td class="text-center">
              {{ decimy($inflow->total_expected_amt) }}
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
