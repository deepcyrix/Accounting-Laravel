@extends('_layouts.portal')

@section('title', 'Daily Conversion Rates')

@section('vendor-styles')
@endsection

@section('page-styles')
  @include('_partials.tables.styles.header-dark')
@endsection

@section('header-actions')
  <div class="col-auto ms-auto">
    <div class="btn-list">
      @include('_partials.forms.search')
      <a data-bs-toggle="offcanvas" href="#entity-add" role="button" aria-controls="offcanvasEnd"
        href="#" class="btn btn-primary store-record">
          <i class="ti ti-plus icon"></i>
        New
      </a>
      @include('_partials.drop-actions')
    </div>
  </div>
@endsection

@section('content')
<div class="container-fluid">
  <div id="tag_container">
    @include('core.conversion-rates.table')
  </div>
</div>
@endsection

@section('offcanvas')
<div class="offcanvas offcanvas-end" tabindex="-1" id="entity-add" aria-labelledby="offcanvasEndLabel">
  <div class="offcanvas-header">
      <h2 class="offcanvas-title" id="offcanvasEndLabel"><i class="ti ti-map me-1"></i><span id="form-title">Add Conversion Rare</span></h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
    <div class="offcanvas-body">
      <form action="" class="needs-validation" novalidate id="offcanvas-form" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PATCH')
      <div class="row">
        <div class="form-group mb-3">
          <div class="form-label required">Base Currency</div>
          <select class="form-select" name="base_currency_id" id="base_currency_id" required>
            <option selected disabled>Select Base Currency</option>
            @foreach ($currencies as $currency)
              @php
                $selectedBase = auser()->organization?->currency_id == $currency->id
                  ?? $currency->id == old('currency_id')
                  ?? $currency->id == 111 //PHP
              @endphp
              <option value="{{ $currency->id }}" {{ $selectedBase? 'selected':'' }}>
                {{ $currency->iso_code }} {{ $currency->name }}
              </option>
            @endforeach
          </select>
          @include('_partials.validation', [
            'invalid' => 'Select Base Currency'
          ])
        </div>
        <div class="form-group mb-3">
          <div class="form-label">Target Currency</div>
          <select class="form-select" name="target_currency_id" required id="target_currency_id">
            <option selected disabled>Select Target Currency</option>
            @foreach ($currencies as $currency)
              @php
                $selectedTarget = auser()->organization?->other_currency_id == $currency->id
                  ?? $currency->id == old('other_currency_id')
                  ?? $currency->id == 147 //USD
              @endphp
              <option value="{{ $currency->id }}" {{ $selectedTarget? 'selected':'' }}>
                {{ $currency->iso_code }} {{ $currency->name }}
              </option>
            @endforeach
          </select>
          @include('_partials.validation', [
            'invalid' => 'Select Target Currency'
          ])
        </div>
        <div class="mb-3">
          <label class="form-label required">Conversion Date</label>
          <input type="date" id="conversion_date" class="form-control" name="date" value="{{ date('Y-m-d') }}">
          @include('_partials.validation', [
            'invalid' => 'select conversion date..'
          ])
        </div>
        <div class="mb-3">
          <label class="form-label required">Amount</label>
          <input type="text" step="0.01" class="maskedInput form-control" name="" placeholder="0.00" value="0.00" data-hidden-input="amount_fieldx">
          <input type="hidden" id="amount_fieldx" name="amount" />
          @include('_partials.validation', [
            'invalid' => 'enter amount..'
          ])
        </div>
        <div class="mb-3">
          <label class="form-label">Remarks</label>
          <textarea class="form-control" id="remarks" name="remarks" placeholder="Write remarks" rows="3" required></textarea>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please write remarks..
          </div>
        </div>
      </div>
    </div>
    <div class="offcanvas-footer">
      <button id="form-submit-btn" class="btn btn-primary float-end" type="submit">
        Save
      </button>
    </div>
  </form>
</div>
@endsection

@section('modals')
@include('_partials.modals.batch-delete', ['url' => route('core.conversion-rates.batchDelete')])
@include('_partials.modals.delete', ['entity' => 'Conversion Rate'])
@endsection

@section('vendor-scripts')
@endsection

@section('page-scripts')
@include('_partials.validation-js')
@include('_partials.checkbox-js')
@include('_partials.tables.ajax-table-js')
@include('_partials.forms.search-js')
@include('_partials.modals.batch-delete-js')
@include('_partials.modals.delete-js')
@include('_partials.amount-masking-js')
<script type="text/javascript">
  $("#base_currency_id").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select base currency",
  });
  $("#target_currency_id").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select target currency",
  });
</script>
<script>
  $(document).on('click', '.store-record', function () {
    var url = route('core.conversion-rates.store');
    var offcanvas = $('#offcanvas-form');

    $('#form-title').text('Add Conversion Rate');

    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('POST');

    //Clears out the whole inputs in the form
    $(':input','#offcanvas-form')
      .not(':button, :submit, :reset, :hidden')
      .val('')
      .prop('checked', false)
      .prop('selected', false);
  });
</script>

<script>
  $(document).on('click', '.update-record', function () {
    var mod_id = $(this).data('id');
    var offcanvas = $('#offcanvas-form');
    $('#form-title').text('Edit Address');
    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('PATCH');

    $.get(route('{{ userSide() }}'+'.addresses.edit', mod_id), function (data) {
      offcanvas.find('#line').val(data.line);
      offcanvas.find('#line2').val(data.line2);
      offcanvas.find('input[name="city"]').val(data.city);
      offcanvas.find('input[name="region"]').val(data.region);
      offcanvas.find('input[name="country"]').val(data.country);
      offcanvas.find('input[name="zip"]').val(data.zip);
      offcanvas.find('#form-submit-btn').text('UPDATE');
    });
  });
</script>
@endsection
