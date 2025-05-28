<table>
  <thead>
  <tr>
      <th>Bank Account</th>
      <th>Code</th>
      <th>Transaction Date</th>
      <th>Description</th>
      <th>Withdrawal</th>
      <th>Deposit</th>
      <th>Balance</th>
      {{-- <th>VAT Input</th>
      <th>VAT Output</th> --}}
      <th>Reference</th>
      <th>Remarks</th>
      <th>Source Doc</th>
      <th>Recon Status</th>
      <th>Bank Recon ID</th>
      {{-- <th>Allocated Amount</th> --}}
  </tr>
  </thead>
  <tbody>
  @foreach($rows as $row)
      <tr>
          {{-- Bank Account --}}
          <td>{{ $row->bankAccount?->bank_filter }}</td>
          {{-- Code --}}
          <td>{{ $row->code }}</td>
          {{-- Transaction Date --}}
          <td>{{ date('m/d/Y', strtotime($row->date)) }}</td>
          {{-- Description --}}
          <td>{{ $row->desc ?? null }}</td>
          {{-- Withdrawal --}}
          <td>{{ $row->withdrawal ?? null }}</td>
          {{-- Deposit --}}
          <td>{{ $row->deposit ?? null }}</td>
          {{-- Balance --}}
          <td bgcolor="#00FFFF">
            {{ $row->balance ?? null }}
          </td>
          <!-- VAT Input -->
          {{-- <td>{{ $row->vat_input ?? null }}</td>
          <!-- VAT Output -->
          <td>{{ $row->vat_output ?? null }}</td> --}}
          {{-- Reference --}}
          <td>{{ $row->reference ?? null }}</td>
          {{-- Remarks --}}
          <td>{{ $row->remarks ?? null }}</td>
          {{-- Source Doc --}}
          @if($row->bankStatements->count() > 0)
            <td>
              <a href="{{ route('portal.media-files.retrieve', $row->bankStatements->first()->attachments()->first()->uuid) }}">
                {{ route('portal.media-files.retrieve', $row->bankStatements->first()->attachments()->first()->uuid) }}
              </a>
            </td>
          @else
            <td></td>
          @endif
          {{-- Recon Status --}}
          <td>
            {{ ucfirst($row?->recon_status) ?? null }}
          </td>
          {{-- Bank Recon ID --}}
          <td>
            {{ $row->bankRecon?->code ?? null }}
          </td>
          {{-- Allocated Amount --}}
          {{-- <td>
            {{ $row->pivot?->allocated_amount ?? null }}
          </td> --}}
      </tr>
  @endforeach
  </tbody>
</table>