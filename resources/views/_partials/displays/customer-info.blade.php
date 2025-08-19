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
    @if($customer?->billingAddress())
      <span class="me-1">Address:</span>
      <span id="customer-address1" class="fw-semibold">
        {{ $customer?->billingAddress()->line }}
      </span>
      {{-- <div id="customer-address2" class="fw-semibold" style="">
        {{ $customer?->billingAddress()->city . ', ' . $customer?->billingAddress()->region . ', ' . $customer?->billingAddress()->zip . ' ' . $customer?->billingAddress()->country; }}
      </div> --}}
      <div id="customer-address2" class="fw-semibold">
        @php
            $billingAddress = $customer?->billingAddress();
            $addressParts = array_filter([
                $billingAddress?->city,
                $billingAddress?->region,
                $billingAddress?->zip,
                $billingAddress?->country
            ]);
            echo implode(', ', $addressParts);
        @endphp
    </div>
    @elseif($customer?->primaryAddress())
    <span class="me-1">Address:</span>
    <span id="customer-address1" class="fw-semibold">
      {{ $customer?->primaryAddress()->line }}
    </span>
    {{-- <div id="customer-address2" class="fw-semibold" style="">
      {{ $customer?->primaryAddress()->city . ', ' . $customer?->primaryAddress()->region . ', ' . $customer?->primaryAddress()->zip . ' ' . $customer?->primaryAddress()->country; }}
    </div> --}}
    <div id="customer-address2" class="fw-semibold">
      @php
          $primaryAddress = $customer?->primaryAddress();
          $addressParts = array_filter([
              $primaryAddress?->city,
              $primaryAddress?->region,
              $primaryAddress?->zip,
              $primaryAddress?->country
          ]);
          echo implode(', ', $addressParts);
      @endphp
  </div>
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
</div>
