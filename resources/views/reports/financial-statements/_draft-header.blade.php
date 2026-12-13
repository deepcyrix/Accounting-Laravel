<div class="container-fluid">
    <div class="card mb-3">
        <div class="card-body">
            <div class="fw-bold text-uppercase">{{ $organization->name }}</div>
            <h1 class="h2 mb-1">{{ $statementTitle }}</h1>
            <div>{{ $periodDescription }}</div>
        </div>
    </div>

    <div class="alert alert-info" role="status">
        <strong>Draft layout:</strong> amounts are intentionally blank until accounts are mapped to these statement lines.
    </div>
</div>
