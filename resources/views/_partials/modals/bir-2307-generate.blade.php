@php
  $payee = $voucher->payee;
  $payeeAddress = $payee?->activeAddress() ?? $payee?->primaryAddress() ?? $payee?->addresses()->first();
  $payorAddress = $organization->primary ?? null;

  $blankFields = collect([
    'Payee TIN' => $payee?->tin,
    'Payee Name' => $payee?->entry,
    'Payee Address' => $payeeAddress?->entry_display,
    'Payor TIN' => $organization->profile?->tin ?? null,
    'Payor Address' => $payorAddress?->entry_display,
    'ATC / Tax Code' => $voucher->taxCode?->code,
  ])->filter(fn ($value) => $value === null || trim((string) $value) === '')->keys()->values();
@endphp
<div class="modal modal-blur fade" id="bir-2307-generate" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-md" role="document">
    <div class="modal-content">
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      <div class="modal-status bg-primary"></div>
      <form id="bir-2307-generate-form" method="GET"
            action="{{ route('portal.' . $routePrefix . '.generateBir2307', $cipher) }}" target="_blank">
        <div class="modal-body py-4">
          <h3 class="mb-3">Generate BIR Form 2307</h3>

          <div class="mb-3">
            <label class="form-label required">Date</label>
            <input type="date" name="date" class="form-control" required
                   value="{{ ($voucher->invoice_date ?? $voucher->date)?->format('Y-m-d') }}">
          </div>

          <div class="mb-3">
            <label class="form-label">Payee</label>
            <input type="text" class="form-control" value="{{ $voucher->payee?->entry ?? '' }}" disabled>
          </div>
          <div class="mb-3">
            <label class="form-label required">Payee Representative Name</label>
            <input type="text" name="payee_representative" class="form-control" required maxlength="100">
          </div>
          <div class="mb-3">
            <label class="form-label">Payee Representative Title</label>
            <input type="text" name="payee_title" class="form-control" maxlength="100">
          </div>

          <div class="mb-3">
            <label class="form-label">Payor</label>
            <input type="text" class="form-control" value="{{ $organization->name ?? '' }}" disabled>
          </div>
          <div class="mb-3">
            <label class="form-label required">Payor Representative Name</label>
            <input type="text" name="payor_representative" class="form-control" required maxlength="100">
          </div>
          <div class="mb-3">
            <label class="form-label">Payor Representative Title</label>
            <input type="text" name="payor_title" class="form-control" maxlength="100">
          </div>

          @if ($blankFields->isNotEmpty())
            <div id="bir-2307-blank-warning" class="alert alert-warning d-none mb-0" role="alert">
              <div class="mb-1">The following fields are blank and will appear empty on the form:</div>
              <ul class="mb-2 ps-3">
                @foreach ($blankFields as $field)
                  <li>{{ $field }}</li>
                @endforeach
              </ul>
              <div class="small mb-0">
                <em>Press the Generate Form 2307 button again to generate even with blank fields.</em>
              </div>
            </div>
          @endif
        </div>
        <div class="modal-footer">
          <div class="w-100">
            <div class="row">
              <div class="col">
                <a href="#" class="btn w-100" data-bs-dismiss="modal">Cancel</a>
              </div>
              <div class="col">
                <button type="submit" class="btn btn-primary w-100" data-cy="bir-2307-generate-confirm">
                  <i class="ti ti-file-text icon"></i> Generate Form 2307
                </button>
              </div>
            </div>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

@push('scripts')
@if ($blankFields->isNotEmpty())
<script>
  $(document).ready(function () {
    var warningShown = false;

    $('#bir-2307-generate-form').on('submit', function (event) {
      if (!warningShown) {
        event.preventDefault();
        event.stopPropagation();
        $('#bir-2307-blank-warning').removeClass('d-none');
        warningShown = true;
      }
    });

    $('#bir-2307-generate').on('hidden.bs.modal', function () {
      warningShown = false;
      $('#bir-2307-blank-warning').addClass('d-none');
    });
  });
</script>
@endif
@endpush
