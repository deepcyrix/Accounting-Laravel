@props([
  'route' => '',
  'listedStatus' => null
])

<form action="{{ $route }}" method="GET">
  @csrf
    <div class="form-floating mb-3">
      <input type="text" name="daterange" class="form-control daterange" id="floating-input" autocomplete="off">
      <label for="floating-input">Date</label>
    </div>
    @if($listedStatus ?? null)
      @if(is_array($listedStatus))
      <div class="my-2">
        <label for="statusSort" class="form-label">Status</label>
        <select name="status" class="form-select" id="statusSort">
          <option value="all">All status</option>
          @if(Arr::isAssoc($listedStatus))
          @foreach ($listedStatus as $key => $value)
            <option value="{{ $key }}" @selected($key == request('status'))>{{ $value }}</option>
          @endforeach
          @else
          @foreach ($listedStatus as $status)
            <option value="{{ $status }}" @selected($status == request('status'))>{{ $status }}</option>
          @endforeach
          @endif
        </select>
      </div>
      @endif
    @endif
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
