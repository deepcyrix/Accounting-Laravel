<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    <form action="{{ $url }}" method="POST" enctype="multipart/form-data" id="entityUploadForm" class="needs-validation" novalidate>
      @csrf
      <div class="d-flex py-1 align-items-center">
        <div class="flex-fill">
          <div class="form-label required">{{ $entity }} Received Date</div>
          <input type="date" name="received_date" class="form-control" required />
          @error('received_date')
            <span class="invalid-feedback" role="alert">
              <strong>{{ $message }}</strong>
            </span>
          @enderror
          @include('_partials.validation', [
            'invalid' => 'select a date.'
          ])
        </div>
      </div>
      <div class="d-grid gap-2 mb-3 mt-2">
        <button id="form-submit-btn" class="btn btn-outline-primary" type="button">Mark As Received</button>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<script>
  $('#form-submit-btn').click(function() {
    document.getElementById('entityUploadForm').dispatchEvent(new Event('submit'));
  });
</script>
@endpush
