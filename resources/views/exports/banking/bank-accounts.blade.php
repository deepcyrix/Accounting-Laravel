<table>
  <thead>
  <tr>
      <th>Bank</th>
      <th>Account Number</th>
      <th>Routing Number</th>
      <th>Account Type</th>
      <th>Label</th>
      <th>Currency</th>
      <th>Balance</th>
  </tr>
  </thead>
  <tbody>
  @foreach($rows as $row)
      <tr>
        <td>{{ $row->bank->name }}</td>
        <td>{{ $row->bank_filter }}</td>
        <td>{{ $row->routing_number }}</td>
        <td>{{ $row->accountType->name }}</td>
        <td>{{ $row->label }}</td>
        <td>{{ $row->currency->country_symbol }}</td>
        <td>{{ $row->latest_entry?->balance }}</td>
      </tr>
  @endforeach
  </tbody>
</table>