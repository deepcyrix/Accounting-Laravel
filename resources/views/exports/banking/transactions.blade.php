<table>
  <thead>
  <tr>
      <th>Bank Account</th>
      <th>Code</th>
      <th>Transaction Date</th>
      <th>Description</th>
      <th>Withdrawal</th>
      <th>Deposit</th>
      <th>VAT Input</th>
      <th>VAT Output</th>
      <th>Reference</th>
      <th>Remarks</th>
      <th>Balance</th>
      <th>Bank Statement File</th>
  </tr>
  </thead>
  <tbody>
  @foreach($rows as $row)
      <tr>
          <td>{{ $row->bankAccount?->bank_filter }}</td>
          <td>{{ $row->code }}</td>
          <td>{{ date('m/d/Y', strtotime($row->date)) }}</td>
          <td>{{ $row->desc ?? null }}</td>
          <td>{{ $row->withdrawal ?? null }}</td>
          <td>{{ $row->deposit ?? null }}</td>
          <td>{{ $row->vat_input ?? null }}</td>
          <td>{{ $row->vat_output ?? null }}</td>
          <td>{{ $row->reference ?? null }}</td>
          <td>{{ $row->remarks ?? null }}</td>
          <td bgcolor="#00FFFF">
            {{ $row->balance ?? null }}
          </td>
          @if($row->hasBankStatementFile())
            <td>
              <a href="{{ route('portal.media-files.retrieve', $row->hasBankStatementFile()->uuid) }}">
                {{ route('portal.media-files.retrieve', $row->hasBankStatementFile()->uuid) }}
              </a>
            </td>
          @else
            <td></td>
          @endif
      </tr>
  @endforeach
  </tbody>
</table>