<table>
  <thead>
  <tr>
      <th>Code</th>
      <th>Company</th>
      <th>First Name</th>
      <th>Middle Name</th>
      <th>Last Name</th>
      <th>Email</th>
      <th>Contact Num</th>
      <th>TIN</th>
      <th>Bank Type</th>
      <th>Bank Name</th>
      <th>Bank Number</th>
      <th>Address ID</th>
      <th>Address Type</th>
      <th>Line 1</th>
      <th>Line 2</th>
      <th>City</th>
      <th>Region</th>
      <th>Country</th>
      <th>Zip</th>
      <th>Set As Default Address(yes or no)</th>
      <th>Organization</th>
  </tr>
  </thead>
  <tbody>
  @foreach($rows as $row)
    @if ($row->addresses()->count() !== 0)
      @foreach ($row->addresses()->get() as $address) 
        <tr>
          <td>{{ obfuscate($row->code) ?? null }}</td>
          <td>{{ $row->company_name ?? null }}</td>
          <td>{{ $row->first_name ?? null }}</td>
          <td>{{ $row->middle_name ?? null }}</td>
          <td>{{ $row->last_name }}</td>
          <td>{{ $row->email ?? null }}</td>
          <td>{{ $row->contact_num ?? null }}</td>
          <td>{{ $row->tin }}</td>
          <td>{{ $row->bank_type }}</td>
          <td>{{ $row->bank_name }}</td>
          <td>{{ $row->bank_number }}</td>
          <td>{{ obfuscate($address->id) ?? null }}</td>
          <td>{{ $address->type ?? null }}</td>
          <td>{{ $address->line ?? null }}</td>
          <td>{{ $address->line2 ?? null }}</td>
          <td>{{ $address->city ?? null }}</td>
          <td>{{ $address->region ?? null }}</td>
          <td>{{ $address->country ?? null }}</td>
          <td>{{ $address->zip ?? null }}</td>
          <td>{{ $address->is_active == 1 ? 'yes' : 'no' }}</td>
          <td>{{ $row->organization->name ?? null }}</td>
        </tr>
      @endforeach
    @else
      <tr>
        <td>{{ obfuscate($row->code) ?? null }}</td>
        <td>{{ $row->company_name ?? null }}</td>
        <td>{{ $row->first_name ?? null }}</td>
        <td>{{ $row->middle_name ?? null }}</td>
        <td>{{ $row->last_name }}</td>
        <td>{{ $row->email ?? null }}</td>
        <td>{{ $row->contact_num ?? null }}</td>
        <td>{{ $row->tin }}</td>
        <td>{{ $row->bank_type }}</td>
        <td>{{ $row->bank_name }}</td>
        <td>{{ $row->bank_number }}</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td>{{ $row->organization->name ?? null }}</td>
      </tr>
    @endif
  @endforeach
  </tbody>
</table>