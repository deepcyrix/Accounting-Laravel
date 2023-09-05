@props(['disabledSubmit' => false ])
<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    <div class="col-12">
      <div class="d-grid gap-2">
        <button id="draft-btn" class="btn btn-outline-secondary" data-bind='click: draftForm'><i class="ti ti-vocabulary icon"></i> <span data-bs-toggle="tooltip" title="Save as Draft" data-bs-placement="top">Save as Draft</span></button>
        <button id="submit-btn" class="btn btn-outline-primary" data-bind='click: submitForm' @disabled($disabledSubmit)><i class="ti ti-send icon"></i> <span data-bs-toggle="tooltip" title="Mark as Sent to Client" data-bs-placement="top">Mark as Sent to Client</span></button>
        <button id="reset-btn" data-bind='click: resetForm' class="btn btn-outline-pink"><i class="ti ti-refresh icon"></i> <span>Reset Form</span></button>
      </div>
    </div>
  </div>
</div>
