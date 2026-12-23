@foreach ($comparisonPeriods as $periodIndex => $period)
    @php($balance = $balances[$periodIndex] ?? 0)
    <td class="text-end" style="white-space: nowrap;{{ $balance < 0 ? ' color: #dc3545;' : '' }} {{ $cellStyle ?? '' }}">
        {{ moneyFormat($balance, false, false) }}
    </td>
@endforeach
@foreach ($cashFlowComparisonPeriods as $changeIndex => $period)
    @php($change = $changes[$changeIndex] ?? 0)
    <td class="text-end" style="white-space: nowrap;{{ $change < 0 ? ' color: #dc3545;' : '' }} {{ $cellStyle ?? '' }}">
        {{ moneyFormat($change, false, false) }}
    </td>
@endforeach
