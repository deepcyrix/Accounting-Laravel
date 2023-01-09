<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    <form action="{{ $url }}" method="POST">
      @csrf
      <div class="d-grid gap-2">
        <button type="submit" class="btn btn-outline-success mb-1"><i class="ti ti-file-like icon"></i> <span>Set As Approved</span></button>
      </div>
    </form>
  </div>
</div>