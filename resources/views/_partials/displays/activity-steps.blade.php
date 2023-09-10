<div class="card mb-3">
  <div class="card-body p-0">
    <div class="text-center">
      <div class="steps mt-4 mb-3">
        @foreach($steps as $step)
          @if($loop->first)
            <a href="#" class="step-item {{ $model->status == $step['status']? 'active':'' }}" data-bs-toggle="tooltip" title="{{$step['date'] }}">
              {{ $step['display'] }}
            </a>
          @elseif($loop->last)
            <span href="#" class="step-item {{ $model->status == $step['status']? 'active':'' }}" data-bs-toggle="tooltip" title="{{$step['date'] }}">
              {{ $step['display'] }}
            </span>
          @else
            <a href="#" class="step-item {{ $model->status == $step['status']? 'active':'' }}" data-bs-html="true" data-bs-toggle="tooltip" title="{{$step['date'] }}">
              @if($model->status == $step['status'])
                <i class="ti ti-confetti icon"></i>
              @endif
              {{ $step['display'] }}
            </a>
          @endif
        @endforeach
      </div>
    </div>
  </div>
</div>