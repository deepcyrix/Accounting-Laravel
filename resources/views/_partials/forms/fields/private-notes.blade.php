<div class="card mt-3">
	<div class="card-body">
  	<div id="private-notes" class="row no-print">
	  	<div class="col-12">
        <div class="mb-2">
          <label for="private_notes" class="form-label fw-semibold">Private Notes:</label>
          <textarea data-cy="private_notes" class="form-control" form="invoice-form" name="private_notes" rows="2" id="private-notes" placeholder="Invoice private notes..." >@if(isset($invoice)){{ $invoice->private_notes }}@else{{ old('private_notes') }}@endif</textarea>
        </div>
      </div>
    </div>
  </div>
</div>
