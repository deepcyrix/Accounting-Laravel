<div>
  <div id="contract-info" class="card">
    <div class="row">
      <div class="col py-3 ps-3 pe-1">
        <h3>Contract Info</h3>
        <div class="mb-2">
          <table>
            <tr data-bs-toggle="tooltip" data-bs-placement="top" title="Customer">
              <td><i class="ti ti-user-star icon text-muted me-3"></i></td>
              <td>
                @if($project->customer)
                  <span class="fs-3">{{ $project->customer?->entry }}</span>
                @else
                  <p class="disabled-tbl-action"><i>No Customer Assigned</i></p>
                @endif
              </td>
            </tr>
          </table>
        </div>
        <div class="mb-2">
          <div id="proj-id" class="mb-1" data-bs-toggle="tooltip" data-bs-placement="top" title="Contract Date">
            <i class="ti ti-calendar icon text-muted me-3"></i>{{ $project->contract_date ? date('M d, Y', strtotime($project->contract_date)) : 'No Contract Date' }}
            @if($project->amended_date)
            <span class="text-muted fs-5">(Amended on {{ date('M d, Y', strtotime($project->amended_date ?? '')) }})</span>
            @endif
          </div>
        </div>
        <div class="mb-2">
          <table>
            <tr>
              <td><i class="ti ti-calendar-event icon text-muted me-3"></i></td>
              <td>
                <div class="row">
                  <div class="col-auto me-1">
                    <div class="fs-5 mb-1">Start Date</div>
                    <div>
                      {!! $project->start_date ?? '<div class="text-center"><span class="disabled-tbl-action"><i>-</i></span></div>' !!}
                    </div>
                  </div>
                  <div class="col-auto me-3">
                    <div class="fs-5 mb-1">Expected Completion Date</div>
                    <div>
                      {!! $project->completion_date ?? '<div class="text-center"><span class="disabled-tbl-action"><i>-</i></span></div>' !!}
                    </div>
                  </div>
                </div>
              </td>
            </tr>
          </table>
        </div>
        <div class="mb-2">
          <table>
            <tr class="valign-top" data-bs-toggle="tooltip" data-bs-placement="top" title="Contract Signatories">
              <td><i class="ti ti-writing-sign icon text-muted me-3"></i></td>
              <td>
                <table>
                  <tr class="valign-top">
                    <td><span class="label-secondary me-2">Client:</span></td>
                    <td>
                      <i>{!! $project->sig_client?? '<span class="disabled-tbl-action">Contract Signatory</span>' !!}</i>
                    </td>
                  </tr>
                  <tr class="valign-top">
                    <td><span class="label-secondary me-2">Contractor:</span></td>
                    <td>
                      <i>{!! $project->sig_contractors ?? '<span class="disabled-tbl-action">Contract Signatory</span>' !!}</i>
                    </td>
                  </tr>
                </table>
              </td>
            </tr>
          </table>
        </div>
        <div class="mb-2">
          <div class="mb-1" data-bs-toggle="tooltip" data-bs-placement="top" title="Contract Tax Type">
            <span class="badge badge-outline text-muted text-capitalize fs-6 me-3">Tax</span>
            {{-- {!! $project->tax_type ?? '<span class="disabled-tbl-action"><i>Tax Type</i></span>' !!} --}}
            @switch($project?->tax_type)
              @case('vatz')
                VAT-Zero Rated
                @break
              @case('vatx')
                VAT-Exempt
                @break
              @case('vat')
                VAT-Sales
                @break
              @case('non-vat')
                Non-VAT
                @break
              @default
              <span class="disabled-tbl-action"><i>Tax Type</i></span>
            @endswitch
          </div>
        </div>
      </div>
      <div class="col-7 ps-1 pt-1 pe-1">
        {{-- @php
          $percentOfValue = ($project->invoices?->sum('ptd') / $project->amount ?? '0') * 100;
          $progressClass = 'bg-muted';
          if ($percentOfValue > 0 && $percentOfValue <= 30) {
              $progressClass = 'bg-orange';
          } elseif ($percentOfValue > 30 && $percentOfValue <= 60) {
              $progressClass = 'bg-yellow';
          } elseif ($percentOfValue > 60 && $percentOfValue < 100) {
              $progressClass = 'bg-cyan';
          } elseif ($percentOfValue >= 100) {
              $progressClass = 'bg-green';
          }
        @endphp --}}
        @php
          $percentOfValue = 0;
          $denominator = $project->amount ?? 1; // Set a default denominator if $project->amount is not set

          if ($project->invoices->isNotEmpty() && $denominator != 0) {
              $percentOfValue = ( $invoicesx->sum('total') / $denominator) * 100;
          }

          $progressClass = 'bg-muted';

          if ($percentOfValue > 0 && $percentOfValue <= 30) {
              $progressClass = 'bg-orange';
          } elseif ($percentOfValue > 30 && $percentOfValue <= 60) {
              $progressClass = 'bg-yellow';
          } elseif ($percentOfValue > 60 && $percentOfValue < 100) {
              $progressClass = 'bg-cyan';
          } elseif ($percentOfValue >= 100) {
              $progressClass = 'bg-green';
          }
        @endphp

        <div class="row mb-3">
          <div class="col pt-3">
            <div class="fs-5 mb-1">Project Completion</div>
            <div class="d-flex d-inline align-items-center">
              <div class="progress progress-xs">
                <div class="progress-bar {{ $progressClass }}" style="width:{{ format2Dec($percentOfValue) }}%"></div>
              </div>
              {{-- <div class="ms-2">30%</div> --}}
              <div class="ms-2">{{ numReport($percentOfValue) }}%</div>
            </div>
          </div>
          <div class="col-auto text-end pb-0 mb-0 pt-0 pe-2">
            <div class="dropdown">
              <a href="#" class="btn btn-ghost-primary px-1 mb-0" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="ti ti-dots-vertical fs-2"></i>
              </a>
              <div class="dropdown-menu dropdown-menu-end">
                <a href="#" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modal-edit-contract"><i class="ti ti-pencil icon me-2"></i>Edit</a>
              </div>
            </div>
          </div>
        </div>

        <div class="contract-summary pt-2 mb-3">
          <div class="d-flex px-3">
            <span class=" mb-1">Total Contract Price <span class=
              "text-muted fs-6"><i>(ex. VAT) </i></span>: </span>
            <span class="fs-3 ms-auto text-end">{{ monefy($project->exvat ?? '0', getDocSymbol($project)) }}</span>

            {{-- ====== If empty: Default to 0% =======--}}
          </div>
          <div class="d-flex px-3">
            <span class="mb-1">Total Billed:</span>
            <span class="fs-3 ms-auto text-end">
              {{ monefy($invoicesx->sum('total'), getDocSymbol($project)) }}
            </span>

            {{-- ======
            * Default is 0%
            * Based from Invoiced Item, to derive the amount: total the invoiced amounts =======--}}
          </div>
          <div class="d-flex px-3">
            <span class="mb-1">Total Paid:</span>
            <span class="fs-3 ms-auto text-end">
              {{ monefy($invoicesx->sum('ptd'), getDocSymbol($project)) }}
            </span>

            {{-- ======
            * Default is 0%
            * Total the paid amounts =======--}}
          </div>

          <div class="table-responsive mt-1">
            <table class="table card-table table-vcenter text-nowrap border rounded">
              <thead>
                <tr>
                  <th class="dtheader"></th>
                  <th class="dtheader text-end py-1">Amount Ex. VAT</th>
                  <th class="dtheader text-end py-1">VAT</th>
                  <th class="dtheader text-end py-1">Total</th>
                </tr>
              </thead>
              <tbody class="fs-5">
                <tr>
                  <td class="py-1">Contract Price</td>
                  <td class="text-end py-1">{{ format2Dec($project->exvat) ?? '0' }}</td>
                  <td class="text-end py-1">{{ format2Dec($project->vat) ?? '0' }}</td>
                  <td class="text-end py-1">{{ format2Dec($project->amount) ?? '0' }}</td>
                </tr>
                <tr>
                  <td class="py-1">Billed</td>
                  <td class="text-end py-1">
                    {{ format2Dec($invoicesx->sum('subtotal_sales')) }}
                  </td>
                  <td class="text-end py-1">
                    {{ format2Dec($invoicesx->sum('vat')) }}
                  </td>
                  <td class="text-end py-1">
                    {{ format2Dec($invoicesx->sum('total')) }}
                  </td>
                </tr>
                <tr>
                  <td class="py-1">Paid</td>
                  <td class="text-end py-1">
                    {{ format2Dec(round($totalPaidEx,2)) }}
                  </td>
                  <td class="text-end py-1">
                    {{ format2Dec(round($totalPaidVat,2)) }}
                  </td>
                  <td class="text-end py-1">
                    {{ format2Dec($invoicesx->sum('ptd')) }}
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
      <div class="col-auto ps-0">
      </div>
    </div>
  </div>
