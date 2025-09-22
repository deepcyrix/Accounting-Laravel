@extends('_layouts.portal')

@section('title', 'New Check Voucher')

@section('vendor-styles')
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{asset('doi/css/styles/forms/repeater.css')}}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/doc-headers.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/inflows/forms.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/outflows.css')}}">
@include('_partials.voucher-style')
<style>
  .alert-container .alert{
    width: 100%;
  }
</style>
@endsection

@section('content')
  <div class="container-fluid px-4">
    <div class="row mb-3">
      <div class="col-9">
        <div class="row">
          <div class="card">
            <form class="project-repeater needs-validation" novalidate id="cv-form" action="{{ route('portal.check-vouchers.store', ['voucherType' => 'check-vouchers']) }}" method="POST" enctype="multipart/form-data">
              @csrf
              <div class="card-body">
                <div class="row d-flex justify-content-between">
                  @include('_partials.displays.org-info', ['organization' => $organization])
                  <div class="col-lg-6 col-sm-12 order-2 order-md-1">
                    <div class="form-group my-auto">
                      <div class="row mb-2">
                        <label class="form-label col-2 my-auto text-uppercase">Payee</label>
                        <div class="col">
                          @include('_partials.forms.fields.vendors-dropdown')
                          @include('_partials.validation', [
                            'invalid' => 'select payee name'
                          ])
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-4 col-sm-12 order-1 order-md-2">
                    <h2 class="text-center text-uppercase">Check Voucher</h2>
                    <div class="form-group row">
                      <label class="form-label col-3">CHV No.</label>
                      <div class="col">
                        <small>{{ '<<Auto>>' }}</small>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="form-label col col-3">Date: </label>
                      <div class="col">
                        <input type="date" name="request_date" class="form-control form-control-sm" id="datepicker-2" value="{{ old('request_date', date('Y-m-d')) }}" required/>
                        @include('_partials.validation', [
                          'invalid' => 'enter date'
                        ])
                      </div>
                    </div>
                  </div>
                </div>
                <div class="row cvitem-repeater repeater">
                  <table data-repeater-list="cv_item_group" class="table table-hover">
                    <div class="text-end mb-1">
                      <button class="btn btn-sm-new-variation btn-outline-primary" type="button" data-repeater-create><i class="ti ti-code-plus"></i>Add Item</button>
                    </div>
                    <thead>
                      <tr>
                        <th class="col-md-8">Particulars(Describe nature of transaction):</th>
                        <th class="col-md-4 text-end">Amount:</th>
                        <th class="col"></th>
                      </tr>
                    </thead>
                    <tbody id="data-items">
                      <tr data-repeater-item>
                        <td class="p-2">
                          <input type="text" aria-label="Particular Item" name="particular_item" class="form-control @error('particular_item') is-invalid @enderror" placeholder="Particular Item" required>
                          @include('_partials.validation', [
                            'invalid' => 'enter item'
                          ])
                        </td>
                        <td class="py-2 ps-2">
                          <div class="input-group">
                            <span class="input-group-text" style="height: 36px; background-color: transparent;">
                              {{ getCurrencySymbol() }}
                            </span>
                            <input class="maskedInput form-control particular_amt @error('particular_amt') is-invalid @enderror text-end input-right-radius" data-hidden-input="cva" placeholder="Amount" step="0.01" style="padding-right:1.5em" oninput="checkZero(this)">
                            <input type="hidden" class="cva" id="cva" name="particular_amt" required/>
                            @include('_partials.validation', [
                              'invalid' => 'enter amount'
                            ])
                          </div>
                        </td>
                        <td class="py-2">
                          <button class="btn btn-icon btn-ghost-danger cv-item-delete" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#modal-repeater-delete" data-repeater-delete style="text-decoration : none; vertical-align: middle;">
                            <i class="ti ti-trash icon">k</i>
                          </button>
                        </td>
                      </tr>
                    </tbody>
                    <tfoot>
                      <!-- EWT -->
                      <tr class="align-middle">
                        <td class="text-end fw-bold">
                          <span class="me-2">EWT Amount</span>
                        </td>
                        <td class="text-end">
                          <div class="input-group">
                            <span class="input-group-text" style="height: 36px; background-color: transparent;">
                              {{ getCurrencySymbol() }}
                            </span>
                            <input type="text" name="ewt" id="ewt_amount" class="maskedInput form-control" placeholder="Amount" step="0.01">
                            @include('_partials.validation', [
                              'invalid' => 'enter amount'
                            ])
                          </div>
                        </td>
                      </tr>
                      <tr>
                        <td class="text-end fw-bold">
                          <span class="me-2" style="font-size: 12.5px;">TOTAL:</span>
                        </td>
                        <td class="text-end" style="font-size: 15px;">
                          @if($pr)
                            <input type="hidden" name="prid" value="{{ $prid }}">
                          @endif
                          <input type="hidden" name="total_amt" id="total_amt" value="0.00">
                          <span id="total_amt_breakdown" class="me-2">{{ getCurrencySymbol() }} 0.00</span>
                          <input type="hidden" name="status" value="draft" id="cv_status">
                        </td>
                        <th class="col"></th>
                      </tr>
                    </tfoot>
                  </table>
                </div>
                {{-- <div class="form-label mb-2">Distribution of Account:</div> --}}
                <div class="row">
                  <div class="col-lg-6 col-sm-12">
                  </div>
                  <div class="col-lg-6 col-sm-12">
                    {{-- <div class="form-group mb-1 row">
                      <label class="form-label col-3">PESOS</label>
                      <div class="col">
                        <textarea class="form-control" data-bs-toggle="autosize"></textarea>
                      </div>
                    </div> --}}
                    <div class="form-group row">
                      <label class="form-label col-3">Bank</label>
                      <div class="col-lg-9 col-sm-12 mb-1" >
                        <select id="bank-select" class="bankselect" name="bank_id" required>
                          <option value="" disabled selected>--Select--</option>
                          @foreach($banks as $bank)
                            <option value="{{ $bank->id }}" @selected(old('bank_id') == $bank->id)>{{ $bank->name }}</option>
                          @endforeach
                        </select>
                        @include('_partials.validation', [
                          'invalid' => 'select bank'
                        ])
                      </div>

                      <label class="form-label col-3">Check No.</label>
                      <div class="col-lg-9 col-sm-12 mb-1">
                        <input type="text" name="check_num" value="{{ old('check_num') }}" class="form-control" required>
                        @include('_partials.validation', [
                          'invalid' => 'enter check #'
                        ])
                      </div>
                      <label class="form-label col-3">Date</label>
                      <div class="col-lg-9 col-sm-12">
                        <input type="date" name="check_date" value="{{ old('check_date') }}" class="form-control mb-3" required>
                        @include('_partials.validation', [
                          'invalid' => 'enter date'
                        ])
                      </div>
                    </div>

                    <div class="mb-3">
                      <label class="form-label">Received Payment By:</label>
                      <input type="text" value="{{ old('receiver') }}" class="form-control" name="receiver" required>
                      @include('_partials.validation', [
                          'invalid' => 'enter received by'
                      ])
                    </div>
                  </div>
                </div>
                @include('_partials.signatories.create-page')
              </div>
            </form>
          </div>
        </div>

      </div>
      <div class="col-lg-3">
        <div class="alert-container d-flex justify-content-end p-0" id="alert-con">
          @include('_partials.error-alert')
          @include('_partials.warning-alert')
          @include('_partials.danger-alert')
          @include('_partials.info-alert')
        </div>

        @if($pr)
          @include('_particles.related-prf', [
            'side' => 'portal',
            'prs' => collect([$pr])
          ])
        @endif
        @include('_partials.form-group-buttons', [
          'submitText' => 'Set For Approval',
          'submitIcon' => 'circle-dashed-check'
        ])
      </div>
    </div>
  </div>
