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
      <th>Variance</th>
      @if ($iso_code !== 'PHP')
        <th>Exchange Rate</th>
        <th>PHP Withdrawal</th>
        <th>PHP Deposit</th>
        <th>PHP Balance</th>
      @endif
      <th>Reference</th>
      <th>Remarks</th>
      <th>Source Doc</th>
      <th>Alternative Doc Reference Link</th>
      <th>Recon Status</th>
      <th>Bank Recon ID</th>
      {{-- <th>Allocated Amount</th> --}}
  </tr>
  </thead>
  <tbody>
  @foreach($rows as $row)
    @php
      $cbalance = $row->previousBalance - $row->withdrawal + $row->deposit;
      $variance = round($row->balance - $cbalance);
    @endphp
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
      <td>
        {{ $row->balance ?? null }}
      </td>
      {{-- Variance --}}
      <td>
        {{ $variance ?? 0 }}
      </td>
      @if ($iso_code !== "PHP")
        {{-- Exchange Rate --}}
        <td>
          {{ $row->conversion_rate }}
        </td>
        {{-- PHP Withdrawal --}}
        <td>
          {{ $row->withdrawal_converted_to_php }}
        </td>
        {{-- PHP Deposit --}}
        <td>
          {{ $row->deposit_converted_to_php }}
        </td>
        {{-- PHP Balance --}}
        <td>
          {{ $row->balance_converted_to_php }}
        </td>
      @endif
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
          @if ($row->bankStatements->first()->attachments()->first()->attachment)
            <a href="{{ route('portal.media-files.retrieve', $row->bankStatements->first()->attachments()->first()->uuid) }}">
              {{ route('portal.media-files.retrieve', $row->bankStatements->first()->attachments()->first()->uuid) }}
            </a>
          @endif
        </td>
        <td>
          @if ($row->bankStatements->first()->attachments()->first() && $row->bankStatements->first()->attachments()->first()->document_link)
            <a href="{{ $row->bankStatements->first()->attachments()->first()->document_link }}">
              {{ $row->bankStatements->first()->attachments()->first()->document_link }}
            </a>
          @endif
        </td>
      @else
        <td></td>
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