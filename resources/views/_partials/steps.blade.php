<div class="card mb-3">
  <div class="card-body">
    <div class="text-center">
      <div class="steps mt-4 mb-3">
        @foreach($statuses as $index => $status)
          @php
            $mstat = $model->statusFlags->where('name', $index);
            $currentStatus = $currentStatus ?? $model->currentStatus()->name;
            $entry = $mstat->first();
          @endphp
          @if($mstat->count())
            <span href="#" class="step-item {{ $currentStatus == $index? 'active':'' }}" 
              data-bs-toggle="tooltip" 
              data-bs-placement="bottom" 
              title="{{ $entry
                ? ($entry->date
                    ? \Carbon\Carbon::parse($entry->date)->format('M d, Y')
                    : $entry->created_at->format('M d, Y h:i A'))
                : '' }}"
              >
              {{-- @if($currentStatus == $status)
                <i class="ti ti-confetti icon"></i>
              @endif --}}
              {{ ucwords($status) }}
            </span>
          @else
            @if($currentStatus == 'Fully collected')
              <span class="step-item {{ $status == 'Tax certificate receivable' ? 'active' : '' }}" data-bs-toggle="tooltip" data-bs-placement="bottom" title="">
                {{ ucwords($status) }}
              </span>
            @else
              <span href="#" class="step-item" data-bs-toggle="tooltip" data-bs-placement="bottom" title="">{{ ucwords($status) }}</span>
            @endif
          @endif
        @endforeach
      </div>
    </div>
  </div>
</div>
