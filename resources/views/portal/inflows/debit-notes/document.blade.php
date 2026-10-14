<div class="card card-lg">
  <form id="debit-form" action="{{ route('portal.debit-notes.store', encrypt($invoice->id)) }}" class="needs-validation" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="card-body" id="form-printable">
      @include('_partials.displays.org-info', ['organization' => $organization])
      <section id="doc-title">
        <h1 class="text-center">DEBIT NOTE</h1>
      </section>
      <div class="row">
        <div class="col-lg-9 col-md-6 my-2">
          <div class="row text-start">
            <div class="col-md-2 col-sm-12 mb-sm-2">
              <h4>DEBIT No: </h4>
            </div>
            <div class="col-md-9 col-sm-12">
              @unless (($viewType ?? null) === 'pdf' && $debit_note->shouldHideDocumentId())
                <span class="text-muted fs-4 fw-bold">{{ $debit_note->code }}</span>
              @endunless
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-md-6 my-2">
          <div class="row text-md-end">
            <div class="col-md-3 col-sm-12 mb-sm-0 text-lg-end py-2">
              <h4>DATE: </h4>
            </div>
            <div class="col-md-9 col-sm-12 my-2 text-start">
              {{ date('M d Y',strtotime($debit_note->date)) }}
            </div>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-md-8 my-2">
          <div class="row">
            <strong>TO: {{ $debit_note->receiver_name }}</strong>
          </div>
          <div class="row px-2 my-1">
            {{-- <p id="customer-name" class="fw-bold mb-1">{{ $debit_note->receiver_name }}</p> --}}
          </div>
          <div class="row px-3 my-1">
            {!! nl2br($debit_note->receiver_address)!!}
          </div>
          <div class="row px-2 my-1">
            {{-- @include('_partials.displays.customer-info', ['customer' => $invoice->customer]) --}}
          </div>
        </div>
      </div>

      <div class="row my-2">
        <div class="col-md-6">
          <div class="d-flex align-items-center">
            <strong class="me-2">Debit amount to:</strong>
            <h4 class="form-check-label fs-3 m-0 {{ $debit_note->amount_type == 'decrease' ? 'text-danger' : 'text-success' }}">
              <i class="ti {{ $debit_note->amount_type == 'decrease' ? 'ti-trending-down' : 'ti-trending-up' }}"></i> 
              {{ ucfirst($debit_note->amount_type) }}
            </h4>
          </div>
        </div>
      </div>
      
      <div class="row my-2">
        <div class="col-md-6">
          <strong>Dear</strong>
          {{ $debit_note->receiver_name }},
        </div>
      </div>

      <div class="row my-3">
        <div class="col-lg-12">
          <strong>This is to notify you that your account has been debited for the following reason(s):</strong>
        </div>
      </div>

      <div class="row my-2">
        <div class="col-lg-6">
          <strong>
            Reason for Debit:
          </strong>
        </div>
        <div class="col-lg-12">
          {!! $debit_note->reason !!}
        </div>
      </div>

      <div class="row my-2">
        <div class="col-lg-6">
          <div class="row">
            <strong>DETAILS:</strong>
          </div>
          <div class="row px-2 my-1">
            <div class="col-lg-4 col-sm-12"><strong>Invoice No.:</strong></div>
            <div class="col-lg-8 col-sm-12"> {{ $invoice->code }} </div>
          </div>
          <div class="row px-2 my-1">
            <div class="col-lg-4 col-sm-12"><strong>Invoice Date:</strong></div>
            <div class="col-lg-8 col-sm-12"> {{ date('M d Y', strtotime($invoice->inv_date)) }} </div>
          </div>
          <div class="row px-2 my-1">
            <div class="col-lg-4 col-sm-12"><strong>Invoice Amount:</strong></div>
            {{-- @if($invoice->tax_code_id)
              <div class="col-lg-8 col-sm-12"> {{ format2Dec($invoice->total_lewt) }} </div>
            @else --}}
              <div class="col-lg-8 col-sm-12"> {{ format2Dec($invoice->total) }} </div>
            {{-- @endif --}}
          </div>
          <div class="row px-2 my-1">
            <div class="col-lg-4 col-sm-12"><strong>Debit Amount:</strong></div>
            <div class="col-lg-8 col-sm-12">
              {{ format2Dec($debit_note->total_amount) }}
            </div>
          </div>
        </div>
      </div>

      <div class="row my-2">
        <div class="col-lg-12">
          <strong>
            Please review the details below:
          </strong>
        </div>
      </div>

      <div class="row my-2">
        <div class="col-lg-12">
          <div class="table-responsive">
            <table class="table">
              <thead>
                <th style="background: #fff; color: #206bc4;">Item</th>
                <th style="background: #fff; color: #206bc4;">Description</th>
                <th style="background: #fff; color: #206bc4;">Quantity</th>
                <th style="background: #fff; color: #206bc4;">Unit Cost</th>
                <th style="background: #fff; color: #206bc4;">Subtotal</th>
              </thead>
              <tbody>
                @foreach ($debit_note->debitItems as $debit_item)
                  <tr>
                    <!-- Item --> 
                    <td>
                      {{ $debit_item->item == 'na-selected' ? '' : $debit_item->item }}
                    </td>
                    <!-- Description -->
                    <td>{{ $debit_item->description }}</td>
                    <!-- Quantity -->
                    <td>{{ $debit_item->quantity }}</td>
                    <!-- Unit Cost -->
                    <td>{{ format2Dec($debit_item->unit_cost) }}</td>
                    <!-- Subtotal -->
                    <td>{{ format2Dec($debit_item->total) }}</td>
                  </tr>
                @endforeach
              </tbody>
              <tfoot>
                <tr>
                  <td colspan="4" class="text-end">Total Debit Amount:</td>
                  <td class="text-start">
                    <h3>{{ number_format($debit_note->total_amount, 2, '.', ',') }}</h4>
                  </td>
                </tr>
              </tfoot>
            </table>
          </div>
        </div>
      </div>

      <div class="row my-3">
        <div class="col-lg-12 my-2">
          Thank you for your immediate attention.
        </div>
      </div>

      <div class="row my-3">
        <div class="col-lg-12 my-2">
          Sincerely,
        </div>
      </div>

      <div class="row">
        <div class="col-lg-7 col-md-6 my-2">
          <div class="row">
            <div class="col-lg-6 mx-3 my-1">
              {{ $debit_note->issuer_full_name }}
            </div>
          </div>
          <div class="row">
            <div class="col-lg-6 mx-3 my-1">
              {{ $debit_note->issuer_title }}
            </div>
          </div>
          <div class="row">
            <div class="col-lg-6 mx-3 my-1">
              {{ $debit_note->issuer_organization }}
            </div>
          </div>
        </div>
        <div class="col-lg-5 col-sm-12 my-2">
          <div class="row">
            <div class="col-lg-12 mx-3 my-1">
              <!--DOCUMENT STAMP COMPONENT -->
              @if($debit_note->approvers)
                @include('_partials.displays.document-stamp', [
                  'entity' => $debit_note,
                  'withReviewer' => true,
                  'stampConfig' => $stampConfig ?? null
                ])
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
  </form>
</div>