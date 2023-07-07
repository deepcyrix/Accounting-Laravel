<div class="offcanvas offcanvas-end" tabindex="-1" id="filtercanvas" aria-labelledby="offcanvasEndLabel">
  <div class="offcanvas-header">
      <h2 class="offcanvas-title" id="offcanvasEndLabel">Filter</h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
      <form>
      @csrf
        <div class="form-floating mb-3">
          <input type="text" name="daterange" class="form-control daterange" id="floating-input" autocomplete="off">
          <label for="floating-input">Date</label>
        </div>
        <div class="mt-3">
          <button class="btn" type="reset" data-bs-dismiss="offcanvas">
              Dismiss
          </button>
          <button class="btn" type="reset">
              Reset
          </button>
          <button class="btn btn-primary" type="submit" data-bs-dismiss="offcanvas">
              Generate
          </button>
        </div>
      </form>
      @if($listedStatus ?? null)
      <form action="" method="GET" class="my-4">
        <label for="statusSort" class="form-label">Status</label>
        <select name="status" class="form-select" id="statusSort">
          <option value="all">All status</option>
          @foreach ($listedStatus as $status)
            <option value="{{ $status }}">{{ $status }}</option>
          @endforeach
        </select>
        <input type="submit" value="Generate" class="btn btn-primary">
      </form>
      @endif
  </div>
</div>
