<table>
  <thead>
  <tr>
      <th>Code</th>
      <th>Name</th>
      <th>Amount</th>
      <th>Unit</th>
      <th>Quantity</th>
      <th>Kind</th>
      <th>VAT Type</th>
      <th>Description</th>
  </tr>
  </thead>
  <tbody>
  @foreach($rows as $row)
    <tr>
      <td>{{ $row->code ?? null }}</td>
      <td>{{ $row->name ?? null }}</td>
      <td>{{ $row->amount ?? null }}</td>
      <td>{{ $row->unit ?? null }}</td>
      <td>{{ $row->duration ?? null }}</td>
      <td>{{ $row->kind ?? null }}</td>
      <td>{{ $row->vat_type ?? null }}</td>
      <td>{{ $row->description ?? null }}</td>
    </tr>
  @endforeach
  </tbody>
</table>
