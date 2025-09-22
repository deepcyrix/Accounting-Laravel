<div class="admin-section no-print">
  <span>Review & Approval Workflow</span>
</div>

<!------------------------------- Output Section ----------------------------->
<section class="signatories-output mt-4 mb-3">
  <div class="row {{-- d-flex justify-content-center --}} text-center">
    @foreach($entry->signatories as $signatory)
    <div class="signatory-entry col-4">
      <div class="sign-title">{{ $signatory->title }}</div>
      <div class="fw-bold mt-4">{{ $signatory->name }}</div>
      <div id="position">{{ $signatory->position }}</div>
    </div>
    @endforeach
  </div>
</section>
<!------------------------------- Output Section End ------------------------->

