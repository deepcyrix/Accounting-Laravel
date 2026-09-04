<div>
    <div class="mb-3">
        {{-- <label class="form-label fw-semibold">Bank Account</label> --}}
        @livewire('task-select', [
            'name'        => 'bankSelectedOption',
            'label'       => 'Bank Account',
            'options'     => $options,
            'selected'    => $selectedOption,
            'searchable'  => true,
            'clearable'   => true,
            'allowClear'  => true,
            'placeholder' => 'Select bank account...',
        ], key('bank-account-select'))
    </div>

    <input type="hidden" name="bank_id" value="{{ $selectedBankId ?? '' }}">
    <input type="hidden" name="bank" value="{{ $bankName }}">
    <input type="hidden" name="branch" value="{{ $branch }}">
    <input type="hidden" name="reference" value="{{ $reference }}">
</div>

<script>
    Livewire.on('taskSelectChanged', function (payload) {
      const data = Array.isArray(payload) ? payload[0] : payload;
      // Only react to item row selects; ignore other selects on the page
      // (e.g. organization_branch_id, customer_id, project_id, tax_code_id).
      const match = /^bankSelectedOption(\d+)$/.exec(data.name ?? '');
      if (!match) return;

      handleSelectItem(match[1], data.value);
    });
    document.addEventListener('livewire:initialized', function () {
        Livewire.on('taskSelectChanged', function (payload) {
            const data = Array.isArray(payload) ? payload[0] : payload;
            if (!data || data.name !== 'bankSelectedOption') {
                return;
            }

            // @this.set('bankSelectedOption', data.value ?? '');
        });
    });
</script>
