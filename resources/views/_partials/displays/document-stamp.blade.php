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
            <div class="col-auto mb-4">
              <div class="title-approve text-center fw-bold">
                <span class="bg-white p-2">
                  @switch($approver->type)
                    @case('reviewer')
                      REVIEWED
                      @break
                    @case('preparer')
                      PREPARED
                    @break

                    @default
                      APPROVED
                  @endswitch
                </span>
              </div>
              <div class="approval-body">
                <div><span class="fw-bold">By: </span>
                  <span class="sign-name">{{ $approver->creator?->full_name }}</span>
                </div>
                <div class="sign-line"></div>
                {{-- @if (isset($approver->position) )
                  <div><span class="fw-bold">Position: </span>
                    {{ $approver->position }}
                  </div>
                @endif --}}
                <div><span class="fw-bold"> SIG ID: </span>
                  <span class="approval-id"> {{ $approver->code }}</span>
                </div>
                <div><span class="fw-bold">Date: </span>
                  {{ date('M d, Y h:i A', strtotime($approver->date_approved)) }}
                </div>
              </div>
            </div>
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
            <div class="col-auto mb-4">
              <div class="title-approve text-center fw-bold">
                <span class="bg-white p-2">
                  @switch($approver->type)
                    @case('preparer')
                    PREPARED
                    @break
                  @default
                    @if (isset($isCustom) && $isCustom)
                      {{ $customTitle }}
                    @else
                      APPROVED
                    @endif
                  @endswitch
                </span>
              </div>
              <div class="approval-body">
                <div><span class="fw-bold">By: </span>
                  <span class="sign-name">{{ $approver->creator?->full_name }}</span>
                </div>
                <div class="sign-line"></div>
                {{-- @if (isset($approver->position) )
                  <div><span class="fw-bold">Position: </span>
                    {{ $approver->position }}
                  </div>
                @endif --}}
                <div><span class="fw-bold"> SIG ID: </span>
                  <span class="approval-id"> {{ $approver->code }}</span>
                </div>
                <div><span class="fw-bold">Date: </span>
                  {{ date('M d, Y h:i A', strtotime($approver->date_approved)) }}
                </div>
              </div>
            </div>
          @endforeach
        @endif
      </div>
    </div>
  </section>
@endif


