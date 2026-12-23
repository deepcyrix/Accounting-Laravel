<div class="container-fluid">
    <div class="card mb-3">
        <div class="card-body">
            <div class="fw-bold text-uppercase">{{ $organization->name }}</div>
            <h1 class="h2 mb-1">{{ $statementTitle }}</h1>
            <div>{{ $periodDescription }}</div>
            <div class="text-muted mt-1">
                Selected COA level: {{ $coaLevel }}. Account breakdowns will be populated after account mapping.
            </div>
        </div>
    </div>

    {{-- <div class="alert alert-info" role="status">
        <strong>Draft layout:</strong> {{ $draftMessage ?? 'Amounts and account breakdowns are pending account mapping.' }}
    </div> --}}
</div>
