@push('styles')
  <link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/timeline.css') }}">
@endpush

<div>
  <h4 class="card-title">Activity Logs</h4>
  @forelse ($activities as $activity)
    @php
      $round_color = 'bg-primary';
      if ($activity->event == 'updated') {
        if ($activity->description == 'cleared') {
          $round_color = 'bg-red';
        }
        else{
          $round_color = 'bg-primary';
        }
      }
      else if ($activity->event == 'added' || $activity->event == 'created') {
        $round_color = 'bg-success';
      }
      else if ($activity->event == 'deleted' || $activity->event == 'removed') {
        $round_color = 'bg-red';
      }
    @endphp
    <div class="row g-0">
      @if($loop->first)
        <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-4">
          <div class="w-100 d-flex sh-1"></div>
          <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
            <div class="{{ $round_color }} sw-1 sh-1 rounded-xl position-relative"></div>
          </div>
          <div class="w-100 d-flex h-100 justify-content-center position-relative">
            <div class="line-w-1 bg-separator h-100 position-absolute"></div>
          </div>
        </div>
      @elseif($loop->last)
        <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-4">
          <div class="w-100 d-flex sh-1 position-relative justify-content-center">
            <div class="line-w-1 bg-separator h-100 position-absolute"></div>
          </div>
          <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
            <div class="{{ $round_color }} sw-1 sh-1 rounded-xl position-relative"></div>
          </div>
          <div class="w-100 d-flex h-100 justify-content-center position-relative"></div>
        </div>
      @else
        <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-4">
          <div class="w-100 d-flex sh-1 position-relative justify-content-center">
            <div class="line-w-1 bg-separator h-100 position-absolute"></div>
          </div>
          <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
            <div class="{{ $round_color }} sw-1 sh-1 rounded-xl position-relative"></div>
          </div>
          <div class="w-100 d-flex h-100 justify-content-center position-relative">
            <div class="line-w-1 bg-separator h-100 position-absolute"></div>
          </div>
        </div>
      @endif
      <div class="col mb-4">
        <div class="h-100">
          <div class="d-flex flex-column">
            <div class="text-primary">
              @php
                if ($activity->event == 'created') {
                  $event = "Added";
                }
                else if ($activity->event == 'removed') {
                  $event = "Removed";
                  if ($activity->description == 'deactivate') {
                    $event = 'Deactivated';
                  }
                }
                else{
                  $event = ucfirst($activity->event);
                }
              @endphp
              {{ ucfirst($event) }} Bank Transaction
            </div>
            <div class="text-alternate">
              {{-- Aug 7, 2024 05:36 PM --}}
              {{ date('M d, Y h:i A', strtotime($activity->created_at)) }}
            </div>
            <div class="text-muted-sub fs-5 pt-1">
              {{-- 6 days ago --}}
              {{ $activity->created_at->diffForHumans() }}
            </div>
            @php
              $causer = $activity->causer && $activity->causer_type == 'App\\Models\\User'? $activity->causer?->full_name:'the system';
            @endphp
            @if ($activity->event == 'created')
              <div class="text-muted mt-1">
                Bank Transaction has been created by <b>{{ $causer }}</b>
              </div>
            @endif
            @if($activity->event == 'updated')
              <div class="text-muted mt-1">
                {{-- Cyrix Joshua Corpuz updated the entry:  --}}
                {{ $causer }} updated the entry:
              </div>
              <ul class="mt-2 ul-circle">
                @foreach ($activity->properties['new'] as $key => $newValue)
                  @php
                    $oldValue = $activity->properties['old'][$key] ?? null;
                    $label = $key === 'desc' ? 'Description' : ($key === 'phone' ? 'Contact No.' : ucfirst(str_replace('_', ' ', $key)));
                  @endphp
                  <li>
                    <span class="text-yellow"> {{ $label }} </span> 
                    from {{ $oldValue ?? 'No Entry' }} to <b>{{ $newValue ?? 'No Entry' }}</b>
                  </li>
                @endforeach
              </ul>
            @endif
            @if ($activity->event == 'deleted')
              <div class="text-muted mt-1">
                {{-- Cyrix Joshua Corpuz removed(or set to inactive) the entry:  --}}
                {{ $causer }} deleted
                the entry:
              </div>
              <ul class="mt-2 ul-circle">
                @forelse (($activity->properties['old'] ?? []) as $key => $oldValue)
                  @php
                    $label = ucfirst(str_replace('_', ' ', $key));
                  @endphp
                  <li>
                    <span class="text-muted">{{ $label }}:</span>
                    {{ $oldValue }}
                  </li>
                @empty
                  <li class="text-muted">Previous entry details are unavailable.</li>
                @endforelse
              </ul>
            @endif
          </div>
        </div>
      </div>
    </div>
  @empty
    @include('_partials.empty-state')
  @endforelse
</div>
