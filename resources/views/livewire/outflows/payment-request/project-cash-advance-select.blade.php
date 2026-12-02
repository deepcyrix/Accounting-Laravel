<div>
  <td class="col-3 trlabel ps-2">Related Project Cash Advance:</td>
  <td class="col-9 p-1">
    {{-- @if ($model)
      <input type="hidden" name="project_cash_advance_id" id="project_cash_advance_id" value="{{ $model->id }}">
      <input type="hidden" name="request_type" id="" value="pca">
      <a href="{{ route('portal.cash-advances.show', encrypt($model->code)) }}"><i class="ti ti-external-link me-1"></i>{{ $model->code }}</a>
    @else --}}
      <select class="form-control calfselect" name="project_cash_advance_id" id="pca-select">
        <option selected disabled>Select</option>
        @foreach($projectCashAdvances as $pca)
          <option id="{{ $pca->code }}" value="{{ $pca->id }}"  @seleced(old('project_cash_advance_id'))
            {{ isset($model->id) ? ($pca->id == $model->id ? 'selected' : '') : ''}} title="{{ $pca->cash_advance_entry }}">
            {{ \Illuminate\Support\Str::limit($pca->cash_advance_entry, 60) }}
          </option>
        @endforeach
      </select>
    {{-- @endif --}}
  </td>
</div>


@push('scripts')
  <script>
    document.addEventListener('livewire:init', function () {
      Livewire.on('fetch_project_details', function (index) {
        clearform();
        // $("#rtype_conf input:radio:eq(2)").prop("checked", true).trigger("click").attr('disabled', true);
        $('#requestor_readonly_span').text(index[0].requestor);
        $('#purpose_readonly_span').text(index[0].purpose);
        $('#ca_project_readonly').text(index[0].project.name);
        $('#prf-form').append('<input type="hidden" name="project_id" value="' + index[0].project.id + '">');
      });
    });
  </script>
@endpush
