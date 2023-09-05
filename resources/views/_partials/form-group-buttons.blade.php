<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    <div class="col-12">
      <div class="d-grid gap-2">
        @if($removeDraft ?? true)
          <button
            id="{{ $draftId ?? 'draft-btn' }}"
            class="btn btn-outline-secondary"
            @if($hasKnockout ?? false)
              data-bind='click: draftForm'
            @endif
            @disabled($disabledDraft ?? false)
          >
            <i class="ti ti-vocabulary icon"></i>
            <span data-bs-toggle="tooltip" title="{{ $draftText ?? 'Save as Draft' }}" data-bs-placement="top">
              {{ $draftText ?? 'Save as Draft' }}
            </span>
          </button>
        @endif
        @if($removeSubmit ?? true)
          <button
            id="{{ $submitId ?? 'submit-btn' }}"
            class="btn btn-outline-primary"
            @if($hasKnockout ?? false)
              data-bind='click: submitForm'
            @endif
            @disabled($disabledSubmit ?? false)
          >
            <i class="ti ti-{{ $submitIcon ?? 'send' }} icon"></i>
            <span data-bs-toggle="tooltip" title="{{ $submitText ?? 'Mark as Sent to Client' }}" data-bs-placement="top">
              {{ $submitText ??  'Mark as Sent to Client' }}
            </span>
          </button>
        @endif
        @if($removeReset ?? true)
          <button
            id="{{ $resetId ?? 'reset-btn' }}"
            class="btn btn-outline-pink"
            @if($hasKnockout ?? false)
              data-bind='click: resetForm'
            @endif
            @disabled($disabledReset ?? false)
          >
            <i class="ti ti-refresh icon"></i>
            <span>{{ $resetText ?? 'Reset Form' }}</span>
          </button>
        @endif
      </div>
    </div>
  </div>
</div>
