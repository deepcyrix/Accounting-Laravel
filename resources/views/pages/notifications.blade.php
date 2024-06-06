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
              @livewire('notification.notification-header',['unread_notifications' => $unread_notifications])
              <div class="tab-content">
                <div class="tab-pane fade show active" id="all-notif-avatar1" role="tabpanel" aria-labelledby="all-notif-tab">
                  @livewire('notification.notification')
                </div>
                <div class="tab-pane fade" id="unread-avatar1" role="tabpanel" aria-labelledby="unread-tab">
                  {{-- @livewire('notification.notification') --}}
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
