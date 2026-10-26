@php
  $allowedQueryParams = $allowedQueryParams ?? [];
  $includesListedStatus = $includesListedStatus ?? false;
  $valueLabels = $valueLabels ?? [];
  $allowListedStatus = false;
  // [
  //   [
  //     'display' => 'Status',
  //     'paramName' => 'Sent to Client'
  //   ]
  // ]
  $filteredQuery = collect($allowedQueryParams)->map(function($data) use ($valueLabels) {
    $paramData = request()->get($data['paramName']);
    if($paramData === null) {
      return false;
    }

    if (is_array($paramData)) {
      $paramData = array_values(array_filter($paramData, fn($value) => $value !== null && $value !== ''));
      if(empty($paramData)) {
        return false;
      }

      $label = collect($paramData)
        ->map(fn($value) => $valueLabels[$data['paramName']][$value] ?? ucwords(str_replace('_', ' ', (string) $value)))
        ->implode(', ');
    } else {
      $label = $valueLabels[$data['paramName']][$paramData]
        ?? ucwords(str_replace('_', ' ', (string) $paramData));
    }

    return ['display' => $data['display'], 'data' => $paramData, 'label' => $label];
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
          {{ $requestData['display'] }} - {{ $requestData['label'] }} <br>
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
