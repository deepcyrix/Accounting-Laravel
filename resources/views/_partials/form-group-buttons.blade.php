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
            data-cy="draft-btn"
          >
            <i class="ti ti-vocabulary icon"></i>
            {{ $draftText ?? 'Save as Draft' }}
          </button>
        @endif
        @if($hasDirectEmail ?? false)
          <div class="d-grid gap-2">
            <button class="btn btn-outline-success mt-1 mb-2" data-bs-toggle="modal" data-bs-target="#modal-sendemail"><i class="ti ti-send icon"></i> <span>Send to Client</span></button>
          </div>
        @endif
        @if($removeSubmit ?? true)
          <button
            id="{{ $submitId ?? 'submit-btn' }}"
            class="btn btn-outline-primary"
            @if($hasKnockout ?? false)
              data-bind='click: submitForm'
            @endif
            @disabled($disabledSubmit ?? false)
            data-cy="submit-btn"
          >
            <i class="ti ti-{{ $submitIcon ?? 'send' }} icon"></i>
            {{ $submitText ??  'Mark as Sent to Client' }} 
          </button>
        @endif
        {{-- @if($removeReset ?? true)
          <button
            id="{{ $resetId ?? 'reset-btn' }}"
            class="btn btn-outline-pink"
            @if($hasKnockout ?? false)
              data-bind='click: resetForm'
            @endif
            @disabled($disabledReset ?? false)
            data-cy="reset-btn"
          >
            <i class="ti ti-refresh icon"></i>
            <span>{{ $resetText ?? 'Reset Form' }}</span>
          </button>
        @endif --}}
      </div>
    </div>
  </div>
</div>
