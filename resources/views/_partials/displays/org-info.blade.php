<section id="company-header">
  <div class="d-flex flex-row mb-0">
    <div id="company-identity" class="my-2 pe-lg-5 text-center text-lg-start w-100">
      @if($organization->logo)
        @php
          $logoUrl = getSftpStaticFile($organization->logo);
          $logoDataUri = App\Services\PdfImageConverter::toDataUri($logoUrl);
        @endphp
        <img id="print-logo" class="client-logo" src="{{ $logoDataUri }}">
      @else
        <span id="company-name">{{ $organization->name }}</span>
      @endif
    </div>
    <div id="company-info" class="w-100 text-center text-lg-start">
      @if($organization->profile)
        @if($organization->profile->tin)
          <div>TIN: <strong>{{ $organization->profile->tin }}</strong></div>
        @endif
        <div class="text-break">{{ $organization->profile->website }}</div>
        <div class="text-break">{{ $organization->profile->email }}</div>
        <div>{{ $organization->profile->telephone }}</div>
      @endif
    </div>
    <div id="company-address" class="w-100 text-center text-lg-start">
      @if($organization->primary)
        {!! $organization->primary->form_address !!}
      @endif
    </div>
  </div>
</section>
<hr class="mt-0">
