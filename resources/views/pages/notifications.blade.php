@extends('_layouts.portal')

@section('title', 'Notifications')

@section('page-styles')
<style>
    .read-notification{
        background-color: #f2f4f4;
    }
    .nav-tabs .nav-item.show .nav-link, .nav-tabs .nav-link.active{
      background-color: #407BFF;
      color: white;
    }

    .theme-dark .list-group-item-action:hover, .theme-dark .list-group-item-action:focus{
      background-color: #1b2434 !important;
    }
</style>
@endsection

@section('content')

  <div class="container-fluid px-4">
    <div class="row">
      <div class="col-12">
        <div class="row d-flex justify-content-center mb-3">
          <div class="col-sm-12 col-md-10 col-lg-8">
            <div class="card mb-3">
              <div class="card-header">
                <h3 class="card-title">Notifications</h3>
                <div class="ms-auto lh-1">
                  <a href="#" class="fs-5 mark-all-read" id="mark-all-read">
                    {{ $notifications->empty() ?  'Mark all as read' : ''}}
                  </a>
                </div>
              </div>
              <div class="card-body">
                <ul class="nav nav-pills" data-bs-toggle="tabs">
                  <li class="nav-item">
                    <a class="nav-link active" id="all-notif-tab" data-bs-toggle="tab" href="#all-notif-avatar1" role="tab" aria-controls="all-notif"
                      aria-selected="true">All</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" id="unread-tab" data-bs-toggle="tab" href="#unread-avatar1" role="tab" aria-controls="unread"
                      aria-selected="false">Unread</a>
                  </li>
                </ul>
              </div>
              <div class="tab-content">
                <div class="tab-pane fade show active" id="all-notif-avatar1" role="tabpanel" aria-labelledby="all-notif-tab">
                  <div class="list-group list-group-flush list-group-hoverable">
                    @forelse($notifications as $notification)
                    <div class="list-group-item list-group-item-action" id="all-tab{{ $notification->id }}">
                      <div class="row align-items-center">
                        <div class="col-auto">
                          @if (empty($notification->read_at))
                            @php
                            $bgColor = 'bg-primary';
                            if(isset($notification->data['type'])){
                              switch ($notification->data['type']) {
                              case 'due':
                                $bgColor = 'bg-pink';
                                break;
                              case 'announcement':
                                $bgColor = 'bg-blue';
                                break;
                              case 'success':
                                $bgColor = 'bg-green';
                                break;
                              case 'reminder':
                                $bgColor = 'bg-yellow';
                                break;
                              default:
                                $bgColor = 'bg-primary';
                                break;
                              }
                            }
                          @endphp
                          <span class="status-dot status-dot-animated {{$bgColor}} d-block"></span>
                        @endif
                        </div>
                        {{-- <div class="col-auto"> --}}
                          {{-- @php
                            $notif_user = App\Models\User::select('uuid','avatar')->where('uuid',$notification->data['uuid'])->first();
                          @endphp
                          @if($notif_user?->avatar)
                            <img class="avatar rounded-circle" src="{{ getSftpFile($notif_user->avatar) }}" alt="">
                          @else
                            <span class="avatar avatar-sm rounded-circle" style="height:40px;width:40px;">{{ auser()->initialName() }}</span>
                          @endif --}}
                        {{-- </div> --}}
                        <div class="col">
                          <a href="{{$notification->data['link']}}" class="text-body text-primary fw-bold d-block">{{$notification->data['title']}}</a>
                          <div class="d-block text-muted mt-n1">
                            {{$notification->data['message']}}
                          </div>
                        </div>
                        <div class="col-auto">
                          <div class="text-muted fs-5 float-end">
                            {{ $notification->created_at?->diffForHumans() }}
                          </div>
                          <div class=" fs-5">
                            @if($notification->read_at == null)
                              <a href="#" class="mark-as-read float-end" data-id="{{ $notification->id }}">Mark as read</a>
                            @endif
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
                </div>
                <div class="tab-pane fade" id="unread-avatar1" role="tabpanel" aria-labelledby="unread-tab">
                  <div class="list-group list-group-flush list-group-hoverable unread-tabs">
                    @forelse($unread_notifs as $unread)
                    <div class="list-group-item list-group-item-action" id="unread-tab{{ $unread->id }}">
                      <div class="row align-items-center">
                        <div class="col-auto">
                          @php
                            $bgColor = 'bg-primary';
                            if(isset($unread->data['type'])){
                              switch ($unread->data['type']) {
                              case 'due':
                                $bgColor = 'bg-pink';
                                break;
                              case 'announcement':
                                $bgColor = 'bg-blue';
                                break;
                              case 'success':
                                $bgColor = 'bg-green';
                                break;
                              case 'reminder':
                                $bgColor = 'bg-yellow';
                                break;
                              default:
                                $bgColor = 'bg-primary';
                                break;
                              }
                            }
                          @endphp
                          <span class="status-dot status-dot-animated {{ $bgColor }} d-block"></span>
                        </div>
                        {{-- <div class="col-auto"> --}}
                          {{-- @php
                            $notif_user = App\Models\User::select('uuid','avatar')->where('uuid',$notification->data['uuid'])->first();
                          @endphp
                          @if($notif_user?->avatar)
                            <img class="avatar rounded-circle" src="{{ getSftpFile($notif_user->avatar) }}" alt="">
                          @else
                            <span class="avatar avatar-sm rounded-circle" style="height:40px;width:40px;">{{ auser()->initialName() }}</span>
                          @endif --}}
                        {{-- </div> --}}
                        <div class="col">
                          <a href="{{$unread->data['link']}}" class="text-body text-primary fw-bold d-block">{{$unread->data['title']}}</a>
                          <div class="d-block text-muted mt-n1">
                            {{$unread->data['message']}}
                          </div>
                        </div>
                        <div class="col-auto">
                          <div class="text-muted fs-5 float-end">
                            {{ $unread->created_at?->diffForHumans() }}
                          </div>
                          <div class=" fs-5">
                            <a href="#" class="mark-as-read float-end" data-id="{{ $unread->id }}">Mark as read</a>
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
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

@endsection

@section('page-scripts')

@endsection
