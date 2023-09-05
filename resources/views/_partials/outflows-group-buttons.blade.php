@props([
  'draftId' => 'draft',
  'forPrintId' => 'print',
  'resetId' => 'id'
])
<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    <div class="col-12">
      <div class="d-flex bd-highlight mb-2">
        <div class="bd-highlight">
          <button id="{{ $draftId }}" data-bind='click: draftForm' class="btn btn-outline-secondary"><i class="ti ti-vocabulary icon"></i> <span data-bs-toggle="tooltip" title="Save form as rough draft.." data-bs-placement="left"> Draft</span></button>
        </div>
        <div class="ms-auto bd-highlight">
          <button id="{{ $forPrintId }}" data-bind='click: submitForm' class="btn btn-success"><i class="ti ti-printer icon"></i> Save For Printing</button>
        </div>
      </div>
      <div class="d-grid gap-2">
        <hr class="m-0">
        <button id="{{ $resetId }}" data-bind='click: resetForm' class="btn btn-outline-pink"><i class="ti ti-refresh icon"></i> <span>Reset Form</span></button>
      </div>
    </div>
  </div>
</div>
