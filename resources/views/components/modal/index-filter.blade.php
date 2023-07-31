@props([
  'route' => '',
  'listedStatus' => null
])
<div class="offcanvas offcanvas-end" tabindex="-1" id="filtercanvas" aria-labelledby="offcanvasEndLabel">
  <div class="offcanvas-header">
      <h2 class="offcanvas-title" id="offcanvasEndLabel">Filter</h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
      <form action="{{ $route }}" method="GET">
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

        </div>
        @if($listedStatus ?? null)
          @if(is_array($listedStatus))
          <div class="my-2">
            <label for="statusSort" class="form-label">Status</label>
            <select name="status" class="form-select" id="statusSort">
              <option value="all">All status</option>
              @if(Arr::isAssoc($listedStatus))
              @foreach ($listedStatus as $key => $value)
                <option value="{{ $key }}">{{ $value }}</option>
              @endforeach
              @else
              @foreach ($listedStatus as $status)
                <option value="{{ $status }}">{{ $status }}</option>
              @endforeach
              @endif
            </select>
          </div>
          @endif
        @endif
        <button class="btn btn-primary my-2" type="submit" data-bs-dismiss="offcanvas">
          Generate
        </button>
      </form>
  </div>
</div>
