<a class="text-reset text-decoration-none" href="{{ $url }}" title="Sort by {{ $title ?? $label ?? $column ?? '' }}">
  {!! $label ?? $slot ?? '' !!}
  <i class="ti {{ $iconClass }} text-primary"></i>
</a>
