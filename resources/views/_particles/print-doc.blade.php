<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    <div class="col-12">
      <div class="d-grid gap-2">
        <div class="mt-1">
          <div class="form-label">Print Options</div>
        </div>
        @if(isset($tgi))
        <button id="btn-toggle-images" class="btn btn-outline-primary">
          <span id="button-text">
              <i class="ti ti-eye icon"></i> Toggle Images
          </span>
        </button>
        @endif
        <button id="btn-print" class="btn btn-outline-primary">
          <span id="button-text">
            <i class="ti ti-printer icon"></i>
            Print Document
          </span>
          <div id="spinner" class="spinner-border text-white text-center" role="status" style="display: none;"></div>
        </button>
      </div>
    </div>
  </div>
</div>

@push('scripts')
@if(isset($tgi))
<script>
  $('#btn-toggle-images').on('click', function () {
    console.log('1');
    $('.item').each(function () {
        var imageLink = $(this).find('.imageLink');
        var image = $(this).find('.image');

        if (image.length && imageLink.length) {
            if (image.css('display') === 'none') {
                image.css('display', 'inline');
                imageLink.css('display', 'none');
                $('#button-text').html('<i class="ti ti-eye-off icon"></i> Hide Images');
                console.log('to hide' + imageLink);
            } else {
                image.css('display', 'none');
                imageLink.css('display', 'inline');
                $('#button-text').html('<i class="ti ti-eye icon"></i> Show Images');
                console.log('to show ' + imageLink);
            }
        }
    });
  });
</script>
@endif
@endpush
