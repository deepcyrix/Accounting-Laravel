<div class="card mb-3">
  <div class="card-body">
    <div class="text-center">
      <div class="steps mt-4 mb-3">
        @foreach($statuses as $status)
          @php
            $mstat = $model->statusFlags->where('name', $status);
            $currentStatus = $model->currentStatus()->name;
          @endphp
          @if($mstat->count())
            <span href="#" class="step-item {{ $currentStatus == $status? 'active':'' }}" data-bs-toggle="tooltip" title="{{ $mstat->first()->created_at->format('M d, Y h:i A') }}">
              @if($currentStatus == $status)
                <i class="ti ti-confetti icon"></i>
              @endif
               {{ ucwords($status) }}
            </span>

          @else
            {{-- <span class="step-item {{ $currentStatus == $status? 'active': ($model->tax_code_id && $status == 'Tax certificate receivable' ? 'active' :'') }}">
              {{ ucwords($status) }}
            </span> --}}
            @if($currentStatus == 'Fully collected')
              <span class="step-item {{ $status == 'Tax certificate receivable' ? 'active' : '' }}" data-bs-toggle="tooltip" title="">
                {{ ucwords($status) }}
              </span>
            @else
              <span href="#" class="step-item" data-bs-toggle="tooltip" title="">{{ ucwords($status) }}</span>
            @endif
          @endif
        @endforeach
      </div>
    </div>
  </div>
</div>
