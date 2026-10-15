{{-- Always-visible pagination bar, shared by both tables.

     Laravel's render() returns an empty string when the paginator has a
     single page, which made the bar disappear after a move. This always
     renders the result summary, and shows the page links whenever there
     is more than one page.

     @param \Illuminate\Pagination\LengthAwarePaginator $paginator --}}
@php
    $current = $paginator->currentPage();
    $last = $paginator->lastPage();
    $total = $paginator->total();
    $from = $paginator->firstItem();
    $to = $paginator->lastItem();
    $window = 2;
    $start = max(1, $current - $window);
    $end = min($last, $current + $window);
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
  <span class="text-muted small">
    @if($total > 0)
      Showing <span class="fw-semibold">{{ $from }}</span> to
      <span class="fw-semibold">{{ $to }}</span> of
      <span class="fw-semibold">{{ $total }}</span> results
    @else
      No results
    @endif
  </span>

  @if($last > 1)
    <nav aria-label="Pagination">
      <ul class="pagination pagination-sm mb-0">
        <li class="page-item {{ $current <= 1 ? 'disabled' : '' }}">
          @if($current > 1)
            <a class="page-link" href="{{ $paginator->url($current - 1) }}" rel="prev">&lsaquo;</a>
          @else
            <span class="page-link">&lsaquo;</span>
          @endif
        </li>

        @if($start > 1)
          <li class="page-item">
            <a class="page-link" href="{{ $paginator->url(1) }}">1</a>
          </li>
          @if($start > 2)
            <li class="page-item disabled"><span class="page-link">&hellip;</span></li>
          @endif
        @endif

        @for ($p = $start; $p <= $end; $p++)
          <li class="page-item {{ $p === $current ? 'active' : '' }}">
            @if($p === $current)
              <span class="page-link">{{ $p }}</span>
            @else
              <a class="page-link" href="{{ $paginator->url($p) }}">{{ $p }}</a>
            @endif
          </li>
        @endfor

        @if($end < $last)
          @if($end < $last - 1)
            <li class="page-item disabled"><span class="page-link">&hellip;</span></li>
          @endif
          <li class="page-item">
            <a class="page-link" href="{{ $paginator->url($last) }}">{{ $last }}</a>
          </li>
        @endif

        <li class="page-item {{ $current >= $last ? 'disabled' : '' }}">
          @if($current < $last)
            <a class="page-link" href="{{ $paginator->url($current + 1) }}" rel="next">&rsaquo;</a>
          @else
            <span class="page-link">&rsaquo;</span>
          @endif
        </li>
      </ul>
    </nav>
  @else
    <span class="text-muted small">Page 1 of 1</span>
  @endif
</div>