</div>

@push('modals-push')
  <div class="modal modal-blur fade" id="modal-edit-contract" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Contract Info</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="{{ route('portal.projects.update', $cipher) }}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PATCH')
        <input type="hidden" name="source" value="contract">
        <div class="modal-body row">
          <div class="col-12">
            <div class="row">
              <div class="col-6">
                <div class="mb-3">
                  <label class="form-label">Customer</label>
                  <div class="col-12 mb-3">
                    <select class="customer-select" name="customer_id">
                      <option value="" selected disabled>Select Customer</option>
                      @foreach($customers as $customer)
                        <option value="{{ $customer->id }}" {{ $project->customer_id == $customer->id? 'selected':'' }}>{{ $customer?->entry }}</option>
                      @endforeach
                    </select>
                  </div>
                </div>
              </div>
              <div class="col-6">
                <div class="mb-3 ps-1">
                  <label class="form-label">Tax Type</label>
                  <select class="form-select" name="tax_type">
                    <option value="non-vat"
                    {{ $project->tax_type == "non-vat" ? 'selected' : ''}}>
                      NON-VAT
                    </option>
                    <option value="vat"
                    {{ $project->tax_type == "vat" ? 'selected' : ''}}>
                      VAT-Sales
                    </option>
                    <option value="vatz"
                    {{ $project->tax_type == "vatz" ? 'selected' : ''}}>
                      VAT-Zero Rated
                    </option>
                    <option value="vatx"
                    {{ $project->tax_type == "vatx" ? 'selected' : ''}}>
                      VAT-Exempt
                    </option>
                  </select>
                </div>
              </div>
            </div>
          </div>
          <div class="col-12">
            <div class="row">
              <div class="col-6">
                <div class="mb-3">
                  <label class="form-label">Total Contract Price <span class=
                    "text-muted fs-5"><i>VAT-exclusive</i></span></label>
                  <input class="maskedInput form-control" data-hidden-input="projectAmt" value="{{ $project->exvat }}" />
                  <input type="hidden" id="projectAmt" name="exvat" />
                </div>
              </div>
              <div class="col-6">
                <div class="mb-3">
                  <label class="form-label">VAT Amount</label>
                  <input class="maskedInput form-control" data-hidden-input="vatAmt" value="{{ $project->vat }}" placeholder="0.00" min="0" />
                  <input type="hidden" id="vatAmt" name="vat" />
                </div>
              </div>
            </div>
          </div>
          <div class="col-12">
            <div class="row">
              <div class="col-6">
                <div class="mb-3">
                  <label class="form-label">Start Date</label>
                  <div class="input-icon">
                    <span class="input-icon-addon">
                      <i class="ti ti-calendar icon"></i>
                    </span>
                    <input class="form-control" type="date" name="start_date" placeholder="Select a date" id="datepicker-icon-prepend" value="{{ $project->start_date ?? date('Y-m-d') }}"/>
                  </div>
                </div>
              </div>
              <div class="col-6">
                <div class="mb-3">
                  <label class="form-label">Expected Completion Date</label>
                  <div class="input-icon">
                    <span class="input-icon-addon">
                      <i class="ti ti-calendar icon"></i>
                    </span>
                    <input class="form-control" type="date" name="completion_date" placeholder="Select a date" id="datepicker-icon-prepend" value="{{ $project->completion_date ?? date('Y-m-d') }}"/>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-12">
            <div class="row">
              <div class="col-6">
                <div class="mb-3">
                  <label class="form-label">Contract Date</label>
                  <div class="input-icon">
                    <span class="input-icon-addon">
                      <i class="ti ti-calendar icon"></i>
                    </span>
                    <input class="form-control" type="date" name="contract_date" placeholder="Select a date" id="datepicker-icon-prepend" value="{{ $project->contract_date ?? date('Y-m-d') }}"/>
                  </div>
                </div>
              </div>
              <div class="col-6">
                <div class="mb-3">
                  <label class="form-label">Amended Date</label>
                  <div class="input-icon">
                    <span class="input-icon-addon">
                      <i class="ti ti-calendar icon"></i>
                    </span>
                    <input class="form-control" type="date" name="amended_date" placeholder="Select a date" id="datepicker-icon-prepend" value="{{ $project->amended_date ?? '' }}"/>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-12 mt-3">
            <label class="form-label">Signatories</label>
            <div class="">
              <div class="mb-3">
                <label class="form-label">Client</label>
                <input type="text" class="form-control" name="sig_client" placeholder="Client Signatories" value="{{ $project->sig_client }}">
              </div>
              <div class="mb-3">
                <label class="form-label">Contractors</label>
                <select class="form-control" name="sig_contractors[]" id="sig-client-tag" placeholder="Contractor Signatories" multiple>
                  @if($project->sig_contractors)
                    @foreach(explode(',', $project->sig_contractors) as $contractor)
                    <option value="{{ $contractor }}" selected>{{ $contractor }}</option>
                    @endforeach
                  @endif
                </select>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn ms-auto" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Save</button>
        </div>
        </form>
      </div>
    </div>
  </div>
@endpush

@push('scripts')
  <script>
    $('.customer-select').select2({
      dropdownParent: $('#modal-edit-contract'),
      width: '100%'
    });

    $('#sig-client-tag').select2({
      dropdownParent: $('#modal-edit-contract'),
      width: '100%',
      tags: true,
      placeholder: 'Contractors',
      language: {
        noResults: function (params) {
          return "Type in Contractors then press enter";
        }
      }
    });
  </script>
@endpush
