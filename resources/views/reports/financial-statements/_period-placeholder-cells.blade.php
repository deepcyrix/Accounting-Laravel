@foreach ($comparisonPeriods as $period)
    <td class="text-end">&mdash;</td>
    @if ($showPercentages ?? false)
        <td class="text-end">&mdash;</td>
    @endif
@endforeach
