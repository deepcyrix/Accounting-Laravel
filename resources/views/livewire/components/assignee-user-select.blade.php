<div>
  <div class="my-2">
    <label for="approverFilter" class="form-label">{{ $label_name }}</label>
    <select name="{{ $name }}" class="form-select" id="{{ $select_id }}">
      <option value="" selected disabled>Select User...</option>
      @foreach ($assignees as $key => $assignee)
        <option value="{{ $assignee->id }}" @selected($assignee->id == request("{$name}"))>
          {{ $assignee->full_name }}
        </option>
      @endforeach
    </select>
  </div>
</div>


@push('scripts')
  <script>
    $('#{{ $select_id }}').select2({
      width: '100%',
      dropdownParent: $('#filtercanvas'),
      placeholder: "Select User...",
      allowClear: true,
    });
  </script>
@endpush