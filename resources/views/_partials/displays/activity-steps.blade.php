@php
  $usingStatusFlags = $usingStatusFlags ?? false;
@endphp
<div class="card mb-3">
  <div class="card-body p-0">
    <div class="text-center">
      <div class="steps mt-4 mb-3">
        @if($usingStatusFlags == false)
          {{-- If the model is not using status flags model --}}
          @foreach($steps as $step)
            @if($loop->first)
              <a href="#" class="step-item {{ $model->status == $step['status']? 'active':'' }}" data-bs-toggle="tooltip" data-bs-placement="bottom" title="{{$step['date'] }}">
                {{ $step['display'] }}
              </a>
            @elseif($loop->last)
              <span href="#" class="step-item {{ $model->status == $step['status']? 'active':'' }}" data-bs-toggle="tooltip" data-bs-placement="bottom" title="{{$step['date'] }}">
                {{ $step['display'] }}
              </span>
            @else
              <a href="#" class="step-item {{ $model->status == $step['status']? 'active':'' }}" data-bs-html="true" data-bs-toggle="tooltip" data-bs-placement="bottom" title="{{$step['date'] }}">
                {{-- @if($model->status == $step['status'])
                  <i class="ti ti-confetti icon"></i>
                @endif --}}
                {{ $step['display'] }}
              </a>
            @endif
          @endforeach
        @endif

        @if($usingStatusFlags == true)
          {{-- If the model is not using status flags model --}}
          @foreach($steps as $step)
            @if($loop->first)
              <a href="#" class="step-item {{ $model->currentStatus()->name == $step['status']? 'active':'' }}" data-bs-toggle="tooltip" data-bs-placement="bottom" title="{{$step['date'] }}">
                {{ $step['display'] }}
              </a>
            @elseif($loop->last)
              <span href="#" class="step-item {{ $model->currentStatus()->name == $step['status']? 'active':'' }}" data-bs-toggle="tooltip" data-bs-placement="bottom" title="{{$step['date'] }}">
                {{ $step['display'] }}
              </span>
            @else
              <a href="#" class="step-item {{ $model->currentStatus()->name == $step['status']? 'active':'' }}" data-bs-html="true" data-bs-toggle="tooltip" data-bs-placement="bottom" title="{{$step['date'] }}">
                {{-- @if($model->status == $step['status'])
                  <i class="ti ti-confetti icon"></i>
                @endif --}}
                {{ $step['display'] }}
              </a>
            @endif
          @endforeach
        @endif
      </div>
    </div>
  </div>
</div>
