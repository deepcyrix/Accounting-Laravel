@push('styles')
{{-- Waterfall font--}}
{{-- <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Waterfall&display=swap" rel="stylesheet"> --}}
{{-- Comforter --}}
{{-- <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Comforter&display=swap" rel="stylesheet"> --}}
{{-- Martian Mono font --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Martian+Mono:wght@100..800&display=swap" rel="stylesheet">

  <style>
    @font-face {
      font-family: 'Comforter';
      src: url("data:font/truetype;charset=utf-8;base64,{{ base64_encode(file_get_contents(public_path('assets/Comforter-Regular.ttf'))) }}") format('truetype');
      font-weight: normal;
      font-style: normal;
    }
    .title-approve {
      background: #fff;
      margin-bottom: -10px;
      z-index: 999 !important;
      opacity: 1.0;
    }
    .approval-body { padding: 8px 13px; }
    .sign-name {
      font-family: "Comforter", cursive;
      font-size: 2.0em;
      font-weight: 200;
    }
    .sign-line {
      border-top: 1px solid black;
      margin-top: -7px;
      margin-left: 22px;
      padding-bottom: 12px;
    }
    .approval-id {
      font-family: "Martian Mono", monospace;
      font-size: 0.9em;
      font-weight: 400;
    }
  </style>
@endpush

@if (isset($withReviewer) && $withReviewer)
  <section id="doc-stamp" class="mt-3 ms-3">     
    <div class="mt-3">
      <div class="row d-flex justify-content-between">
        @if($entity->approvers)
          @foreach($entity->latestApprovals as $approver)
            @switch($approver->type)
              @case('reviewer')
                @if ($entity->isShowSettings($approver->type))
                  <div class="col-auto mb-4">
                    <div class="title-approve text-center fw-bold">
                      REVIEWED
                    </div>
                    @include('_partials.displays.document-stamp-body', [
                      'approver' => $approver
                    ])
                  </div>
                @endif
                @break
              @case('preparer')
                @if ($entity->isShowSettings($approver->type))
                  <div class="col-auto mb-4">
                    <div class="title-approve text-center fw-bold">
                      PREPARED
                    </div>
                    @include('_partials.displays.document-stamp-body', [
                      'approver' => $approver
                    ])
                  </div>
                @endif
                @break
              @case('approver')
                @if ($entity->isShowSettings($approver->type))
                  <div class="col-auto mb-4">
                    <div class="title-approve text-center fw-bold">
                      APPROVED
                    </div>
                    @include('_partials.displays.document-stamp-body', [
                      'approver' => $approver
                    ])
                  </div>
                @endif
                @break
              @default
                @if ($entity->isShowSettings($approver->type))
                  <div class="col-auto mb-4">
                    <div class="title-approve text-center fw-bold">
                      APPROVED
                    </div>
                    @include('_partials.displays.document-stamp-body', [
                      'approver' => $approver
                    ])
                  </div>
                @endif
            @endswitch
          @endforeach
        @endif
      </div>
    </div>
  </section>
@else
  <section id="doc-stamp" class="mt-3 ms-3">
    <div class="mt-3">
      <div class="row d-flex justify-content-between">
        @if($entity->approvers)
          @foreach($entity->approvers as $approver)
            @switch($approver->type)
              @case('preparer')
                @if ($entity->isShowSettings($approver->type))
                  <div class="col-auto mb-4">
                    <div class="title-approve text-center fw-bold">
                      PREPARED
                    </div>
                    @include('_partials.displays.document-stamp-body', [
                      'approver' => $approver
                    ])
                  </div>
                @endif
                @break
              @case('receiver')
                @if ($entity->isShowSettings($approver->type))
                  <div class="col-auto mb-4">
                    <div class="title-approve text-center fw-bold">
                      RECEIVED
                    </div>
                    @include('_partials.displays.document-stamp-body', [
                      'approver' => $approver
                    ])
                  </div>
                @endif
                @break
              @case('approver')
                @if ($entity->isShowSettings($approver->type))
                  <div class="col-auto mb-4">
                    <div class="title-approve text-center fw-bold">
                      APPROVED
                    </div>
                    @include('_partials.displays.document-stamp-body', [
                      'approver' => $approver
                    ])
                  </div>
                @endif
                @break
              @default
                <div class="col-auto mb-4">
                  <div class="title-approve text-center fw-bold">
                    APPROVED
                  </div>
                  @include('_partials.displays.document-stamp-body', [
                    'approver' => $approver
                  ])
                </div>
            @endswitch
          @endforeach
        @endif
      </div>
    </div>
  </section>
@endif


