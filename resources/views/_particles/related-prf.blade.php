@foreach ($prs as $pr)
  <div class="card border-0 mb-3">
    <div class="card-body row m-1">
      <div class="col-12">
        <div class="fs-3">Related PRF No.:</div>
        <div class="fs-3"><a id="related-prf-link" href="{{ route($side. '.payment-requests.show', encrypt($pr->code)) }}"><i class="ti ti-external-link me-1"></i>{{ $pr->code }}</a><br>
          < {{ $pr->requestor }} >: {{ $pr->purpose }}
        </div>
      </div>
    </div>
  </div>
@endforeach