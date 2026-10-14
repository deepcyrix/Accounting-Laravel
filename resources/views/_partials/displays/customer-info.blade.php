<div class="col-5 invoice-to px-4">
  <p id="customer-name" class="fw-bold mb-1">
    @auth
      @if ($customer)
        <a href="{{ route('portal.customers.show', encrypt($customer?->code)) }}" target="_blank">
          <i class="ti ti-external-link"></i>
          {{ $customer?->entry }}
        </a>
      @else
        <i class="ti ti-alert-triangle text-warning"></i>
        <span class="text-warning">Missing Customer Entry</span>
      @endif
    @endauth
    @guest
      {{ $customer?->entry }}
    @endguest
  </p>
  <div class="mb-1">
    @if ($customer?->activeAddress())
      <div class="row">
        <div class="col-3">
          <span class="me-1">Address:</span>
        </div>
        <div class="col-6">
          <span id="customer-address1" class="fw-semibold">
            {{ $invoice->address?->line ?? $customer?->activeAddress()->line }}
          </span>
        </div>
      </div>
      <div class="row">
        <div class="col-3">

        </div>
        <div class="col-6">
          <div id="" class="fw-semibold">
            @php
                $primaryAddress = $invoice->address ?? $customer?->activeAddress();
                $addressParts = array_filter([
                    $primaryAddress?->city,
                    $primaryAddress?->region,
                    $primaryAddress?->zip,
                    $primaryAddress?->country
                ]);
                echo implode(', ', $addressParts);
            @endphp
          </div>
        </div>
      </div>
      {{-- <div id="customer-address2" class="fw-semibold" style="">
        {{ $customer?->primaryAddress()->city . ', ' . $customer?->primaryAddress()->region . ', ' . $customer?->primaryAddress()->zip . ' ' . $customer?->primaryAddress()->country; }}
      </div> --}}
      
    @else
    <span id="customer-address1" class="fw-semibold">
      {{-- None --}}
    </span>
    @endif
  </div>
  @if($customer?->tin)
  <div class="mb-1">
      <span class="me-1">TIN:</span>
      <span id="customer-tin">{{ $customer?->tin }}</span>
  </div>
  @endif
  @if($customer?->email)
  <div class="mb-1">
      <span class="me-1">Email:</span>
      <span id="customer-email">{{ $customer?->email }}</span>
  </div>
  @endif
  @if($customer?->contact_num)
  <div class="mb-1">
      <span class="me-1">Contact:</span>
      <span id="customer-contact">{{ $customer?->contact_num }}</span>
  </div>
  @endif

  @if ($document->isCategorySettings())
    <div class="row mt-2">
      <div class="d-flex">
        <label class="fs-5 me-3">Categories:</label>
        @livewire('core.document.pdf-category-display', ['document' => $document])
      </div>
    </div>
  @endif
</div>
