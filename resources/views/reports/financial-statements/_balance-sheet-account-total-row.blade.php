<tr class="fw-bold">
    <td style="border-top: 2px solid #212529; border-bottom: 1px solid #212529; overflow-wrap: anywhere;">
        Total {{ $account['label'] }}
    </td>
    <td style="border-top: 2px solid #212529; border-bottom: 1px solid #212529; white-space: nowrap;"></td>
    @foreach ($comparisonPeriods as $periodIndex => $period)
        @php($balance = $account['balances'][$periodIndex] ?? 0)
        <td class="text-end" style="border-top: 2px solid #212529; border-bottom: 1px solid #212529; white-space: nowrap;{{ $balance < 0 ? ' color: #dc3545;' : '' }}">
            {{ $excelExport ? $balance : moneyFormat($balance, false, false) }}
        </td>
    @endforeach
</tr>
