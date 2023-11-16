<div class="offcanvas offcanvas-end" tabindex="-1" id="history-add" aria-labelledby="offcanvasEndLabel">
  <div class="offcanvas-header">
      <h2 class="offcanvas-title" id="offcanvasEndLabel"><i class="ti ti-file-plus me-1"></i><span id="form-title">Add Collection History</span></h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
    <div class="offcanvas-body">
      <form action="" class="needs-validation" novalidate id="offcanvas-form" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PATCH')
      <div class="row">
        <input type="hidden" name="cipher" value="{{ $cipher }}">
        <input type="hidden" name="inv_type" value="{{ $module }}">
        <div class="mb-3">
          <label for="form-label required">Date</label>
          <input type="date" class="form-control
            @error('date') is-invalid @enderror" name="date" value="{{ date('Y-m-d') }}" required>
          @include('_partials.validation', [
            'invalid' => 'enter start date'
          ])
        </div>
        <div class="mb-3">
          <label class="form-label required">Amount</label>
          <input class="maskedInput form-control" data-hidden-input="collectionAmt" placeholder="0.00" />
          <input type="hidden" id="collectionAmt" name="amount" required />
          @include('_partials.validation', [
            'invalid' => 'enter amount'
          ])
        </div>
        <div class="mb-3">
          <label class="form-label required">Collection Type</label>
          <select name="type" class="form-control" required>
            <option value="" selected disabled>Select type</option>
            <option value="cash">Cash</option>
            <option value="others">Others</option>
          </select>
          @include('_partials.validation', [
            'invalid' => 'select collection type'
          ])
        </div>
        <div class="mb-3">
          <label class="form-label">Reference ID</label>
          <input type="text" class="form-control" name="reference" placeholder="Reference ID" required>
          @include('_partials.validation', [
            'invalid' => 'enter reference'
          ])
        </div>
        <div class="mb-3">
          <label class="form-label">Remarks</label>
           <textarea class="form-control" name="remarks" rows="2" placeholder="Remarks"></textarea>
           @include('_partials.validation', [
            'invalid' => 'write remarks..'
          ])
        </div>
      </div>
    </div>
    <div class="offcanvas-footer">
      <button id="form-submit-btn" class="btn btn-primary float-end" type="submit">
        SAVE
      </button>
    </div>
  </form>
</div>
