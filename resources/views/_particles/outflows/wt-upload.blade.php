<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    <form action="{{ route('portal.payment-requests.upload') }}" method="POST" enctype="multipart/form-data" id="wtform">
      @csrf
      <input type="hidden" name="code" value="{{ $pr->code }}">
      <label class="form-label">Bank/Wire Transfer Document</label>
      <div class="input-group custom-file-button">
        <label class="input-group-text upload-btn" for="wtfile">Upload</label>
        <input type="file" class="form-control" name="attachment" id="wtfile">
      </div>
    </form>
  </div>
</div>