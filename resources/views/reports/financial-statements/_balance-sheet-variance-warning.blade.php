@if (! $isBalanceSheetBalanced)
    <div class="alert alert-warning balance-sheet-variance-warning" role="alert">
        <strong>Out of balance for the following period(s):</strong>
        <ul class="mb-0 mt-2">
            @foreach ($comparisonPeriods as $periodIndex => $period)
                @php($variance = $balanceSheetVariances[$periodIndex] ?? 0.0)
                @if ($variance !== 0.0)
                    <li>{{ $period['label'] }}</li>
                @endif
            @endforeach
        </ul>
    </div>
@endif
