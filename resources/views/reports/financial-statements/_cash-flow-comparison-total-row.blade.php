<tr class="fw-bold">
    <td style="border-top: 1px solid #6c757d; overflow-wrap: anywhere;">{{ $label }}</td>
    @include('reports.financial-statements._cash-flow-comparison-cells', [
        'balances' => $balances,
        'changes' => $changes,
        'cellStyle' => 'border-top: 1px solid #6c757d;',
    ])
</tr>
