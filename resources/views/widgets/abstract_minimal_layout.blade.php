<div class="col-sm-6 col-lg-2 mb-2" id="card-widget">
  <a href="{{ $item['url'] ?? $url ?? '#' }}" class="card card-sm p-0">
    <div class="card-body p-2">
      <div class="row align-items-center">
        <div class="col-auto ps-2">
          <span @class(['avatar avatar-xs fs-3', $item['iconbg']])><i @class(['ti', $item['icon']])></i></span>
        </div>
        <div class="col ps-1">
          <div class="fw-bold fs-4">
            {{ $item['content'] }} 
            <span class="subheader">{{ $item['header'] }}</span>
          </div>
        </div>
      </div>
    </div>
  </a>

</div>
