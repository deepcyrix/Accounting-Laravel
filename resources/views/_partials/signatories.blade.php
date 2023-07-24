@if(isset($signatories))
<section id="outflows-footer" class="mt-5 mb-3">
  <div class="row d-flex justify-content-center text-center">
    @foreach($signatories as $sign)
    <div class="signatory-entry col-4 mt-2">
      <div class="sign-title">{{ $sign->title }}:</div>
      <div id="prep-by" class="fw-bold mt-4">{{ $sign->name }}</div>
      <div id="position">{{ $sign->position }}</div>
    </div>
    @endforeach
  </div>
</section>
@endif
