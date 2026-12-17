@php
    $periods = $periods ?? [];
    $periodPrefills = $periodPrefills ?? [];
    $incompleteRows = $incompleteRows ?? [];
    $showPeriodColumn = $showPeriodColumn ?? true;
    $groupByQuarter = $groupByQuarter ?? false;
    $totalIncomplete = (int) ($incompleteCount ?? collect($periodPrefills)->sum(fn ($p) => count($p['incomplete_rows'] ?? [])));
    $flatIncomplete = collect($periodPrefills)->flatMap(function ($p, $pi) use ($periods) {
        return collect($p['incomplete_rows'] ?? [])->map(function ($row) use ($pi, $periods) {
            $row['_period_label'] = $periods[$pi]['label'] ?? ('Quarter '.($pi + 1));
            return $row;
        });
    })->values()->all();
    if (empty($flatIncomplete) && ! empty($incompleteRows)) {
        $flatIncomplete = collect($incompleteRows)->map(function ($row) use ($periods) {
            if (! isset($row['_period_label']) && isset($row['_period_index'])) {
                $pi = $row['_period_index'];
                $row['_period_label'] = $periods[$pi]['label'] ?? ('Quarter '.($pi + 1));
            }
            return $row;
        })->values()->all();
    }
    $colspan = $showPeriodColumn ? 10 : 9;
@endphp

@if ($totalIncomplete > 0)
    <div class="alert alert-warning d-flex align-items-center justify-content-between py-2 mb-2" role="alert">
        <span>
            {{ $totalIncomplete }} incomplete {{ $totalIncomplete === 1 ? 'entry was' : 'entries were' }}
            excluded because they are missing a TIN or address.
        </span>
        <button class="btn btn-sm btn-outline-warning ms-3" type="button" data-bs-toggle="collapse"
            data-bs-target="#incomplete-data" aria-expanded="false" aria-controls="incomplete-data">
            Show excluded entries
        </button>
    </div>
    <div class="collapse mb-2" id="incomplete-data">
        <div class="card">
            <div class="table-responsive">
                <table class="table card-table table-vcenter text-nowrap datatable mb-0">
                    <thead>
                        <tr>
                            @if($showPeriodColumn)
                                <th>Period</th>
                            @endif
                            <th>Taxable Month</th>
                            <th>Sequence No</th>
                            <th>TIN</th>
                            <th>Company Name</th>
                            <th>Last Name</th>
                            <th>First Name</th>
                            <th>Middle Name</th>
                            <th>Address</th>
                            <th>Missing Data</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($groupByQuarter)
                            @foreach (($periods ?? []) as $pi => $period)
                                @php
                                    $quarterIncompleteRows = data_get($periodPrefills, $pi.'.incomplete_rows', []);
                                    $quarterIncompleteCount = count($quarterIncompleteRows);
                                @endphp
                                @if ($quarterIncompleteCount > 0)
                                    <tr style="background-color:#f8fafc;">
                                        <td colspan="{{ $colspan }}" class="fw-semibold">
                                            {{ $period['label'] ?? ('Quarter '.($pi + 1)) }}
                                            <span class="text-muted fw-normal ms-2">({{ $quarterIncompleteCount }} {{ $quarterIncompleteCount === 1 ? 'entry' : 'entries' }})</span>
                                        </td>
                                    </tr>
                                    @foreach ($quarterIncompleteRows as $row)
                                        <tr>
                                            @if($showPeriodColumn)
                                                <td>{{ $period['label'] ?? '' }}</td>
                                            @endif
                                            <td>{{ $row['taxable_month'] ?? '' }}</td>
                                            <td>{{ $row['sequence_no'] ?? '' }}</td>
                                            <td>{{ $row['tin'] ?? '' }}</td>
                                            <td>{{ $row['company_name'] ?? '' }}</td>
                                            <td>{{ $row['last_name'] ?? '' }}</td>
                                            <td>{{ $row['first_name'] ?? '' }}</td>
                                            <td>{{ $row['middle_name'] ?? '' }}</td>
                                            <td>{{ $row['address'] ?? '' }}</td>
                                            <td>{{ implode(', ', $row['missing_fields'] ?? []) }}</td>
                                        </tr>
                                    @endforeach
                                @endif
                            @endforeach
                        @else
                            @forelse ($flatIncomplete as $row)
                                <tr>
                                    @if($showPeriodColumn)
                                        <td>{{ $row['_period_label'] ?? '' }}</td>
                                    @endif
                                    <td>{{ $row['taxable_month'] ?? '' }}</td>
                                    <td>{{ $row['sequence_no'] ?? '' }}</td>
                                    <td>{{ $row['tin'] ?? '' }}</td>
                                    <td>{{ $row['company_name'] ?? '' }}</td>
                                    <td>{{ $row['last_name'] ?? '' }}</td>
                                    <td>{{ $row['first_name'] ?? '' }}</td>
                                    <td>{{ $row['middle_name'] ?? '' }}</td>
                                    <td>{{ $row['address'] ?? '' }}</td>
                                    <td>{{ implode(', ', $row['missing_fields'] ?? []) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ $colspan }}" class="text-center text-muted py-3">No incomplete entries.</td>
                                </tr>
                            @endforelse
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endif
