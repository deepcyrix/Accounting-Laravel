<h3>Document Activity</h3>
<div class="card" style="max-height: 35rem">
  <div class="card-body card-body-scrollable card-body-scrollable-shadow">
    @if($activities->count() < 1)
      No Activities found..
    @endif
    @foreach($activities as $activity)
      @if($loop->first)
        <div class="row g-0">
          <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-3">
            <div class="w-100 d-flex sh-1"></div>
            <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
              <div class="bg-blue sw-1 sh-1 rounded-xl position-relative"></div>
            </div>
            <div class="w-100 d-flex h-100 justify-content-center position-relative">
              <div class="line-w-1 bg-separator h-100 position-absolute"></div>
            </div>
          </div>
          <div class="col mb-1">
            <div class="h-100">
              <div class="d-flex flex-column justify-content-start">
                <div class="d-flex flex-column">
                  <a href="#" class="heading ">{{ $entity }}</a>
                  <div class="text-alternate">{{ date('M j, Y h:i A', strtotime($activity->created_at)) }}</div>
                  <div class="text-muted mt-1">
                    {{ $activity->created_at?->diffForHumans() }}
                    <p class="text-muted mt-1">
                      {{ $entity }} has been {{ $activity->description }} by <strong>
                          {{ $activity->causer && $activity->causer_type == 'App\\Models\\User'? $activity->causer?->full_name:'the system' }}
                        </strong>
                      @if(!empty($activity->properties['approval_id']))
                        <br>
                        Approval ID: <strong>{{ $activity->properties['approval_id'] }}</strong>
                      @endif
                      @if(!empty($activity->properties['related_vouchers']))
                        <ul class="mb-0 ps-3">
                          @foreach($activity->properties['related_vouchers'] as $relatedVoucher)
                            <li>{{ $relatedVoucher }}</li>
                          @endforeach
                        </ul>
                      @endif
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      @elseif($loop->last)
        <div class="row g-0">
          <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-3">
            <div class="w-100 d-flex sh-1 position-relative justify-content-center">
              <div class="line-w-1 bg-separator h-100 position-absolute"></div>
            </div>
            <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
              <div class="bg-green sw-1 sh-1 rounded-xl position-relative"></div>
            </div>
            <div class="w-100 d-flex h-100 justify-content-center position-relative"></div>
          </div>
          <div class="col">
            <div class="h-100">
              <div class="d-flex flex-column justify-content-start">
                <div class="d-flex flex-column">
                  <a href="#" class="heading pt-0">{{ $entity }}</a>
                  <div class="text-alternate">{{ date('M j, Y h:i A', strtotime($activity->created_at)) }}</div>
                  <div class="text-muted mt-1">
                    {{ $activity->created_at?->diffForHumans() }}
                    <p class="text-muted mt-1">
                      {{ $entity }} has been {{ $activity->description }} by <strong>
                        {{ $activity->causer && $activity->causer_type == 'App\\Models\\User'? $activity->causer?->full_name:'the system' }}
                      </strong>
                      @if(!empty($activity->properties['approval_id']))
                        <br>
                        Approval ID: <strong>{{ $activity->properties['approval_id'] }}</strong>
                      @endif
                      @if(!empty($activity->properties['related_vouchers']))
                        <ul class="mb-0 ps-3">
                          @foreach($activity->properties['related_vouchers'] as $relatedVoucher)
                            <li>{{ $relatedVoucher }}</li>
                          @endforeach
                        </ul>
                      @endif
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      @else
        <div class="row g-0">
          <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-3">
            <div class="w-100 d-flex sh-1 position-relative justify-content-center">
              <div class="line-w-1 bg-separator h-100 position-absolute"></div>
            </div>
            <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
              <div class="bg-red sw-1 sh-1 rounded-xl position-relative"></div>
            </div>
            <div class="w-100 d-flex h-100 justify-content-center position-relative">
              <div class="line-w-1 bg-separator h-100 position-absolute"></div>
            </div>
          </div>
          <div class="col">
            <div class="h-100">
              <div class="d-flex flex-column justify-content-start">
                <div class="d-flex flex-column">
                  <a href="#" class="heading">{{ $entity }}</a>
                  <div class="text-alternate">{{ date('M j, Y h:i A', strtotime($activity->created_at)) }}</div>
                  <div class="text-muted mt-1">
                    {{ $activity->created_at?->diffForHumans() }}
                    <p class="text-muted mt-1">
                      {{ $entity }} has been {{ $activity->description }} by <strong>
                        {{ $activity->causer && $activity->causer_type == 'App\\Models\\User'? $activity->causer?->full_name:'the system' }}
                      </strong>
                      @if(!empty($activity->properties['approval_id']))
                        <br>
                        Approval ID: <strong>{{ $activity->properties['approval_id'] }}</strong>
                      @endif
                      @if(!empty($activity->properties['related_vouchers']))
                        <ul class="mb-0 ps-3">
                          @foreach($activity->properties['related_vouchers'] as $relatedVoucher)
                            <li>{{ $relatedVoucher }}</li>
                          @endforeach
                        </ul>
                      @endif
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      @endif
    @endforeach
  </div>
</div>
