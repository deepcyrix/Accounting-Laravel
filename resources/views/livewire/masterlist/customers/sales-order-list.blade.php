
<div class="col-lg-6 mb-3">
  <div class="card mb-3">
    <div class="card-header d-flex py-2">
      <h3 class="card-title">Sales Orders</h3>
      {{-- <button class="btn btn-sm-new-variation btn-outline-primary ms-auto store-term" type="button" data-bs-toggle="modal" data-bs-target="#modal-edit-terms">
        <i class="ti ti-plus fs-3 me-1"></i> Add Term
      </button> --}}
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table card-table table-vcenter text-nowrap datatable">
          <thead>
            <tr>
              <th class="dtheader-sub">Code</th>
              <th class="dtheader-sub">Date Issued</th>
              <th class="dtheader-sub">Status</th>
              <th class="dtheader-sub">Amount</th>
              <th class="dtheader-sub">Invoice</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($salesOrders as $order)
              <tr>
                <!-- Code -->
                <td>
                  <a href="{{ route('portal.sales-orders.show', encrypt($order->code)) }}" class="show-record" target="_blank">
                    {{ $order->code }}
                  </a>
                </td>
                <!-- Date Issued -->
                <td>{{ date("M d Y", strtotime($order->date)) }}</td>
                <!-- Status -->
                <td>
                  @switch($order->currentStatus()->name)
                    @case('Draft')
                      <span class="badge badge-outline text-muted text-capitalize fw-normal fs-6">Draft</span>
                      @break
                    @case('Sent to client')
                      <span class="badge badge-outline text-cyan text-capitalize fw-normal fs-6">Sent to client</span>
                      @break
                    @case('Approved by client')
                      <span class="badge badge-outline text-lime text-capitalize fw-normal fs-6">Approved by client</span>
                      @break
                    @case('With sales invoice')
                      <span class="badge badge-outline text-azure text-capitalize fw-normal fs-6">With invoice</span>
                      @break
                    @case('Fulfilled')
                      <span class="badge badge-outline text-green text-capitalize fw-normal fs-6">Fulfilled</span>
                      @break
                    @default
                      <span class="badge badge-outline text-info text-capitalize fw-normal fs-6">None</span>
                  @endswitch
                </td>
                <!-- Amount -->
                <td>
                  {{ format2Dec($order->amount) }}
                </td>
                <!-- Invoice -->
                <td>
                  @if (isset($order->invoice))
                    <a href="{{ route('portal.sales-invoices.show', encrypt($order->invoice->code)) }}" target="_blank" class="show-record">
                      {{ $order->invoice->code }}
                    </a>
                  @else
                    No Invoice
                  @endif
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="8">
                  @include('_partials.empty-state')
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
        <div class="px-3">
          {!! $salesOrders->links(data: ['scrollTo' => false]) !!}
        </div>
      </div>
    </div>
  </div>
</div>
