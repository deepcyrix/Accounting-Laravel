<div>
  <ul class="list list-timeline mb-4">
      @foreach ($activities as $log)
          @php
              $subject = $log->subject;
              $causer = $log->causer;
          @endphp
          @if ($subject)
              @switch($log->group)
                @case('inflows')
                <li>
                  <div class="list-timeline-icon timeline-border-green list-custom-icon-size">
                    <i class="ti ti-file-dollar icon"></i>
                  </div>
                  <div class="list-timeline-content">
                    <div class="list-timeline-time"> {{ date('M d, Y', strtotime($log->created_at)) }} <span class="text-muted">{{ date('H:i A', strtotime($log->created_at)) }}</span></div>

                    @if(Route::has(userside(). '.' . underscoreToDash($log->log_name). '.show'))
                      @php
                        if($subject->category == 'service'){
                          $name = 'job_orders';
                        }
                        else{
                          $name = $log->log_name;
                        }
                      @endphp
                      <p class="list-timeline-title"> {{ snakeToWords(singularize($name)) }} {{ $log->description }}</p>
                      <p class="text-muted">
                        <a target="_blank" href="{{ route(userside(). '.' . underscoreToDash($name). '.show', encrypt($subject->code)) }}">
                          {{ getDocPrefix($log->subject) }}{{ $subject->code }}
                        </a> amounting to <strong>{{ monefy($subject->amount) }}</strong> has been {{ $log->description }} by <strong>{{ $causer->full_name }}</strong>.
                      </p>
                    @else
                      <p class="list-timeline-title"> {{ snakeToWords(singularize($subject->category)) .' '. $log->log_name }} {{ $log->description }}</p>
                      <p class="text-muted"><a target="_blank" href="{{ route(userside(). '.' . $subject->category .'-'. $log->log_name .'.show', encrypt($subject->code)) }}">{{ getDocPrefix($log->subject) }}{{ $subject->code }}</a> amounting to <strong>{{ monefy($subject->total) }}</strong> has been {{ $log->description }} by <strong>{{ $causer->full_name }}</strong>.</p>
                    @endif
                  </div>
                </li>
              @break
              @case('outflows')
                <li>
                  <div class="list-timeline-icon timeline-border-red list-custom-icon-size">
                    <i class="ti ti-cash icon"></i>
                  </div>
                  <div class="list-timeline-content">
                    <div class="list-timeline-time"> {{ date('M d, Y', strtotime($log->created_at)) }} <span class="text-muted">{{ date('H:i A', strtotime($log->created_at)) }}</span></div>
                    <p class="list-timeline-title"> {{ snakeToWords(singularize($log->log_name)) }} {{ $log->description }}</p>
                    <p class="text-muted"><a target="_blank" href="{{ route(userside(). '.' . underscoreToDash($log->log_name). '.show', encrypt($subject->code)) }}">{{ getDocPrefix($log->subject) }}{{ $subject->code }}</a> has been {{ $log->description }} by <strong>{{ $causer->full_name }}</strong>.</p>
                  </div>
                </li>
              @break
              @case('banks')
                <li>
                  <div class="list-timeline-icon timeline-border-blue list-custom-icon-size">
                    <i class="ti ti-building-bank icon"></i>
                  </div>
                  <div class="list-timeline-content">
                    <div class="list-timeline-time"> {{ date('M d, Y', strtotime($log->created_at)) }} <span class="text-muted">{{ date('H:i A', strtotime($log->created_at)) }}</span></div>
                    <p class="list-timeline-title"> {{ snakeToWords(singularize($log->log_name)) }} {{ $log->description }}</p>
                    <p class="text-muted">
                      <!-- Label is for the Bank Account, code is for the Bank Transaction -->
                      <a target="_blank" href="{{ route(userside(). '.' . underscoreToDash($log->log_name). '.index',['search' => $subject->code ?? $subject->label ?? '']) }}">
                        {{ getDocPrefix($log->subject) }}{{ $subject->code ?? $subject->label }}
                      </a>
                      has been {{ $log->description }} by <strong>{{ $causer->full_name }}</strong>.
                    </p>
                  </div>
                </li>
              @break
              @case('funds')
                <li>
                  <div class="list-timeline-icon timeline-border-cyan list-custom-icon-size">
                    <i class="ti ti-coins icon"></i>
                  </div>
                  <div class="list-timeline-content">
                    <div class="list-timeline-time"> {{ date('M d, Y', strtotime($log->created_at)) }} <span class="text-muted">{{ date('H:i A', strtotime($log->created_at)) }}</span></div>
                    <p class="list-timeline-title"> {{ snakeToWords(singularize($log->log_name)) }} {{ $log->description }}</p>
                    <p class="text-muted"><a target="_blank" href="{{ route(userside(). '.' . underscoreToDash($log->log_name). '.index',['search' => $subject->code ?? '']) }}">{{ getDocPrefix($log->subject) }}{{ $subject->code }}</a> has been {{ $log->description }} by <strong>{{ $causer->full_name }}</strong>.</p>
                  </div>
                </li>
              @break
              @endswitch
          @endif
      @endforeach
  </ul>

  @if ($activities->hasMorePages())
      {{-- <div class="btn-list justify-content-center mb-3">
          <button wire:click="loadMore" class="btn btn-outline-primary px-4">
              <span wire:loading.remove>See More</span>
              <span wire:loading>Loading...</span>
          </button>
      </div> --}}
    @livewire('organization-log.load-button', ['page' => $page, 'perPage' => $perPage])
  @endif
</div>
