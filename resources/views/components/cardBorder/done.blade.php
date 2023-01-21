
<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    <form action="{{ $url }}" method="POST">
      @csrf
      <div class="d-grid gap-2">
        <button type="submit" class="btn btn-outline-primary mb-1">
          <i class="ti ti-layout-grid-add icon"></i> 
          <span>{{ isset($message) ? $message : 'Attach File' }}</span>
        </button>
      </div>
    </form>
  </div>
</div>