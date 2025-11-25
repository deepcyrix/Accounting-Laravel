<div>
  <div class="form-floating mb-3">
    <input
      type="text"
      name="{{ $name }}"
      id="daterange"
      class="form-control"
      value="{{ $selected }}"
    />
    <label for="daterange">Date Range</label>
  </div>
</div>

@push('scripts')
  <script>
    function getMaxSpanDays(period) {
      const start = moment().startOf('year');

      switch (period) {
        case 'Daily':
        case 'Weekly':
          return moment(start).add(2, 'years').diff(start, 'days');
        case 'Monthly':
        case 'Quarterly':
          return moment(start).add(5, 'years').diff(start, 'days');
        case 'Annually':
          return moment(start).add(10, 'years').diff(start, 'days');
        default:
          return moment(start).add(5, 'years').diff(start, 'days');
      }
    }

    function initRangePicker(period = 'Monthly') {
      const input = $('input[name="{{ $name }}"]');

      let defaultRange = input.val()
          ? input.val().split(' - ')
          : [moment().subtract(6, 'days').format('MM/DD/YYYY'), moment().format('MM/DD/YYYY')];

      // Build ranges passed from Livewire
      let presetRanges = @json($ranges ?? []);

      /** Convert string function calls into real moment() functions */
      for (const label in presetRanges) {
          presetRanges[label] = presetRanges[label].map(expr => eval(expr));
      }

      if (presetRanges && Object.keys(presetRanges).length > 0)
      {
        input.daterangepicker({
          startDate: moment(defaultRange[0]),
          endDate: moment(defaultRange[1]),
          maxSpan: { days: getMaxSpanDays(period) },
          ranges: presetRanges
        });
      }
      else {
        input.daterangepicker({
          startDate: moment(defaultRange[0]),
          endDate: moment(defaultRange[1]),
          maxSpan: { days: getMaxSpanDays(period) },
        });
      }
        
    }

    document.addEventListener("livewire:init", () => {
      initRangePicker("{{ $period ?? 'Monthly' }}");

      Livewire.on("initDateRangePicker", ({ period }) => {
        $('input[name="{{ $name }}"]').data('daterangepicker').remove();
        initRangePicker(period);
      });
    });
  </script>
@endpush
