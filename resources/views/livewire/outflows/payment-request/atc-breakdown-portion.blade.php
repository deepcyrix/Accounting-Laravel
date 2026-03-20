<div>
  <tr>
    <td class="col-4 trlabel ps-2">With BIR Form 2307?</td>
    <td class="col-2 trstrong p-1" id="atc_conf">
      <div class="row">
        <div class="col-4 mx-0 m-1">
          <input 
            type="radio" 
            class="cb-custom me-1" 
            id="birform_yes" 
            name="with_form" 
            value="yes"
            @if (isset($payment_request?->taxCode->id)) checked @endif
            @checked(old('with_form') === 'yes') 
            required>
            <label for="yes" class="me-1">Yes</label>

          <input 
            type="radio" 
            class="cb-custom me-1" 
            id="birform_no" 
            name="with_form" 
            value="no" 
            @if($form_type == 'create') checked @endif 
            @if ($form_type == 'edit' && empty($payment_request?->taxCode->id)) checked @endif
            @checked(old('with_form') === 'no')
            required>
            <label for="no" class="me-4">No</label>
        </div>
        <div class="col-8 p-0">
          <div class="form-group row">
            <label class="form-label col-4 col-form-label trline"><i>If <strong class="m-0 p-0">Yes</strong>,&nbsp;</i><strong>ATC:</strong></label>
            <div class="col-7 p-0" id="atc-select-wrapper">
              @livewire('task-select', [
                'name'        => 'tax_code_id',
                'placeholder' => '--Select--',
                'required'    => false,
                'searchable'  => true,
                'clearable'   => true,
                'options'     => $taxCodeOptions,
                'preselected' => old('tax_code_id', $payment_request?->taxCode?->id),
              ])
            </div>
          </div>
        </div>
      </div>
    </td>
  </tr>

  {{-- <tr id="cwt-information" class="d-none">
    <td class="col-4 trlabel ps-2">Withholding Tax Breakdown amount: </td>
    <td class="col-2 trstrong p-1" id="atc_conf">
      <div class="row">

        <div class="row mt-2">
          <div class="col-3 mt-2">
            <label for="" class="form-label">Total Withheld:</label>
          </div>
          <div class="col-9 mx-0">
            <input 
              class="maskedInput form-control expense_item_amt input-right-radius" 
              data-hidden-input="totalEwt" 
              placeholder="Amount"
              step="0.01" 
              name="ewt"
              required readonly />
          </div>
        </div>

        <div class="row mt-2">
          <div class="col-3 mt-2">
            <label for="" class="form-label">Total Amount Less Withheld:</label>
          </div>
          <div class="col-9 mx-0">
            <input 
              class="maskedInput form-control expense_item_amt input-right-radius" 
              data-hidden-input="total_amt_lewt" 
              placeholder="Amount" 
              step="0.01" 
              name="total_amt_lewt"
              required readonly />
          </div>
        </div>
      </div>
    </td>
  </tr> --}}
</div>

@push('scripts')
  <script type="text/javascript">
    document.addEventListener('livewire:init', function () {
      Livewire.on('taskSelectChanged', function (payload) {
        const data = Array.isArray(payload) ? payload[0] : payload;
        if (data.name !== 'tax_code_id') return;

        const value = data.value || null;
        Livewire.dispatch('selected_atc', { value: value });
      });

      Livewire.on('fetch_computation', function (index) {
        // $('input[name="total_amt_lewt"]').val(index[0].totalLessWithheld).trigger('input');
        // $('input[name="ewt"]').val(index[0].ewt).trigger('input');
      });
    });
  </script>

  <script type="text/javascript">
    $(document).ready(function () {
      function toggleCWTInformation() {
        const isYes = $('#birform_yes').is(':checked');
        const wrapper = $('#atc-select-wrapper');

        if (isYes) {
          wrapper.find('select').attr('required', true);
          wrapper.css('pointer-events', '');
          wrapper.css('opacity', '');
          $('#cwt-information').removeClass('d-none');
          $('#cwt-information input, #cwt-information select').attr('required', true);
        } else {
          wrapper.find('select').removeAttr('required');
          wrapper.css('pointer-events', 'none');
          wrapper.css('opacity', '0.5');
          $('#cwt-information').addClass('d-none');
          $('#cwt-information input, #cwt-information select').removeAttr('required').val('');

          // Clear the task-select selection
          Livewire.dispatch('resetTaskSelect', 'tax_code_id');
          Livewire.dispatch('selected_atc', { value: null });
        }
      }

      // Run on page load to apply correct state
      toggleCWTInformation();

      // Add event listener to radio buttons
      $('input[name="with_form"]').change(function () {
        toggleCWTInformation();
      });
    });
  </script>
@endpush