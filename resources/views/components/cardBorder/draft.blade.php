<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    <div class="col-12">
      <div class="d-grid gap-2">
        <a href="{{ $url }}" 
          class="btn btn-outline-primary mb-1">
          <i class="ti ti-edit icon"></i> 
          <span>
            @if(isset($edit))
              {{$edit}}
            @else
              Edit Entry
            @endif
          </span>
        </a>
      </div>
    </div>
  </div>
</div>
<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    <form action="{{ $submit }}" method="POST">
      @csrf
      <div class="d-grid gap-2">
        <button type="submit" class="btn btn-success mb-1"><i class="ti ti-printer icon"></i> 
          <span>Save For Printing</span>
        </button>
      </div>
    </form>
  </div>
</div>