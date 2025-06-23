<div>
  @if ($items->isEmpty())
    <div class="row">
      <div class="col-6 fw-bold text-end"><h4>Total Amount Requested:</h4></div>
      <div class="col-6 text-end" id="budget-total-amt-double" style="border-bottom-style: double;">
        <h4>{{ decimy($budget_amt) }}</h4>
        <input type="hidden" name="total_amt_breakdown_inp" id="total_amt_breakdown_inp" value="{{ $budget_amt }}">
      </div>
    </div>
  @else
    <div class="row">
      <div class="col-5 fw-bold">Budget Item</div>
      <div class="col-5 fw-bold">Purpose</div>
      <div class="col-2 fw-bold text-end">Amount</div>
    </div>
    <hr class="m-0 mt-0">
    @foreach ($items as $item)
      <div class="row" id="liquid-breakdown">
        <div class="col-5">
          {{ $item['budget_item'] }}
        </div>
        <div class="col-5">
          SD {{ $item['purpose'] }}
        </div>
        <div class="col-2 text-end">
          {{ decimy($item['budget_amt']) }}
        </div>
      </div>
    @endforeach
    
    <hr class="m-0 mt-0">
    <div class="row">
      <div class="col-9 fw-bold text-end">Total Amount Requested:</div>
      <div class="col-3 text-end" id="budget-total-amt-double" style="border-bottom-style: double;">
        {{ decimy($budget_amt) }}
      </div>
      <input type="hidden" name="total_amt_breakdown_inp" id="total_amt_breakdown_inp" value="{{ $budget_amt }}">
    </div>
  @endif
</div>
