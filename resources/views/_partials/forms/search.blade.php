<div class="search-categories">
  <form id="search-model" action="{{ request()->fullUrlWithQuery(request()->except('search')) }}" method="GET">
    @foreach(request()->except('search') as $key => $value)
      @if(is_array($value))
        @foreach($value as $v)
          <input type="hidden" name="{{ $key }}[]" value="{{ $v }}">
        @endforeach
      @else
        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
      @endif
    @endforeach
    
    <span class="input-icon">
      <input id="indexSearch" type="text" class="form-control" placeholder="Search…" name="search" value="{{ request()->search ?? '' }}">
      <span class="input-icon-addon me-3">
        <!-- Download SVG icon from http://tabler-icons.io/i/search -->
        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="10" cy="10" r="7" /><line x1="21" y1="21" x2="15" y2="15" /></svg>
      </span>
    </span>
  </form>
</div>
