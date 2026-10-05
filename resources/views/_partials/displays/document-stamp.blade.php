@push('styles')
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

@php
  $stampConfig = $stampConfig ?? resolveStampConfig(
      $entity->document_type,
      $entity->organization_id,
      null,
      true
  );

  $showField = function (?string $type) use ($stampConfig): bool {
      $key = documentStampTypeKey($type);

      return $key !== null && ! empty($stampConfig[$key]);
  };

  $reviewerApprovals = function (?string $type): ?string {
      return match ($type) {
          'reviewer' => 'REVIEWED',
          'preparer' => 'PREPARED',
          'approver' => 'APPROVED',
          default => null,
      };
  };

  $standardApprovals = function (?string $type): ?string {
      return match ($type) {
          'preparer' => 'PREPARED',
          'receiver' => 'RECEIVED',
          'approver' => 'APPROVED',
          default => null,
      };
  };
@endphp

@php
  $stampApprovals = (isset($withReviewer) && $withReviewer)
      ? $entity->latestApprovals
      : $entity->approvers;

  $headingFor = (isset($withReviewer) && $withReviewer)
      ? $reviewerApprovals
      : $standardApprovals;

  $visibleApprovals = $stampApprovals
      ->map(fn ($approver) => [
          'approver' => $approver,
          'heading' => $headingFor($approver->type),
      ])
      ->filter(fn (array $candidate): bool =>
          $candidate['heading'] !== null && $showField($candidate['approver']->type)
      )
      ->values();
@endphp

@if ($visibleApprovals->isNotEmpty())
  <section id="doc-stamp" class="mt-3 ms-3">
    <div class="mt-3">
      <div class="row d-flex justify-content-between">
        @foreach ($visibleApprovals as $visible)
          <div class="col-auto mb-4">
            <div class="title-approve text-center fw-bold">
              {{ $visible['heading'] }}
            </div>
            @include('_partials.displays.document-stamp-body', [
              'approver' => $visible['approver']
            ])
          </div>
        @endforeach
      </div>
    </div>
  </section>
@endif


