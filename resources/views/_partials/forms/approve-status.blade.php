<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    <form action="{{ $url }}" method="POST">
      @csrf
      <div class="d-grid gap-2">
        <button type="submit" id="approve-entry-btn" class="btn btn-success mb-1"><i class="ti ti-file-like icon"></i> <span>Mark as Approved</span></button>
      </div>
    </form>
  </div>
</div>
