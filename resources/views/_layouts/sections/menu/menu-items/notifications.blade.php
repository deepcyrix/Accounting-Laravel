<div class="card">
  <div class="card-header">
    <h3 class="card-title">Notification</h3>
    <div class="ms-auto lh-1">
      <a href="#" class="fs-5 mark-all-read" id="mark-all-read">
        {{ $notifications->empty() ?  'Mark all as read' : ''}}
      </a>
    </div>
  </div>
  <div class="list-group list-group-flush list-group-hoverable card-body-scrollable" id="notif-list" style="max-height: 300px; width: 450px !important;">

    @forelse($notifications as $notification)
    <div class="list-group-item list-group-item-action notif-item" id="notification-tab{{ $notification->id }}">
      <div class="row align-items-center">
        <div class="col-auto">
          <span class="status-dot status-dot-animated bg-primary d-block"></span>
        </div>
        <div class="col-auto">
          @if(isset($notification->data['uuid']))
            @php
              $notif_user = App\Models\User::select('uuid','avatar')->where('uuid',$notification->data['uuid'])->first();
            @endphp
            @if($notif_user?->avatar)
              <img class="avatar rounded-circle" src="{{ getSftpFile($notif_user->avatar) }}" alt="">
            @else
              {{-- <img class="avatar rounded-circle" src="{{ auser()->initialName() }}"> --}}
              <span class="avatar avatar-sm rounded-circle" style="height:40px;width:40px;">{{ auser()->initialName() }}</span>
            @endif
          @else
          <span class="avatar avatar-sm rounded-circle" style="height:40px;width:40px;">{{ auser()->initialName() }}</span>
          @endif
        </div>
        <div class="col text-truncate">
          <a href="{{ $notification->data['link'] }}" class="text-primary fw-bold d-block">{{ $notification->data['title'] }}</a>
          <div class="d-block text-muted text-truncate mt-n1">
            {{ $notification->data['message'] }}
          </div>
        </div>
        <div class="col-auto">
          <div class="text-muted fs-5 float-end">
            {{ $notification->created_at?->diffForHumans() }}
          </div>
          <div class=" fs-5">
            <a href="#" class="mark-as-read float-end" data-id="{{ $notification->id }}">Mark as read</a>
          </div>
        </div>
      </div>
    </div>

    @empty

      <div class="empty">
        <div class="empty-img">
          <img src="{{ asset('static/illustrations/undraw_quitting_time_dm8t.svg') }}" height="128"  alt="">
        </div>
        <p class="empty-title">No Notification.</p>
        <p class="empty-subtitle text-muted text-nowrap">
          We'll let you know when we get news for you.
        </p>
      </div>

    @endforelse
  </div>
  <div class="card-footer d-flex justify-content-center">
    <a href="{{ route('account.notifications') }}">View All Received Notification</a>
  </div>
</div>
