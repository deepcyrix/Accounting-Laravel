<div>
  <td class="col-3 trlabel ps-2">
    Related Cash Advance:
  </td>
  <td class="col-9 p-1">
    {{-- @if ($model && $form_type == 'create')
      <input type="hidden" name="cash_advance_id" id="cash_advance_id" value="{{ $model->id }}">
      <input type="hidden" name="request_type" id="" value="ca">
      <a href="{{ route('portal.cash-advances.show', encrypt($model->code)) }}"><i class="ti ti-external-link me-1"></i>{{ $model->code }}</a>
    @else --}}
      <select class="form-control calfselect" name="cash_advance_id" id="ca-select">
        <option selected disabled>Select</option>
        @foreach($cashAdvances as $ca)
          <option id="{{ $ca->code }}" value="{{ $ca->id }}" @selected(old('cash_advance_id'))
            {{ isset($model->id) ? ($ca->id == $model->id ? 'selected' : '') : ''}} title="{{ $ca->cash_advance_entry }}">
            {{ \Illuminate\Support\Str::limit($ca->cash_advance_entry, 60) }}
          </option>
        @endforeach
      </select>
    {{-- @endif --}}
  </td>
</div>

@push('scripts')
  {{-- @if ($model) --}}
    <script>
      document.addEventListener('livewire:init', function () {
        Livewire.on('fetch_details', function (index) {
          clearform();
          // $("#rtype_conf input:radio:eq(0)").prop("checked", true).trigger("click");
          $('#requestor_readonly_span').text(index[0].requestor);
          $('#purpose_readonly_span').text(index[0].purpose);
        });
      });
    </script>
  {{-- @endif --}}
@endpush
