<section id="company-header">
  <div class="row mb-0">
    <div id="company-identity" class="col-xs-6 d-flex align-items-center my-2 pe-5">
      @if($organization->logo)
        <img id="print-logo" class="client-logo" src="{{ getPrimeFile($organization->logo) }}">
      @else
        <span id="company-name">{{ $organization->name }}</span>
      @endif
    </div>
    <div id="company-info" class="col-xs-6 my-2">
      <div>TIN: <strong>{{ $organization->profile? $organization->profile->tin : '-' }}</strong></div>
      <div>{{ $organization->profile? $organization->profile->website : '-' }}</div>
      <div>{{ $organization->profile? $organization->profile->email : '-' }}</div>
      <div>{{ $organization->profile? $organization->profile->telephone : '-' }}</div>
    </div>
    <div id="company-address" class="col-xs-6 my-2">
      @if($organization->primary)
        {!! $organization->primary->form_address !!}
      @else
        <div>No primary address</div>
      @endif
    </div>
  </div>
</section>
<hr class="mt-2">
