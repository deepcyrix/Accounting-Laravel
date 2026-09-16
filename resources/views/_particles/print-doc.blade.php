@props([
  'optionsEnable' => true
])
<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    <div class="col-12">
      <div class="d-grid gap-2">
        <div class="mt-1">
          <div class="form-label">Export to PDF</div>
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
          {{-- @if ($optionsEnable)
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
              <div>
                <small class="text-muted">toggle settings before downloading or printing.</small>
              </div>
              <button type="button" id="btn-toggle-pdf-options" class="btn btn-sm btn-outline-secondary d-flex align-items-center gap-1">
                <i class="ti ti-settings"></i>
                <span class="toggle-text">Show options</span>
              </button>
            </div>
            <div id="pdf-options-panel" class="border rounded-3 p-3 bg-white shadow-sm d-none mb-2">
              <div class="form-check form-switch mb-2">
                <input class="form-check-input" type="checkbox" id="toggle-document-stamp" checked>
                <label class="form-check-label" for="toggle-document-stamp">
                  Include Document Stamp
                </label>
              </div>
            </div>
          @endif --}}
          <a href="{{ route('portal.' . $routePrefix . '.downloadPdf', $cipher) }}" id="download-button" class="btn btn-outline-primary">
            <span id="button-text">
              <i class="ti ti-download icon"></i> Download PDF
            </span>
            <div id="btn-spinner" class="spinner-border spinner-border-sm d-none" role="status"></div>
          </a>
          <a href="{{ route('portal.' . $routePrefix . '.printPdf', $cipher) }}" id="print-button" target="_blank" class="btn btn-outline-primary">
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
<script>
  $(document).ready(function() {
    function buildUrlWithStamp(href, includeStamp) {
      var url = new URL(href, window.location.origin);
      url.searchParams.set('include_document_stamp', includeStamp ? '1' : '0');
      return url.pathname + url.search;
    }

    function updatePdfLinks(includeStamp) {
      var downloadLink = $('#download-button');
      var printLink = $('#print-button');
      if (downloadLink.length) {
        downloadLink.attr('href', buildUrlWithStamp(downloadLink.attr('href'), includeStamp));
      }
      if (printLink.length) {
        printLink.attr('href', buildUrlWithStamp(printLink.attr('href'), includeStamp));
      }
    }

    var documentStampToggle = $('#toggle-document-stamp');
    if (documentStampToggle.length) {
      updatePdfLinks(documentStampToggle.is(':checked'));
      documentStampToggle.on('change', function () {
        updatePdfLinks($(this).is(':checked'));
      });
    }

    var optionsButton = $('#btn-toggle-pdf-options');
    var optionsPanel = $('#pdf-options-panel');

    if (optionsButton.length && optionsPanel.length) {
      optionsButton.on('click', function () {
        optionsPanel.toggleClass('d-none');
        var isOpen = !optionsPanel.hasClass('d-none');
        $(this).find('.icon').toggleClass('ti-settings ti-chevron-up', isOpen);
        $(this).find('.toggle-text').text(isOpen ? 'Hide options' : 'Show options');
      });
    }
  });
</script>
@endpush
