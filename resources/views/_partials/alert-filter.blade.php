@php
  $allowedQueryParams = $allowedQueryParams ?? [];
  $includesListedStatus = $includesListedStatus ?? false;
  $allowListedStatus = false;
  // [
  //   [
  //     'display' => 'Status',
  //     'paramName' => 'Sent to Client'
  //   ]
  // ]
  $filteredQuery = collect($allowedQueryParams)->map(function($data) {
    $paramData = request()->get($data['paramName']);
    if($paramData === null) {
      return false;
    }

    return ['display' => $data['display'], 'data' => $paramData];
  })->reject(fn($data) => $data === false);

  if($includesListedStatus == true && Arr::isAssoc($listedStatus ?? [])) {
    $allowListedStatus = true;
  }
@endphp

@if($filteredQuery?->isNotEmpty() ?? false)
<div class="col-4 alert alert-important bg-info-lt alert-dismissible" role="alert" id="alert">
  <div class="">
    <div class="me-1">
      <i class="ti ti-alert-circle icon"></i>
      <b>Active Filter:</b>
      @foreach ($filteredQuery as $requestData)
        @if($allowListedStatus)
          {{ $requestData['display'] }} - {{ $listedStatus[$requestData['data']] ?? ucwords($requestData['data']) }} <br>
        @else
          {{ $requestData['display'] }} - {{ ucwords(str_replace('_', ' ', $requestData['data'])) }} <br>
        @endif
      @endforeach
    </div>
    <div id="error-msg">

    </div>
  </div>
  <a href="{{ request()->url() }}" >
    <button class="btn-close btn-close-gray" data-bs-alert="dismiss" aria-label="close"></button>
  </a>
  {{-- <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a> --}}

</div>
@endif
