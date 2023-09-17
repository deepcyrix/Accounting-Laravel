@if($invoice->private_notes)
<div class="card mt-3">
	<div class="card-body">
  	<div id="private-notes" class="row no-print">
	  	<div class="col-12">
        <div class="mb-2">
          <label class="form-label fw-semibold">Private Notes:</label>
          {{ $invoice->private_notes ?? ''}}
        </div>
      </div>
    </div>
  </div>
</div>
@endif
