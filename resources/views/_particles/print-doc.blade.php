<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    <div class="col-12">
      <div class="d-grid gap-2">
        <div class="mt-1">
          <div class="form-label">PDF Options</div>
        </div>
        @if(isset($tgi))
          @if ($tgi)
            <button id="btn-toggle-images" class="btn btn-outline-primary">
              <span id="button-text">
                  <i class="ti ti-eye icon"></i> Toggle Images
              </span>
            </button>
          @endif
        @endif
        {{-- <a href="{{ route('portal.' . $routePrefix . '.viewPdf', $cipher) }}" id="viewDoc-button" class="btn btn-primary" target="_blank">
            <i class="ti ti-file-text icon"></i> View Document
        </a> --}}
        @if (isset($routePrefix) && isset($cipher))
          <a href="{{ route('portal.' . $routePrefix . '.downloadPdf', $cipher) }}" id="download-button" class="btn btn-outline-primary">
            <span id="button-text">
              <i class="ti ti-download icon"></i> Download PDF
            </span>
            <div id="btn-spinner" class="spinner-border spinner-border-sm d-none" role="status"></div>
          </a>
          <a href="{{ route('portal.' . $routePrefix . '.printPdf', $cipher) }}" target="_blank" class="btn btn-outline-primary">
            <i class="ti ti-printer icon"></i> Print Document
          </a>
        @else
          <button id="btn-print" class="btn btn-outline-primary">
            <span id="button-text">
              <i class="ti ti-printer icon"></i>
              Print Document
            </span>
            <div id="spinner" class="spinner-border text-white text-center" role="status" style="display: none;"></div>
          </button>
        @endif
      </div>
    </div>
  </div>
</div>

@push('scripts')
@if(isset($tgi))
<script>
  $(document).ready(function() {
    $('#btn-toggle-images').off('click').on('click', function () {
      $('.item').each(function () {
          var imageLink = $(this).find('.imageLink');
          var image = $(this).find('.image');

          if (image.length && imageLink.length) {
              if (image.css('display') === 'none') {
                  image.css('display', 'inline');
                  imageLink.css('display', 'none');
                  $('#button-text').html('<i class="ti ti-eye-off icon"></i> Hide Images');
              } else {
                  image.css('display', 'none');
                  imageLink.css('display', 'inline');
                  $('#button-text').html('<i class="ti ti-eye icon"></i> Show Images');
              }
          }
      });
    });
  });
</script>
@endif
@endpush
