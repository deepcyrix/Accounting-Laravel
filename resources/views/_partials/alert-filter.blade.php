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
    if ($paramData === null || $paramData === '' || (is_string($paramData) && strtolower($paramData) === 'all')) {
      return false;
    }

    $paramValueLabels = $data['valueLabels'] ?? ($valueLabels[$data['paramName']] ?? []);

    if (is_array($paramData)) {
      $paramData = array_values(array_filter($paramData, fn($value) => $value !== null && $value !== ''));
      if (empty($paramData)) {
        return false;
      }

      $label = collect($paramData)
        ->map(fn($value) => $paramValueLabels[$value] ?? ucwords(str_replace('_', ' ', (string) $value)))
        ->implode(', ');
    } else {
      $label = $paramValueLabels[$paramData]
        ?? ucwords(str_replace('_', ' ', (string) $paramData));
    }

    return ['display' => $data['display'], 'data' => $paramData, 'label' => $label];
  })->reject(fn($data) => $data === false);

  if ($includesListedStatus == true && Arr::isAssoc($listedStatus ?? [])) {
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
        @php
          $displayValue = $allowListedStatus
            ? (is_array($requestData['data'])
                ? collect($requestData['data'])
                    ->map(fn($value) => $listedStatus[$value] ?? ucwords((string) $value))
                    ->implode(', ')
                : ($listedStatus[$requestData['data']] ?? ucwords((string) $requestData['data'])))
            : $requestData['label'];
        @endphp

        {{ $requestData['display'] }} - {{ $displayValue }} <br>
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
