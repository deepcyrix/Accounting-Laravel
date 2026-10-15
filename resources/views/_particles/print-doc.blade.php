@props([
  'optionsEnable' => true,
  'documentType' => null,
  'showBir2307' => false
])
@php
  $stampPreselected = $documentType
    ? documentStampPreselected($documentType)
    : true;
  $stampTemplate = $documentType
    ? documentStampTemplate($documentType)
    : array_fill_keys(stampConfigKeys(), true);
  $isAcknowledgment = $documentType === 'acknowledgment-receipts';
@endphp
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
          @if ($optionsEnable && $documentType)
            {{-- The switch is the user intent and always starts on. The org's PDF
                 Settings card is a template that only pre-fills the field
                 checkboxes below; it no longer governs the switch itself. --}}
            <div class="form-check form-switch mb-2">
              <input type="checkbox" class="form-check-input" id="toggle-document-stamp" @checked($stampPreselected)>
              <label class="form-check-label" for="toggle-document-stamp">
                Include Document Stamp
              </label>
            </div>
            <div id="stamp-fields" class="ps-4 mb-2">
              <div class="form-check form-check-inline">
                <input class="form-check-input stamp-field" type="checkbox" data-stamp-field="preparer" id="stamp-preparer" @checked($stampTemplate['preparer'])>
                <label class="form-check-label" for="stamp-preparer">Prepared by</label>
              </div>
              @unless ($isAcknowledgment)
                <div class="form-check form-check-inline">
                  <input class="form-check-input stamp-field" type="checkbox" data-stamp-field="reviewer" id="stamp-reviewer" @checked($stampTemplate['reviewer'])>
                  <label class="form-check-label" for="stamp-reviewer">Reviewed by</label>
                </div>
              @endunless
              @unless ($isAcknowledgment)
                <div class="form-check form-check-inline">
                  <input class="form-check-input stamp-field" type="checkbox" data-stamp-field="approver" id="stamp-approver" @checked($stampTemplate['approver'])>
                  <label class="form-check-label" for="stamp-approver">Approved by</label>
                </div>
              @endunless
              @if ($isAcknowledgment)
                <div class="form-check form-check-inline">
                  <input class="form-check-input stamp-field" type="checkbox" data-stamp-field="receiver" id="stamp-receiver" @checked($stampTemplate['receiver'])>
                  <label class="form-check-label" for="stamp-receiver">Received by</label>
                </div>
              @endif
            </div>
          @endif
          <a href="{{ route('portal.' . $routePrefix . '.downloadPdf', $cipher) }}" id="download-button" class="btn btn-outline-primary">
            <span id="button-text">
              <i class="ti ti-download icon"></i> Download PDF
            </span>
            <div id="btn-spinner" class="spinner-border spinner-border-sm d-none" role="status"></div>
          </a>
          <a href="{{ route('portal.' . $routePrefix . '.printPdf', $cipher) }}" id="print-button" target="_blank" class="btn btn-outline-primary">
            <i class="ti ti-printer icon"></i> Print Document
          </a>
          @can('export', \App\Policies\BirForm2307Policy::class)
          @if (! empty($showBir2307))
            <button type="button" id="generate-bir-2307-button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#bir-2307-generate">
              <i class="ti ti-file-text icon"></i> Generate Form 2307
            </button>
            @include('_partials.modals.bir-2307-generate')
          @endif
          @endcan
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
    function stampParams() {
      var params = new URLSearchParams();
      params.set('stamp', $('#toggle-document-stamp').is(':checked') ? '1' : '0');
      $('.stamp-field').each(function () {
        params.set('stamp_' + $(this).data('stamp-field'), $(this).is(':checked') ? '1' : '0');
      });
      return params;
    }

    function updatePdfLinks() {
      var params = stampParams().toString();
      var downloadLink = $('#download-button');
      var printLink = $('#print-button');

      [downloadLink, printLink].forEach(function (link) {
        if (!link.length) return;
        var url = new URL(link.attr('href'), window.location.origin);
        url.search = params;
        link.attr('href', url.pathname + url.search);
      });
    }

    var $stampToggle = $('#toggle-document-stamp');
    if ($stampToggle.length) {
      $('#stamp-fields').toggle($stampToggle.is(':checked'));
      updatePdfLinks();

      $stampToggle.on('change', function () {
        $('#stamp-fields').toggle($(this).is(':checked'));
        updatePdfLinks();
      });
      $('.stamp-field').on('change', updatePdfLinks);
    }
  });
</script>
@endpush
