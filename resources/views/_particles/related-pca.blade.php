<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    <div class="col-12">
      <div class="fs-3">Related PCA No.:</div>
      <div class="fs-3"><a id="related-prf-link" href="{{ route($side. '.cash-advances.show', encrypt($pca->code)) }}" target="_blank"><i class="ti ti-external-link me-1"></i>{{ $pca->code }}</a><br>
        < {{ $pca->requestor }} >: {{ $pca->purpose }}
      </div>
    </div>
  </div>
</div>
