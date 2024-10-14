
<div class="breadcrumb-wrapper d-none d-sm-block">
  <ol class="breadcrumb breadcrumb-arrows p-0 mb-0 pl-1" aria-label="breadcrumbs">
    @isset($breadcrumbs)
    @foreach ($breadcrumbs as $breadcrumb)
    <li class="breadcrumb-item {{ !isset($breadcrumb['link']) ? 'active' :''}}">
      @if(isset($breadcrumb['link']))
      <a href="{{asset($breadcrumb['link'])}}">
        {{-- <span style="color:#1ea1f1;"> --}}
          {{ $breadcrumb['name'] }}
        {{-- </span> --}}
      </a>
      @else{{$breadcrumb['name']}}@endif
    </li>
    @endforeach
    @endisset
  </ol>
</div>