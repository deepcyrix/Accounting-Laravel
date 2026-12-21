<div>
  <div class="form-floating mb-3">
    <input id="report-date" type="text" name="{{ $name }}" class="form-control pull-right" value="{{ request()->get($name) ?? ($selected ?? date('M d, Y')) }}" />
    <label for="floating-input">As Of Date</label>
  </div>
</div>

@script
<script>
  $('input[name="{{ $name }}"]').daterangepicker({
    singleDatePicker: true,
    showDropdowns: true,
    locale: { format: 'MMM D, YYYY' }
  });
</script>
@endscript
