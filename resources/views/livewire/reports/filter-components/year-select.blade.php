<div>
  <div class="form-floating mb-3">
    <input 
      type="text"
      id="year-range" 
      class="form-control" 
      name="{{ $name }}" 
      readonly
      style="cursor: pointer;" 
      />
      <label for="daterange">Select Year</label>
  </div>
</div>

@script
<script>
  const selectedYear = "{{ $year ?? '' }}";
  $('#year-range').datepicker({
    autoclose: true,
    format: " yyyy",
    viewMode: "years",
    minViewMode: "years"
  });

  if (selectedYear) {
    $('#year-range').datepicker('setDate', new Date(selectedYear, 0));
  }
</script>
@endscript


