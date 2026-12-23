@foreach ($comparisonPeriods as $periodIndex => $period)
    @php($balance = $balances[$periodIndex] ?? 0)
    @php($percentage = $percentages[$periodIndex] ?? 0)
    <td class="text-end" style="white-space: nowrap; {{ $cellStyle ?? '' }}">{{ ($excelExport ?? false) ? $balance : moneyFormat($balance, false, true) }}</td>
    <td class="text-end" style="white-space: nowrap; {{ $cellStyle ?? '' }}">
        {{ ($excelExport ?? false) ? $percentage : number_format($percentage, 1).'%' }}
    </td>
@endforeach