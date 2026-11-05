@php
    $checklist = $checklist ?? null;
    $checklistStatus = $checklistStatus ?? 'this status';
    $checklistKind = $checklistKind ?? 'trail';
@endphp

@if ($checklist !== null)
    <div class="audit-trail-checklist mb-3" style="background:#eff6ff;border:1px solid #bfdbfe;border-left:4px solid #3b82f6;border-radius:6px;padding:10px 12px;color:#1e3a8a;" role="note">
        <div class="fw-bold mb-2">Checklist for {{ $checklistStatus }}</div>

        @if (empty($checklist))
            <div class="small">No {{ $checklistKind }} requirements yet.</div>
        @else
            <div class="row g-2">
                @foreach ($checklist as $item)
                    <div class="col-md-6">
                        <label class="d-flex align-items-center gap-2 mb-0">
                            <input type="checkbox" class="form-check-input m-0" disabled @checked(! empty($item['checked']))>
                            <span>{{ $item['label'] }}</span>
                        </label>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endif
