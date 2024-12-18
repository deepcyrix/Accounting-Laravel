<div class="col-12 col-md-4 col-lg mb-3" id="card-widget">
  <a href="{{ $item['url'] ?? $url ?? '#' }}" class="card-link card card-sm border-0 p-0">
    <div class="card-body p-2">
      <div class="row align-items-center">
        <div class="col-auto">
          <span @class(['avatar avatar-xs fs-3', $item['iconbg']])><i @class(['ti', $item['icon']])></i></span>
        </div>
        <div class="col ps-1">
          <div class="subheader">{{ $item['header'] }}</div>
          <div class="fw-bold fs-4">{{ $item['content'] }}</div>
          <div class="text-muted fs-5">{{ $item['subheader'] }}</div>
        </div>
      </div>
    </div>
  </a>

</div>
