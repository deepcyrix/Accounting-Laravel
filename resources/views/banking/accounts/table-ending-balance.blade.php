<style>
  .table-scroll {
    position: relative;
    width:100%;
    z-index: 1;
    overflow: auto;
    max-height: 88vh;
  }
  .table-scroll table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    white-space: nowrap;
  }
  th:nth-child(1),
  td:nth-child(1) {
    position: -webkit-sticky;
    position: sticky;
    left: 0;
    z-index: 10;
    border-right: 0px solid #ccd6e6;
    color: #2487c8;
    font-weight: normal;
    background: white;
    box-shadow: rgba(17, 17, 26, 0.1) 1px 0px 5px;
    padding-right: 2em;
  }
</style>
<div class="tab-pane {{ request()->get('tab') === 'endingBalancePerMonth' ? 'active' : '' }}" >
  <form action="{{ route('portal.bank-accounts.index', request()->all()) }}" method="GET" id="yearform">
    <div class="row pt-0 mt-0 ps-2">
      <input type="hidden" name="tab" value="endingBalancePerMonth">
      {{-- Year --}}
      <div class="col-auto mb-2" id="card-widget">
        <div class="card-body p-2">
          <div class="row align-items-center">
            <div class="col-auto ps-1">
              <div class="input-group mb-2">
                <span class="input-group-text">
                  <span class="subheader">Year:</span>
                </span>
                <select id="select-year" name="year" class="form-select">
                  @for ($year = now()->year; $year >= now()->year - 10; $year--)
                    <option value="{{ $year }}" {{ request()->get('year') == $year ? 'selected' : '' }}>
                      {{ $year }}
                    </option>
                  @endfor
                </select>
              </div>
            </div>
          </div>
        </div>
      </div>
      {{-- <div class="col-auto mb-2" id="card-widget">
        <div class="card-body p-2">
          <button type="submit" id="generate-btn" class="btn btn-outline-info mb-2">
            <i class="ti ti-report icon"></i> Generate
          </button>
        </div>
      </div>	 --}}
    </div>
  </form>
  <div class="card">
    <div class="table-scroll">
      <table class="table card-table table-responsive table-vcenter text-nowrap datatable">
        <thead>
          <tr>
            <th class="dtheader">@sortablelink('label')</th>
            @foreach($endOfMonthDates as $month)
              <th class="dtheader">{{ date('F', strtotime($month)) }}</th>
            @endforeach
          </tr>
        </thead>
        <tbody id="entitybody">
          @forelse ($bankAccounts as $bankAccount)
          <tr>
            {{-- Code column --}}
            <td>
              {{-- <input class="form-check-input align-middle my-0" style="margin-right: 12px" type="checkbox" aria-label="Select row" value="{{ $bankAccount->id }}"> --}}
              <a href="{{ route(userside(). '.bank-transactions.index', encrypt($bankAccount->id)) }}">{{ $bankAccount->bank_filter }}</a>
            </td>
            @foreach($endOfMonthDates as $month)
              <td>
                {{ numReport($bankAccount->getPreviousBalanceAttribute($month)) }}
              </td>
            @endforeach
          </tr>
          @empty
          <tr>
            <td colspan="11" class="text-center">
              @include('_partials.empty-with-add')
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
      </div>
      <div class="px-3">
        {!! $bankAccounts->render() !!}
      </div>
  </div>
</div>

@push('scripts')
<script>
  function handleActivityLog(model, modelId) {
      if (typeof Livewire !== 'undefined') {
          Livewire.dispatch('showActivityLog', [model, modelId]);
      } else {
          console.error('Livewire is not loaded.');
      }
  }
</script>
<script>
  $(document).ready(function() {
    $('#select-year').on('change', function () {
      $('#yearform').submit();
    });
  });
</script>
@endpush
