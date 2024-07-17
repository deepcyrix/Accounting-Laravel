@extends('_layouts.portal')

@section('title', 'New Cash Voucher')

@section('vendor-styles')
<link rel="stylesheet" href="{{asset('doi/css/styles/forms/repeater.css')}}">
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/doc-headers.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/inflows/forms.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/outflows.css')}}">
<!-- @include('_partials.solarform-style') -->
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
            <form class="project-repeater needs-validation" novalidate id="cv-form" action="{{ route('portal.cash-vouchers.store') }}" method="POST" enctype="multipart/form-data">
              @csrf
              <div class="card-body">
                @include('_partials.displays.org-info', ['organization' => $organization])
                <div class="row d-flex justify-content-between">
                  <div class="col-lg-4 col-sm-12 order-2 order-md-1">
                    <div class="form-group row">
                      <label class="form-label col-3">R.C No.</label>
                      <div class="col">
                        {{-- <input type="text" class="form-control form-control-sm"> --}}
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="form-label col col-3">Date: </label>
                      <div class="col">
                        {{-- <input class="form-control form-control-sm" id="datepicker-1" value=""/> --}}
                      </div>
                    </div>
                    <div class="form-group  row">
                      <label class="form-label col-3">Place</label>
                      <div class="col">
                        {{-- <input type="text" class="form-control form-control-sm"> --}}
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="form-label col-3">Paid to</label>
                      <div class="col">
                        @include('_partials.forms.fields.vendors-dropdown', ['isVoucher' => 1])
                        @include('_partials.validation', [
                          'invalid' => 'select customer'
                        ])
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="form-label col-3">Address</label>
                      <div class="col">
                        <input type="text" id="address-field" name="address" value="{{ old('address') }}" class="form-control form-control-sm" required>
                        @include('_partials.validation', [
                          'invalid' => 'enter address'
                        ])
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-4 col-sm-12 order-last">
                    <h1 class="text-center">CASH VOUCHER</h1>
                    <div class="form-group row">
                      <label class="form-label col-3">CAV No.</label>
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
                            <input class="maskedInput form-control particular_amt @error('particular_amt') is-invalid @enderror text-end input-right-radius" data-hidden-input="cva"  placeholder="Amount" step="0.01" style="padding-right:1.5em" required oninput="checkZero(this)">
                            <input type="hidden"  class="cva" id="cva" name="particular_amt" required/>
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
                    </tbody>
                    <tfoot>
                      <tr>
                        <td class="text-end fw-bold">
                          <span class="me-2">TOTAL:</span>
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
                <div class="row">
                  <div class="col-lg-6 col-sm-12 order-2 order-md-1">
                  </div>
                  <div class="col-lg-6 col-sm-12 order-1 order-md-2">
                    <p>
                        RECEIVED from
                        <input type="text" name="receiver" value="{{ old('receiver') }}" class="form-control form-control-sm d-inline" style="width: 75%" required>
                        @include('_partials.validation', [
                          'invalid' => 'enter where you received'
                        ])
                        in full payment of amount describe above.
                    </p>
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
            'pr' => $pr
          ])
        @endif
        @include('_partials.form-group-buttons', [
          'submitText' => 'Save for Printing',
          'submitIcon' => 'printer'
        ])
      </div>
    </div>
  </div>
@endsection

@section('modals')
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
@endsection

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
  'module' => 'cash-vouchers'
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
    var totalAmt = $('#total_amt');
    var totalText = $('#total_amt_breakdown');
    var repeater = $(".cvitem-repeater");

    repeater.on("change", ".particular_amt", function () {
        var total = 0;
        var formatter = new Intl.NumberFormat('en-US', {
            style: 'currency',
            currency: 'PHP',
        });
        repeater.find(".cva").each(function () {
            if (!isNaN(this.value) && this.value.length != 0) {
                total += parseFloat(this.value);
            }
        });
        totalAmt.val(total);
        totalText.html('<strong class="text-success">' + formatter.format(total) + '</strong>');
    });

    @if($pr)
      @if($pr->type == 'ca')
        var form = $('#cv-form').find('[data-repeater-list="cv_item_group"]');
        form.find('[data-repeater-item]').remove();
        var prItems = @json($pr->cashAdvance->liquidations);
        prItems.forEach(function(item, key) {
          var fields = `
          <tr data-repeater-item>
            <td class="p-2">
              <input type="text" aria-label="Particular Item" name="cv_item_group[${key}][particular_item]" class="form-control" placeholder="Particular Item" required value="${item.buget_item}">
            </td>
            <td class="py-2 ps-2">
              <div class="input-group">
                <span class="input-group-text" style="height: 36px; background-color: transparent;">
                  {{ getCurrencySymbol() }}
                </span>
                <input class="maskedInput form-control particular_amt text-end input-right-radius" value="${item.budget_amt}" data-hidden-input="cva" placeholder="Amount" step="0.01" style="padding-right:1.5em" required oninput="checkZero(this)">
                <input type="hidden" class="cva" name="cv_item_group[${key}][particular_amt]}" value="${item.budget_amt}" required/>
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

      @if($pr->type == 'pca')
        var form = $('#cv-form').find('[data-repeater-list="cv_item_group"]');
        form.find('[data-repeater-item]').remove();
        var prItems = @json($pr->projectCashAdvance->liquidations);
        prItems.forEach(function(item, key) {
          var fields = `
          <tr data-repeater-item>
            <td class="p-2">
              <input type="text" aria-label="Particular Item" name="cv_item_group[${key}][particular_item]" class="form-control" placeholder="Particular Item" required value="${item.buget_item}">
            </td>
            <td class="py-2 ps-2">
              <div class="input-group">
                <span class="input-group-text" style="height: 36px; background-color: transparent;">
                  {{ getCurrencySymbol() }}
                </span>
                <input class="maskedInput form-control particular_amt text-end input-right-radius" value="${item.budget_amt}" data-hidden-input="cva" placeholder="Amount" step="0.01" style="padding-right:1.5em" required oninput="checkZero(this)">
                <input type="hidden" class="cva" name="cv_item_group[${key}][particular_amt]}" value="${item.budget_amt}" required/>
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

      @if($pr->paymentRequestItems)
        var form = $('#cv-form').find('[data-repeater-list="cv_item_group"]');
        form.find('[data-repeater-item]').remove();
        var prItems = @json($pr->paymentRequestItems);
        prItems.forEach(function(item, key) {
          var fields = `
          <tr data-repeater-item>
            <td class="p-2">
              <input type="text" aria-label="Particular Item" name="cv_item_group[${key}][particular_item]" class="form-control" placeholder="Particular Item" required value="${item.name}">
            </td>
            <td class="py-2 ps-2">
              <div class="input-group">
                <span class="input-group-text" style="height: 36px; background-color: transparent;">
                  {{ getCurrencySymbol() }}
                </span>
                <input class="maskedInput form-control particular_amt text-end input-right-radius" value="${item.amt}" data-hidden-input="cva" placeholder="Amount" step="0.01" style="padding-right:1.5em" required oninput="checkZero(this)">
                <input type="hidden" class="cva" name="cv_item_group[${key}][particular_amt]}" value="${item.amt}" required/>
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
        document.getElementById('cv-form').reset();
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
