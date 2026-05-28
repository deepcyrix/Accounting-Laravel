@extends('_layouts.portal')

@section('title', "{$debit_note->code} Debit Note")

@section('vendor-styles')
  @include('_partials.solarform-style')
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/timeline.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/inflows/forms.css')}}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/doc-headers.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
<style>
  .alert-container .alert{
    width: 100%;
  }
  .ck-editor__main .ck-editor__editable{
    height: 120px;
  }
</style>
@endsection

@section('content')
<div class="container-fluid px-4">
  <div class="row">
    <div class="col-lg-9 col-sm-12 mb-3">
      <!-- statuses -->
      <div class="row">
        <div class="col-12 text-center px-2">
          @include('_partials.steps', ['statuses' => $statuses, 'model' => $debit_note])
        </div> 
      </div>
      <!-- /statuses -->
      <div class="row">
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
                      <span class="text-muted fs-4 fw-bold">{{ $debit_note->code }}</span>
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
                    <strong>TO:</strong>
                  </div>
                  <div class="row px-2 my-1">
                    <p id="customer-name" class="fw-bold mb-1">{{ $debit_note->receiver_name }}</p>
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
                    @if($invoice->tax_code_id)
                      <div class="col-lg-8 col-sm-12"> {{ format2Dec($invoice->total_lewt) }} </div>
                    @else
                      <div class="col-lg-8 col-sm-12"> {{ format2Dec($invoice->total) }} </div>
                    @endif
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
                          'entity' => $debit_note
                        ])
                      @endif
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="col-lg-3 col-sm-12 mb-3">
      <div class="alert-container p-0 m-0" id="alert-con">
        @include('_partials.error-alert')
        @include('_partials.warning-alert')
        @include('_partials.danger-alert')
        @include('_partials.info-alert')
      </div>
      @if(
        $debit_note->currentStatus()->name == 'Draft' &&
        in_array($invoice->currentStatus()?->name, ['Sent to client', 'Partially collected'])
      )
        <div class="card border-0 mb-3">
          <div class="card-body row m-1">
            <div class="col-12">
              {{-- @can('approver cash-vouchers') --}}
                <form action="{{ route('portal.debit-notes.for-approval', ['invoice' => encrypt($invoice->code), 'debit_note' => encrypt($debit_note->code)]) }}" method="POST">
                  @csrf
                  <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-outline-success mb-1">
                      <i class="ti ti-file-like icon"></i>
                      Save For Approval
                    </button>
                  </div>
                </form>
              {{-- @endcan --}}
              <div class="d-grid gap-2">
                <a 
                  href="{{ route('portal.debit-notes.edit', ['invoice' => encrypt($invoice->code),'debit_note' => encrypt($debit_note->code)]) }}"
                  class="btn btn-outline-primary mb-1 update-record">
                  <i class="ti ti-edit icon"></i>
                  <span>
                      Edit Entry
                  </span>
                </a>
              </div>
            </div>
          </div>
        </div>
      @endif
      @if (
        $debit_note->currentStatus()->name == 'For Approval' &&
        in_array($invoice->currentStatus()?->name, ['Sent to client', 'Partially collected'])
      )
        <div class="card border-0 mb-3">
          <div class="card-body row m-1">
            <form action="{{ route('portal.debit-notes.approve', ['invoice' => encrypt($invoice->code), 'debit_note' => encrypt($debit_note->code)]) }}" method="POST">
              @csrf
              <div class="d-grid gap-2">
                <button type="submit" id="approve-entry-btn" class="btn btn-success mb-1">
                  <i class="ti ti-file-like icon"></i>
                  Mark as Approved
                </button>
              </div>
            </form>
          </div>
        </div>
      @endif
      @if ($debit_note->currentStatus()->name != 'Approve')
        <div class="card border-0 mb-3">
          <div class="card-body row m-1">
            <div class="col-12">
              <div class="d-grid gap-2">
                <a 
                  href="#"
                  class="btn btn-outline-danger mb-1 delete-record"
                  data-bs-toggle="modal"
                  data-bs-target="#entity-delete"
                  data-url="{{ route('portal.debit-notes.destroy', ['invoice' => encrypt($invoice->code), 'debit_note' => encrypt($debit_note->code)]) }}"
                  >
                  <i class="ti ti-trash icon"></i>
                  <span>
                    Delete Entry
                  </span>
                </a>
              </div>
            </div>
          </div>
        </div>
      @endif
      {{-- @include('_particles.print-doc', [
        'routePrefix' => 'debit-notes', 
        'cipher' => encrypt($debit_note->code)
      ]) --}}
      @include('_partials.displays.activity-log', [
        'activities' => $activities, 'entity' => 'Debit Note'
      ])
      {{-- <div class="card border-0 mb-3">
        <div class="card-body row m-1">
          <div class="col-12">
            <div class="d-grid gap-2">

            </div>
          </div>
        </div>
      </div> --}}
    </div>

  </div>
</div>
@endsection

@section('modals')
  @include('_partials.modals.delete', ['entity' => 'Debit Note'])
@endsection


@section('vendor-scripts')
  <script src="{{ asset('doi/js/scripts/functions/doc-loadprint.js') }}"></script>
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="//cdnjs.cloudflare.com/ajax/libs/numeral.js/2.0.6/numeral.min.js"></script>
  <script src="https://cdn.ckeditor.com/ckeditor5/41.1.0/classic/ckeditor.js"></script>
  @include('_partials.modals.delete-js')
@endsection

@section('page-scripts')
@endsection
