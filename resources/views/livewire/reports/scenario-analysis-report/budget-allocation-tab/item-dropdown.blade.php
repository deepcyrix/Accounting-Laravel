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
          <th class="dtheader">Approximate Date</th>
          <th class="dtheader">Frequency</th>
          <th class="dtheader text-center">Total Amount</th>
        </tr>
      </thead>
      <tbody class="text-black">
        @foreach ($budgetAllocations as $allocation)
          <tr>
            <!-- Code -->
            <td>
              @if ($pdfView)
                {{-- Static checkbox for PDF --}}
                <input type="checkbox"
                    class="form-check-input m-0 align-middle me-2"
                    {{ $allocation->pivot->included ? 'checked' : '' }}
                    disabled
                />
                <span class="text-primary">
                  {{ $allocation->code }}
                </span>
              @else
              <input type="checkbox" 
                class="form-check-input m-0 align-middle me-2" 
                wire:change="toggleAllocation({{ $allocation->id }}, $event.target.checked)"
                {{ $allocation->pivot->included ? 'checked' : '' }}
                />
                <a href="{{ route('portal.budget-allocations.show', encrypt($allocation->code)) }}" target="_blank">
                  {{ $allocation->code }}
                </a>
              @endif
            </td>
            <!-- Approximate Date -->
            <td>
              {{ date('M d Y', strtotime($allocation->approx_date)) }}
            </td>
            <!-- Frequency -->
            <td>
              {{ ucfirst($allocation->frequency) }}
            </td>
            <!-- Total Amount -->
            <td class="text-center">
              {{ decimy($allocation->total_amt) }}
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
