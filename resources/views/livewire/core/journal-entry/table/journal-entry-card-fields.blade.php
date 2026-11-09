<div class="je-card-fields px-3 py-2 border-top">
  @if ($editSuccess)
    <div
      x-data="{ visible: true }"
      x-init="setTimeout(() => visible = false, 3000)"
      x-show="visible"
      x-transition
      class="alert alert-success alert-dismissible fade show py-2 px-3 mb-2 small"
      role="alert"
    >
      {{ $editSuccess }}
    </div>
  @endif

  @if ($editError)
    <div class="alert alert-danger py-2 px-3 mb-2 small">{{ $editError }}</div>
  @endif

  <div class="d-flex align-items-center justify-content-between mb-2">
    @if ($journalEntry->journable)
      <div class="small text-uppercase text-muted">{{ $moduleLabel }} Fields</div>
    @else
      <div class="small text-uppercase text-muted">Additional Fields</div>
    @endif

    @if ($bankRecons->isNotEmpty())
      <div class="small text-muted ms-auto me-3">
        Bank Recon:
        @foreach ($bankRecons as $bankRecon)
          @if (! $loop->first), @endif
          <a href="{{ route('portal.bank-recons.show', encrypt($bankRecon->code)) }}">{{ $bankRecon->code }}</a>
        @endforeach
      </div>
    @endif

    @if ($canEdit && !$editing)
      <button type="button" class="btn btn-sm btn-outline-primary" wire:click="startEdit">
        <i class="ti ti-pencil me-1"></i> Edit Fields
      </button>
    @endif
  </div>

  @if ($journalEntry->categories->isNotEmpty())
    <div class="d-flex flex-wrap gap-2 mb-3">
      @foreach ($journalEntry->categories as $category)
        <span class="badge badge-outline text-capitalize fw-normal fs-7"
              style="color: {{ $category->color }};">
          {{ $category->name }}
        </span>
      @endforeach
    </div>
  @endif

  @if ($editing)
    <form wire:submit="saveEdit">
      <div class="row g-2">
        @foreach ($fields as $field => $definition)
          <div class="col-12 col-md-6 col-lg-4">
            <label class="form-label small mb-1">{{ $definition['label'] }}</label>

            @if ($definition['type'] === 'relation')
              @if ($field === 'project_id' && $isServiceBilling)
                <input type="text" class="form-control form-control-sm"
                       value="{{ $journalEntry->project?->name ?? '—' }}" readonly>
              @else
                @livewire('task-select', [
                  'name' => "je-card-{$journalEntry->id}-project",
                  'placeholder' => 'Select Project',
                  'searchable' => true,
                  'options' => $projects->pluck('name', 'id')->toArray(),
                  'preselected' => $draft[$field] ?? null,
                ], key("je-card-project-{$journalEntry->id}"))
              @endif
            @elseif ($definition['type'] === 'option')
              <select class="form-select form-select-sm" wire:model.defer="draft.{{ $field }}">
                <option value="">(None)</option>
                @foreach ($definition['options'] as $value => $label)
                  <option value="{{ $value }}">{{ $label }}</option>
                @endforeach
              </select>
            @elseif ($field === 'description' || $field === 'remarks')
              <textarea class="form-control form-control-sm" rows="2" wire:model.defer="draft.{{ $field }}"></textarea>
            @elseif ($field === 'expense_type')
              @livewire('task-select', [
                'name' => "je-card-{$journalEntry->id}-expense-type",
                'placeholder' => 'Select Expense Type',
                'searchable' => true,
                'options' => $expenseAccountOptions,
                'preselected' => $draft[$field] ?? null,
                'disabled' => ! array_key_exists('expense_type', $fields ?? []),
              ], key("je-card-expense-type-{$journalEntry->id}"))
            @else
              <input
                type="{{ $definition['type'] === 'date' ? 'date' : 'text' }}"
                class="form-control form-control-sm"
                wire:model.defer="draft.{{ $field }}"
              >
            @endif
            @error("draft.{$field}")
              <div class="text-danger small">{{ $message }}</div>
            @enderror
          </div>
        @endforeach
      </div>

      <div class="mt-4">
        <div class="small text-uppercase text-muted mb-2">Journal Lines</div>
        @error('lineDrafts')
          <div class="alert alert-danger py-2 px-3 mb-2 small">{{ $message }}</div>
        @enderror

        <div class="card mb-0">
          <div class="table-responsive table-scroll">
            <table class="table card-table table-vcenter text-nowrap datatable mb-0">
            <thead>
              <tr>
                <th class="dtheader">Account</th>
                @if ($hasCustomer)
                  <th class="dtheader">Customer</th>
                @endif
                @if ($hasVendor)
                  <th class="dtheader">Vendor</th>
                @endif
                <th class="dtheader text-end">Debit</th>
                <th class="dtheader text-end">Credit</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($journalEntry->lines as $line)
                @php
                    $lineId = $line->id;
                @endphp
                <tr wire:key="je-card-edit-line-{{ $lineId }}">
                  <td>
                    @livewire('task-select', [
                      'name' => "je-card-{$journalEntry->id}-line-{$lineId}-account",
                      'placeholder' => 'Select Account',
                      'searchable' => true,
                      'options' => $accountOptions,
                      'preselected' => $lineDrafts[$lineId]['chart_of_account_id'],
                    ], key("je-card-account-{$journalEntry->id}-{$lineId}"))
                    @error("lineDrafts.{$lineId}.chart_of_account_id")
                      <div class="text-danger small">{{ $message }}</div>
                    @enderror
                  </td>
                  @if ($hasCustomer)
                    <td>
                      <select class="form-select form-select-sm"
                              wire:model.defer="lineDrafts.{{ $lineId }}.customer_id">
                        <option value="">(None)</option>
                        @foreach ($customerOptions as $option)
                          <option value="{{ $option['value'] }}">{{ $option['label'] }}</option>
                        @endforeach
                      </select>
                    </td>
                  @endif
                  @if ($hasVendor)
                    <td>
                      @livewire('task-select', [
                        'name' => "je-card-{$journalEntry->id}-line-{$lineId}-vendor",
                        'placeholder' => '(None)',
                        'searchable' => true,
                        'options' => $vendorOptions,
                        'preselected' => $lineDrafts[$lineId]['vendor_id'],
                      ], key("je-card-vendor-{$journalEntry->id}-{$lineId}"))
                      @error("lineDrafts.{$lineId}.vendor_id")
                        <div class="text-danger small">{{ $message }}</div>
                      @enderror
                    </td>
                  @endif
                  <td>
                    <input type="text" inputmode="decimal" x-mask:dynamic="$money($input)"
                           class="form-control form-control-sm text-end"
                           wire:model.blur="lineDrafts.{{ $lineId }}.debit"
                           @if ((float) str_replace(',', '', $lineDrafts[$lineId]['credit'] ?? 0) > 0
                                && (float) str_replace(',', '', $lineDrafts[$lineId]['debit'] ?? 0) <= 0) readonly @endif
                           placeholder="0.00">
                    @error("lineDrafts.{$lineId}.debit")
                      <div class="text-danger small">{{ $message }}</div>
                    @enderror
                  </td>
                  <td>
                    <input type="text" inputmode="decimal" x-mask:dynamic="$money($input)"
                           class="form-control form-control-sm text-end"
                           wire:model.blur="lineDrafts.{{ $lineId }}.credit"
                           @if ((float) str_replace(',', '', $lineDrafts[$lineId]['debit'] ?? 0) > 0
                                && (float) str_replace(',', '', $lineDrafts[$lineId]['credit'] ?? 0) <= 0) readonly @endif
                           placeholder="0.00">
                    @error("lineDrafts.{$lineId}.credit")
                      <div class="text-danger small">{{ $message }}</div>
                    @enderror
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="{{ 3 + (int) $hasCustomer + (int) $hasVendor }}" class="text-muted text-center">
                    No line items found.
                  </td>
                </tr>
              @endforelse
            </tbody>
            </table>
          </div>
        </div>
      </div>

      <div class="d-flex justify-content-end gap-2 mt-3">
        <button type="button" class="btn btn-sm btn-outline-secondary" wire:click="cancelEdit">Cancel</button>
        <button type="submit" class="btn btn-sm btn-primary" wire:loading.attr="disabled" wire:target="saveEdit">
          <i class="ti ti-device-floppy me-1"></i> Save Changes
        </button>
      </div>
    </form>
  @else
    <div class="row g-2">
      @foreach ($fields as $field => $definition)
        @php
            $value = $field === 'project_id'
                ? $journalEntry->project?->name
                : $journalEntry->{$field};

            $displayValue = match ($definition['type']) {
                'date' => $value ? \Carbon\Carbon::parse($value)->format('M d, Y') : null,
                'option' => $value ? ($definition['options'][$value] ?? $value) : null,
                default => $value,
            };
        @endphp
        <div class="col-6 col-md-4 col-lg-3">
          <div class="small text-muted">{{ $definition['label'] }}</div>
          <div class="text-break">
            @if ($displayValue !== null && $displayValue !== '')
              {{ \Illuminate\Support\Str::limit($displayValue, 120) }}
            @else
              <span class="text-muted">—</span>
            @endif
          </div>
        </div>
      @endforeach
    </div>
  @endif
</div>
