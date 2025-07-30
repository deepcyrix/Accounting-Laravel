<div>
  <div class="mb-3">
    <label class="form-label required">Select Project to View</label>
    <select class="form-control project-select" name="{{ $name }}" id="select-project">
      <option disabled selected>Select Project..</option>
      @foreach ($projects as $project)
        <option value="{{ encrypt($project->code) }}"
          {{ $requestProject->code === $project->code ? 'selected' : '' }}
        >
          {{ $project->name }}
        </option>
      @endforeach
    </select>
  </div>
</div>

@script
<script>
  $(".project-select").select2({
    dropdownAutoWidth: true,
    // allowClear: true,
    width: '100%',
    placeholder: "Select Project..",
    dropdownParent: $('#filtercanvas'),
  });
</script>
@endscript
