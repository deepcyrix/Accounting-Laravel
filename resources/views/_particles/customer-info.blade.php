<div class="invoice-to px-4">
  <p class="fw-bold fs-3 mb-1 subtitle">Customer:</p>
  <p id="customer-name" class="fw-bold mb-1">{{ $customer->entry }}</p>
  @if($customer->addresses->count() > 0)
  <div class="mb-1">
    <span class="me-1">Address:</span>
    @if($customer->billingAddress())
      <span id="customer-address1" class="fw-semibold">
        {{ $customer->billingAddress()->line }}
      </span>
      <div id="customer-address2" class="fw-semibold" style="">
        {{ $customer->billingAddress()->city . ', ' . $customer->billingAddress()->region . ', ' . $customer->billingAddress()->zip . ' ' . $customer->billingAddress()->country; }}
      </div>
    @elseif($customer->primaryAddress())
    <span id="customer-address1" class="fw-semibold">
      {{ $customer->primaryAddress()->line }}
    </span>
    <div id="customer-address2" class="fw-semibold" style="">
      {{ $customer->primaryAddress()->city . ', ' . $customer->primaryAddress()->region . ', ' . $customer->primaryAddress()->zip . ' ' . $customer->primaryAddress()->country; }}
    </div>
    @else
    <span id="customer-address1" class="fw-semibold">
      None
    </span>
    <div id="customer-address2" class="fw-semibold" style="">
      None
    </div>
    @endif
  </div>
  @endif
  <div class="mb-1">
      <span class="me-1">{{ $customer->tin ? 'TIN:':'' }}</span>
      <span id="customer-tin">{{ $customer->tin }}</span>
  </div>
  <div class="mb-1">
      <span class="me-1">{{ $customer->email ? 'Email:':'' }}</span>
      <span id="customer-email">{{ $customer->email }}</span>
  </div>
  <div class="mb-1">
      <span class="me-1">{{ $customer->contact_num ? 'Contact:':'' }}</span>
      <span id="customer-contact">{{ $customer->contact_num }}</span>
  </div>
</div>
