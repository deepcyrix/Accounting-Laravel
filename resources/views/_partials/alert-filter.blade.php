@php
  $allowedQueryParams = $allowedQueryParams ?? [];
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
@endphp

@if($filteredQuery?->isNotEmpty() ?? false)
<div class="alert alert-important bg-info-lt alert-dismissible" role="alert" id="alert">
  <div class="d-flex">
    <div class="me-1">
      <i class="ti ti-alert-circle icon"></i>
      Active Filter:
      <br>
      @foreach ($filteredQuery as $requestData)
       {{ $requestData['display'] }} : {{ $requestData['data'] }} <br>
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
