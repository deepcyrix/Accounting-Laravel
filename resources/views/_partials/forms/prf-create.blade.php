@if($entry->creator_id == auser()->id && $entry->payment_request_id == null)
  <div class="card border-0 mb-3">
    <div class="card-body row m-1">
      <label class="form-label">Create Payment Request</label>
      <form id="create-prf-form" action="{{ route($side .'.payment-requests.create') }}" method="GET">
        @csrf
        <input type="hidden" name="caid" value="{{ $cipher }}" readonly>
        <input type="hidden" name="model_type" value="{{ isset($model_type) ? $model_type : '' }}" readonly>
        <div class="d-grid gap-2">
          <button type="submit" id="create-prf-btn" class="btn btn-primary mb-1"><i class="ti ti-plus icon"></i>New</button>
        </div>
      </form>
      {{-- <div class="hr-text mt-3 mb-3">or</div>
      <label class="form-label">Link Payment Request</label>
      <form id="create-prf-form" action="{{ route($side .'.project-cash-advances.link', $cipher) }}" method="POST">
        @csrf
        <select id="prf-select" class="form-select" name="payment_request_id">
          <option value="" disabled selected>--Select--</option>
        </select>
        <div class="d-grid gap-2 mt-2">
          <button type="submit" id="link-prf-btn" class="btn btn-primary mb-1"><i class="ti ti-plus icon"></i>Link Payment Request</button>
        </div>
      </form> --}}
    </div>
  </div>
@endif

@push('scripts')
<script>
  $("#prf-select").select2({
    placeholder: "Select Payment Request",
    dropdownAutoWidth: true,
    width: '100%'
  });
</script>
<script>
  $(document).ready(function () {
      $.ajax({
          url: route('portal.payment-requests.fetch'),
          type: 'GET',
          dataType: 'json',
          success: function (data) {
            var select = $('#prf-select');
            select.empty();
            select.append('<option value="" disabled selected>--Select--</option>');
            $.each(data, function (key, prf) {
              select.append('<option value="' + prf.id + '">' + prf.code + ': ' + prf.purpose + '</option>');
            });
          },
          error: function (xhr, status, error) {
              console.error(xhr.responseText);
          }
      });
  });
</script>
@endpush
