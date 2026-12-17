<div>
  @if ($feedback)
    <div class="alert alert-{{ $feedbackType === 'success' ? 'success' : 'warning' }} alert-dismissible" role="alert">
      {{ $feedback }}
      <button type="button" class="btn-close" wire:click="$set('feedback', null)" aria-label="Close"></button>
    </div>
  @endif

  <div class="card">
    <div class="card-body d-flex flex-wrap gap-2 align-items-center">
      <div class="input-icon">
        <input
          type="search"
          wire:model.live.debounce.300ms="search"
          class="form-control"
          placeholder="Search summary list of imports"
          aria-label="Search summary list of imports"
        >
        <span class="input-icon-addon">
          <i class="ti ti-search icon"></i>
        </span>
      </div>
    </div>

    <div class="table-responsive">
      <table class="table card-table table-vcenter text-nowrap datatable">
        <thead>
          <tr>
            @foreach ($fields as $field)
              <th class="dtheader">{{ $field['label'] }}</th>
            @endforeach
            <th class="dtheader text-end">Actions</th>
          </tr>
        </thead>
        <tbody id="entitybody">
          @can('create', \App\Models\Outflows\SliTransaction::class)
            <tr class="table-primary-lt">
              @foreach ($fields as $field)
                @php($fieldName = $field['name'])
                @php($isAmount = in_array($fieldName, $amountFields, true))
                <td>
                  <input
                    type="{{ $isAmount ? 'text' : $field['type'] }}"
                    @if ($isAmount)
                      inputmode="decimal"
                      x-mask:dynamic="$money($input)"
                    @endif
                    wire:model.blur="createForm.{{ $fieldName }}"
                    value="{{ $createForm[$fieldName] ?? '' }}"
                    class="form-control form-control-sm {{ $isAmount ? 'text-end' : '' }} @error('createForm.'.$fieldName) is-invalid @enderror"
                    style="min-width: 150px"
                    @if ($fieldName === 'sequence_number')
                      min="1"
                      max="4294967295"
                      step="1"
                    @elseif ($field['type'] === 'number')
                      min="0"
                      step="0.01"
                    @endif
                    @if ($fieldName !== 'amount_charges_before_release_from_customs')
                      required
                    @endif
                    aria-label="{{ $field['label'] }}"
                  >
                  @error('createForm.'.$fieldName)
                    <small class="text-danger">{{ $message }}</small>
                  @enderror
                </td>
              @endforeach
              <td class="text-end">
                <button
                  type="button"
                  class="btn btn-sm btn-primary"
                  wire:click="create"
                  wire:loading.attr="disabled"
                  wire:target="create"
                >
                  <i class="ti ti-plus me-1"></i>Add
                </button>
              </td>
            </tr>
          @endcan

          @forelse ($transactions as $transaction)
            @php($isReconciled = (bool) $transaction->bank_transactions_exists)
            <tr id="sli-{{ $transaction->id }}" wire:key="sli-transaction-{{ $transaction->id }}">
              @foreach ($fields as $field)
                @php($fieldName = $field['name'])
                @php($isAmount = in_array($fieldName, $amountFields, true))
                <td>
                  <input
                    type="{{ $isAmount ? 'text' : $field['type'] }}"
                    @if ($isAmount)
                      inputmode="decimal"
                      x-mask:dynamic="$money($input)"
                    @endif
                    wire:model.blur="updates.{{ $transaction->id }}.{{ $fieldName }}"
                    value="{{ $updates[$transaction->id][$fieldName] ?? '' }}"
                    class="form-control form-control-sm {{ $isAmount ? 'text-end' : '' }} @error('updates.'.$transaction->id.'.'.$fieldName) is-invalid @enderror"
                    style="min-width: 150px"
                    @if ($fieldName === 'sequence_number')
                      min="1"
                      max="4294967295"
                      step="1"
                    @elseif ($field['type'] === 'number')
                      min="0"
                      step="0.01"
                    @endif
                    @if ($fieldName !== 'amount_charges_before_release_from_customs')
                      required
                    @endif
                    @disabled($isReconciled || ! auth()->user()->can('update', $transaction))
                    aria-label="{{ $field['label'] }}"
                  >
                  @error('updates.'.$transaction->id.'.'.$fieldName)
                    <small class="text-danger">{{ $message }}</small>
                  @enderror
                </td>
              @endforeach
              <td class="text-end">
                <span class="text-nowrap">
                  @can('update', $transaction)
                    <button
                      type="button"
                      class="btn btn-sm btn-outline-primary"
                      wire:click="update({{ $transaction->id }})"
                      wire:loading.attr="disabled"
                      wire:target="update({{ $transaction->id }})"
                      @disabled($isReconciled)
                      title="{{ $isReconciled ? 'Unreconcile before editing' : 'Save changes' }}"
                    >
                      <i class="ti ti-device-floppy"></i>
                    </button>
                  @endcan
                  @can('delete', $transaction)
                    <button
                      type="button"
                      class="btn btn-sm btn-outline-danger"
                      wire:click="prepareDelete({{ $transaction->id }})"
                      data-bs-toggle="modal"
                      data-bs-target="#sli-delete-modal"
                      @disabled($isReconciled)
                      title="{{ $isReconciled ? 'Unreconcile before deleting' : 'Delete row' }}"
                    >
                      <i class="ti ti-trash"></i>
                    </button>
                  @endcan
                </span>
              </td>
            </tr>
          @empty
            @unless (auth()->user()->can('create', \App\Models\Outflows\SliTransaction::class))
              <tr>
                <td colspan="{{ count($fields) + 1 }}" class="text-center text-muted">No summary list of imports found.</td>
              </tr>
            @endunless
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="card-footer">
      {{ $transactions->links() }}
    </div>
  </div>

  <div class="modal modal-blur fade" id="sli-delete-modal" tabindex="-1" aria-hidden="true" wire:ignore.self>
    <div class="modal-dialog modal-sm modal-dialog-centered">
      <div class="modal-content">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="modal-status bg-danger"></div>
        <div class="modal-body text-center py-4">
          <i class="ti ti-alert-triangle icon mb-2 text-danger" style="font-size: 2rem"></i>
          <h3>Delete SLI transaction?</h3>
          <div class="text-muted">
            Delete <strong>{{ $selectedDeleteCode }}</strong>? This action cannot be undone.
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
          <button
            type="button"
            class="btn btn-danger"
            wire:click="deleteSelected"
            wire:loading.attr="disabled"
            wire:target="deleteSelected"
            data-bs-dismiss="modal"
          >Delete</button>
        </div>
      </div>
    </div>
  </div>
</div>
