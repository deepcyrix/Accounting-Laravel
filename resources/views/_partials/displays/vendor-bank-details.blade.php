@if ($vendorBankDetails['hasDetails'])
  <div class="card mb-3">
    <div class="card-body">
      <div class="row align-items-center gy-2">
        <div class="col-12 col-md-auto fw-bold">Vendor Bank Details</div>
        <div class="col-12 col-md-auto">
          <span class="fw-bold">Bank:</span> {{ $vendorBankDetails['bankName'] ?: 'N/A' }}
        </div>
        <div class="col-12 col-md-auto d-flex align-items-center gap-2">
          <span class="fw-bold">Account:</span>
          <strong>{{ $vendorBankDetails['maskedAccountNumber'] ?: 'N/A' }}</strong>
          @if ($vendorBankDetails['accountNumber'] !== '')
            <button
              type="button"
              class="btn btn-sm btn-outline-secondary no-print copy-vendor-bank-number"
              data-account-number="{{ $vendorBankDetails['accountNumber'] }}"
              aria-label="Copy full bank account number"
              title="Copy full account number"
            >
              <i class="ti ti-copy" aria-hidden="true"></i>
              <span>Copy</span>
            </button>
          @endif
        </div>
      </div>
    </div>
  </div>

  @push('scripts')
    <script>
      $(document).on('click', '.copy-vendor-bank-number', async function() {
        const button = this;
        const accountNumber = button.dataset.accountNumber;
        const originalContent = button.innerHTML;

        try {
          if (navigator.clipboard?.writeText) {
            await navigator.clipboard.writeText(accountNumber);
          } else {
            const temporaryInput = document.createElement('textarea');
            temporaryInput.value = accountNumber;
            temporaryInput.setAttribute('readonly', '');
            temporaryInput.style.position = 'absolute';
            temporaryInput.style.left = '-9999px';
            document.body.appendChild(temporaryInput);
            temporaryInput.select();

            let copied;
            try {
              copied = document.execCommand('copy');
            } finally {
              temporaryInput.remove();
            }

            if (!copied) {
              throw new Error('Clipboard copy was not successful.');
            }
          }

          button.innerHTML = '<i class="ti ti-check" aria-hidden="true"></i><span>Copied</span>';
        } catch (error) {
          button.innerHTML = '<i class="ti ti-alert-circle" aria-hidden="true"></i><span>Copy failed</span>';
        }

        button.disabled = true;
        window.setTimeout(function() {
          button.innerHTML = originalContent;
          button.disabled = false;
        }, 2000);
      });
    </script>
  @endpush
@endif
