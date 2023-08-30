<div class="admin-section no-print">
  <span>Admin Section</span>
</div>

<div class="row mt-5">
  <div class="col-12">
    <div class="mb-3">
      <label for="private" class="form-label fw-semibold">Private Notes:</label>
     <textarea id="private-notes-editor" name="private_notes" placeholder="Invoice Private Notes..." ></textarea>
    </div>
  </div>
</div>

@can('list signatories')
@include('_partials.signatories-form', ['signatories' => $signatories])
@endcan