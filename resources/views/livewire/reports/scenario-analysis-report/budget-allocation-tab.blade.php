<div class="@if ($pdfView) page-break @endif">
  <h3>Budget Allocations</h3>
  <div class="card">
    <div class="card-body">
      
      <table class="table table-hover">
        <thead>
          <tr>
            <th class="dtheader text-center">
              @if ($pdfView == false)<input type="checkbox" class="form-check-input m-0 align-middle" /> @endif
              ID
            </th>
            <th class="dtheader">Purpose</th>
            <th class="dtheader">Applicable Period</th>
            <th class="dtheader"></th>
            <th class="dtheader text-end">Full Amount</th>
            <th class="dtheader text-end">Current Valid Amount</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($periods as $period)
            @php $accordionId = 'accordion-allocation-' . $loop->index. '-'. $scenario_id; @endphp
            <tr>
              <!-- ID -->
              <td>
                @if ($pdfView)
                  <div class="text-primary">
                    {{ $period->code }}
                  </div>
                @else
                <div class="d-flex align-items-center">
                  <button class="accordion-button collapsed p-0 me-2" 
                    type="button" 
                    data-bs-toggle="collapse" 
                    data-bs-target="#{{ $accordionId }}" 
                    aria-expanded="false"
                    data-item_id="{{ $period->id }}"
                    style="width: 1.25rem; height: 1.25rem;">
                  </button>
                  <input type="checkbox" 
                    class="form-check-input m-0 align-middle me-2" 
                    wire:change="toggleAllocation({{ $period->id }}, $event.target.checked)"
                    {{ $period->pivot->included ? 'checked' : '' }}
                    />
                  <a href="{{ route('portal.budget-allocations.showPeriod', encrypt($period->code)) }}" target="_blank">
                    {{ $period->code }}
                  </a>
                </div>
                @endif
              </td>
              <!-- Purpose -->
              <td>
                {{ $period->purpose }}
              </td>
              <!-- Applicable Period -->
              <td>
                {{ date('M d Y', strtotime($period->start_date)) }} -
                {{ date('M d Y', strtotime($period->end_date)) }}
              </td>
              <!-- Blank -->
              <td></td>
              <!-- Full Amount -->
              <td class="text-end">
                {{ decimy($period->grand_total) }}
              </td>
              <!-- Current Valid Amount -->
              <td class="text-end">
                {{ decimy($period->budgetAllocations->sum('total_amt')) }}
              </td>
            </tr>

            <!-- Collapsible Row -->
            @if ($pdfView == false)
            <tr class="collapse bg-light accordion-allocation-table" id="{{ $accordionId }}">
              <td colspan="13">
                @livewire(
                  'reports.scenario-analysis-report.budget-allocation-tab.item-dropdown',[
                    'item_id' => $period->id,
                    'scenario_id' => $scenario_id,
                    'date' => $date,
                    'period' => $frequency,
                    'categories' => $categories
                  ],key('allocation-item-'.$period->id))
              </td>
            </tr>
            @endif
          @empty
            <tr>
              <td colspan="7">
                @include('_partials.empty-state')
              </td>
            </tr>
          @endforelse
        </tbody>
        <tfoot class="ar-totals-footer">
          <tr class="text-success sub-total-print single-rule">
            <td colspan="4" class="text-end">
              <strong>
                Total Included
              </strong>
            </td>
            <!-- Blank -->
            <td></td>
            <!-- Current Valid Amount -->
            <td class="text-end">
              <strong>
                {{ decimy($includedAllocations->sum('total_amt')) }}
              </strong>
            </td>
          </tr>
          <tr class="text-danger sub-total-print single-rule">
            <td colspan="4" class="text-end">
              <strong>
                Total Excluded
              </strong>
            </td>
            <!-- Blank -->
            <td></td>
            <!-- Current Valid Amount -->
            <td class="text-end">
              <strong>
                ({{ decimy($excludedAllocations->sum('total_amt')) }})
              </strong>
            </td>
          </tr>
          <tr>
            <td colspan="4" class="text-end">
              <strong>
                T o t a l
              </strong>
            </td>
            <!-- Full Amount -->
            <td class="ar-total text-end">
              <strong>
                {{ decimy($scenario->total_period_amount) }}
              </strong>
            </td>
            <!-- Current Valid Amount -->
            <td class="ar-total text-end">
              <strong>
                {{ decimy($grand_total) }}
              </strong>
            </td>
          </tr>
        </tfoot>
      </table>
      @if ($pdfView == false)
        {!! $periods->links(data: ['scrollTo' => false]) !!} 
      @endif
      
    </div>
  </div>

  @if ($pdfView)
    @foreach ($periods as $period)
      <h3>{{ $period->code }} Period Breakdown</h3>
      <div class="card">
        @livewire(
        'reports.scenario-analysis-report.budget-allocation-tab.item-dropdown',[
            'item_id' => $period->id,
            'scenario_id' => $scenario_id,
            'date' => $date,
            'period' => $frequency,
            'categories' => $categories,
            'pdfView' => $pdfView
          ],
          key('inflow-item-'.$period->id))
      </div>
      
    @endforeach
  @endif


</div>

@push('scripts')
<script>
  function handleLoadBreakdown(item_id) {
      if (typeof Livewire !== 'undefined') {
          Livewire.dispatch(`loadBreakdown.${item_id}`,  [item_id]);
      } else {
          console.error('Livewire is not loaded.');
      }
  }

  $('.accordion-allocation-table').on('show.bs.collapse', function (event) {
    // Find the button that triggered this accordion
    var button = $('button[data-bs-target="#' + $(this).attr('id') + '"]');
    
    // Get data attributes from the button
    var item_id = button.data('item_id');
    // var start_date = button.data('start_date');
    // var end_date = button.data('end_date');

    handleLoadBreakdown(item_id);

  });
</script>
@endpush