@endsection

@include('_partials.modals.repeater-delete', [
  'msg' => 'This could be undone. But adding atleast 1 breakdown entry is required.'
])

@include('_partials.modals.confirm', [
    'modalId' => 'modal-remove-repeater-item',
    'modalTitle' => 'You are about to remove this signatory',
    'subline' => 'Are you sure you want to remove this item?',
    'submitBtnId' => 'remove-signatory',
    'submitBtnLabel' => 'Remove Signatory',
    'center' => false
  ])

  @include('_partials.modals.confirm', [
    'modalId' => 'modal-confirm',
    'modalTitle' => 'Your changes are not yet saved',
    'subline' => 'Are you sure you want to exit without saving your changes?',
    'submitBtnId' => 'exit-nosave',
    'submitBtnLabel' => 'Exit without saving',
    'center' => true
  ])
  @include('_partials.modals.vendor-create')

@section('vendor-scripts')
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="{{asset('doi/js/vendors/jquery.repeater.min.js')}}"></script>
  @include('_partials.modals.vendor-create-js')
@endsection

@section('page-scripts')
@include('_partials.amount-masking-repeater-js')
@include('_partials.jshelpers.strings')
@include('_partials.validation-js')
@include('_partials.signatories.create-page-js', [
  'module' => 'check-vouchers'
])
@include('_partials.jshelpers.currency-format-js')

  <script type="text/javascript">
    if ($(".cvitem-repeater").length) {
      $(".cvitem-repeater").repeater({
        isFirstItemUndeletable: true,
        show: function () {
          $(this).slideDown();
        },
        hide: function(deleteElement) {
          document.getElementById('repeater-delete').addEventListener('click', function(){
            deleteElement();
            $( ".particular_amt" ).trigger( "change" );
          })
        }
      });
    }
  </script>
  <script type="text/javascript">
    $(".bankselect").select2({
      dropdownAutoWidth: true,
      width: '100%'
    });
  </script>
  <script type="text/javascript">
    var totalAmt = $('#total_amt');
    var totalText = $('#total_amt_breakdown');
    var repeater = $(".cvitem-repeater");
    var ewtInput = $("#ewt_amount");

    function formatCurrency(value) {
        return new Intl.NumberFormat('en-US', {
            style: 'currency',
            currency: 'PHP',
        }).format(value);
    }

    function sanitizeNumber(input) {
        return parseFloat(input.replace(/,/g, '')) || 0;
    }

    // Recalculate total
    function recalculateTotal() {
        let total = 0;

        repeater.find(".cva").each(function () {
            const rawVal = $(this).val();
            if (!isNaN(rawVal) && rawVal.length !== 0) {
                total += parseFloat(rawVal);
            }
        });

        // Temporary Remove auto compute of EWT (total - ewt)
      // const ewt = sanitizeNumber(ewtInput.val());
      const finalTotal = total;

        totalAmt.val(finalTotal);
        totalText.html('<strong class="text-success">' + formatCurrency(finalTotal) + '</strong>');
    }

    // Trigger on change in particular amount fields
    repeater.on("change", ".particular_amt", function () {
        recalculateTotal();
    });

    // Trigger on typing or pasting into EWT Amount field
    ewtInput.on("input", function () {
        recalculateTotal();
    });
    
    @if($pr)
      var form = $('#cv-form').find('[data-repeater-list="cv_item_group"]');
      form.find('[data-repeater-item]').remove();
      var prItems = [];
      @if($pr->type == 'ca')
        @if ($pr->cashAdvance->cashAdvanceBudgetItems->count() > 0)
          prItems = @json($pr->cashAdvance->cashAdvanceBudgetItems);
        @else
          var budget_item = "{{ $pr->cashAdvance->purpose }}";
          var budget_amt = {{ $pr->cashAdvance->budget_amt }};
          prItems = [
            {
                budget_item: budget_item,
                budget_amt: budget_amt
            }
          ]
        @endif
          
      @elseif($pr->type == 'pca')
          @if ($pr->projectCashAdvance->projectBudgetItems->count() > 0)
            prItems = @json($pr->projectCashAdvance->projectBudgetItems);
          @else
            var budget_item = "{{ $pr->projectCashAdvance->purpose }}";
            var budget_amt = {{ $pr->projectCashAdvance->budget_amt }};
            prItems = [
              {
                  budget_item: budget_item,
                  budget_amt: budget_amt
              }
            ]
          @endif
      @else
          prItems = @json($pr->paymentRequestItems);
      @endif

      prItems.forEach(function(item, key) {
        var budgetItem = item.budget_item || item.name;
        var budgetAmt = item.budget_amt || item.amt;
        var fields = `
        <tr data-repeater-item>
          <td class="p-2">
            <input type="text" aria-label="Particular Item" name="cv_item_group[${key}][particular_item]" class="form-control" placeholder="Particular Item" required value="${budgetItem}">
          </td>
          <td class="py-2 ps-2">
            <div class="input-group">
              <span class="input-group-text" style="height: 36px; background-color: transparent;">
                {{ getCurrencySymbol() }}
              </span>
              <input class="maskedInput form-control particular_amt text-end input-right-radius" value="${budgetAmt}" data-hidden-input="cva" placeholder="Amount" step="0.01" style="padding-right:1.5em" required oninput="checkZero(this)">
              <input type="hidden" class="cva" id="cva" name="cv_item_group[${key}][particular_amt]" value="${budgetAmt}" required/>
            </div>
          </td>
          <td class="py-2">
            <button class="btn btn-icon btn-ghost-danger cv-item-delete" type="button" data-bs-toggle="modal" data-bs-target="#modal-repeater-delete" data-repeater-delete>
              <i class="ti ti-trash icon"></i>
            </button>
          </td>
        </tr>`;
        $('#data-items').append(fields);
      });

      $('.particular_amt').trigger('change');
    @endif
  </script>
  <script type="text/javascript" defer>
    $('#reset-btn').click(function(event) {
      event.preventDefault();
        let alert = document.getElementById("alert-success")
        alert.classList.remove("d-none");
        document.getElementById("success-msg").innerHTML = response.message;
        setTimeout(function() {
          alert.classList.add('fade-out');
        }, 1100);
        document.getElementById('cv-form').reset()
    });

    $('#draft-btn').click(function() {
      var total_amt = parseFloat($('#total_amt').val());
      if(total_amt > 0){
        var maxDisburseAmt = parseFloat({{ $maxDisbursementAmt }}) || 999999;
        if(total_amt > maxDisburseAmt) {
          var formattedDisbAmt = maxDisburseAmt.toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
          });
          flashAlert('Invalid, amount must be less than or equal to the maximum disbursement amount: ' + formattedDisbAmt);
        } else {
          $('#cv_status').val('draft');
          document.getElementById('cv-form').dispatchEvent(new Event('submit'));
        }
      } else {
        flashAlert('Invalid, amount must be greater than zero.');
      }
    });

    $('#submit-btn').click(function() {
      var total_amt = parseFloat($('#total_amt').val());
      if(total_amt > 0){
        var maxDisburseAmt = parseFloat({{ $maxDisbursementAmt }}) || 999999;
        if(total_amt > maxDisburseAmt) {
          var formattedDisbAmt = maxDisburseAmt.toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
          });
          flashAlert('Invalid, amount must be less than or equal to the maximum disbursement amount: ' + formattedDisbAmt);
        } else {
          $('#cv_status').val('submitted');
          document.getElementById('cv-form').dispatchEvent(new Event('submit'));
        }
      } else {
        flashAlert('Invalid, amount must be greater than zero.');
      }
    });
  </script>

  @if(old('cv_item_group'))
    <script>
      var form = $('#cv-form').find('[data-repeater-list="cv_item_group"]');
      form.find('[data-repeater-item]').remove();
      @foreach (old('cv_item_group') as $key => $group)
        var fields = `
        <tr data-repeater-item>
          <td class="p-2">
            <input type="text" aria-label="Particular Item" name="cv_item_group[{{ $key }}][particular_item]" class="form-control @error('particular_item') is-invalid @enderror" placeholder="Particular Item" required value={{ $group['particular_item'] }}>
            @include('_partials.validation', [
              'invalid' => 'enter item'
            ])
          </td>
          <td class="py-2 ps-2">
            <div class="input-group">
              <span class="input-group-text" style="height: 36px; background-color: transparent;">
                {{ getCurrencySymbol() }}
              </span>
              <input class="maskedInput form-control particular_amt @error('particular_amt') is-invalid @enderror text-end input-right-radius" value="{{ $group['particular_amt'] != null ? format2Dec($group['particular_amt']) : null }}" data-hidden-input="cva"  placeholder="Amount" step="0.01" style="padding-right:1.5em" required oninput="checkZero(this)">
              <input type="hidden"  class="cva" id="cva" name="cv_item_group[{{ $key }}][particular_amt]" value={{ $group['particular_amt'] }} required/>
              @include('_partials.validation', [
                'invalid' => 'enter amount'
              ])
            </div>
          </td>
          <td class="py-2">
            <button class="btn btn-icon btn-ghost-danger cv-item-delete" type="button" data-bs-toggle="modal" data-bs-target="#modal-repeater-delete" data-repeater-delete>
              <i class="ti ti-trash icon"></i>
            </button>
          </td>
        </tr>
        `;
        $('#data-items').append(fields)
      @endforeach
      $('.particular_amt').trigger('change')
    </script>
  @endif
@endsection
