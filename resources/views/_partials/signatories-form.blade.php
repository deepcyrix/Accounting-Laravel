@if(isset($signatories))
<section id="outflows-footer" class="mt-5 mb-3">
  <div class="row d-flex justify-content-center text-center px-5">
    <hr class="mt-0">
    <h3>Signatories</h3>
    @foreach($signatories as $sign)
    <div class="signatory-entry col-4">
      <div class="sign-title">
        <input type="text" class="form-control form-control-sm d-inline" name="sign_title_{{ $sign->level }}" value="{{ $sign->title }}">
      </div>
      <div id="prep-by" class="fw-bold mt-4">
        <input type="text" class="form-control form-control-sm d-inline" name="sign_name_{{ $sign->level }}" value="{{ $sign->name }}">
      </div>
      <div id="position">
        <input type="text" class="form-control form-control-sm d-inline" name="sign_position_{{ $sign->level }}" value="{{ $sign->position }}">
      </div>
    </div>
    @endforeach
  </div>
</section>
@endif
