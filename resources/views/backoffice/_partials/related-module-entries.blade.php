@props([
  'entries' => [],
  'title' => 'Related module entries',
])

<div class="card mt-3">
  <div class="card-header">
    <h6 class="card-title mb-0">{{ $title }}</h6>
  </div>
  <div class="card-body">
    @if (empty($entries))
      <p class="text-muted mb-0">No related entries.</p>
    @else
      <ul class="list-unstyled mb-0">
        @foreach ($entries as $entry)
          <li class="{{ $loop->last ? '' : 'mb-2' }}">
            <span class="text-muted">{{ $entry['module'] ?? 'Entry' }}:</span>
            @if (!empty($entry['url']))
              <a href="{{ $entry['url'] }}">{{ $entry['code'] ?? '-' }}</a>
            @else
              <span>{{ $entry['code'] ?? '-' }}</span>
            @endif
          </li>
        @endforeach
      </ul>
    @endif
  </div>
</div>
