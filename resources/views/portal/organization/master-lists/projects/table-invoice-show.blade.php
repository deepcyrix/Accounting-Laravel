<div class="table-responsive">
  <table id="tbl-billing-payment" class="table card-table text-nowrap table-bordered">
    <thead>
      <tr class="sub-tblheader">
        <th>INVID</th>
        <th>Category</th>
        <th>Invoice Date</th>
        <th>Invoice Due Date</th>
        <th>Invoice Status</th>
        <th class="text-end">Paid to Date</th>
        <th class="text-end">Outstanding Balance</th>
        <th class="text-center">Aging Days</th>
      </tr>
    </thead>
    <tbody id="entitybody">
      @forelse ($allInvoices as $inv)
        @php
          $route = 'sales-invoices';
          if($inv['invoice']?->category == 'service'){
            $route = 'service-invoices';
          }
        @endphp
        <tr>
          <td><a href="{{ route(userside().".$route.show",encrypt($inv->code)) }}">{{ $inv->code }}</a></td>
          <td class="text-center">{{ ucfirst($inv->category) }}</td>
          <td class="text-center">{{ date('M d, Y', strtotime($inv->inv_date)) }}</td>
          <td class="text-center">{{ date('M d, Y', strtotime($inv->due_date)) }}</td>
          <td>
            @switch($inv->currentStatus()?->name)
              @case('Sent to client')
                <span class="badge badge-outline text-success text-capitalize fw-normal fs-6">Sent to client</span>
                @break
              @case('Partially collected')
                <span class="badge badge-outline text-primary text-capitalize fw-normal fs-6">Partially collected</span>
                @break
              @case('Fully collected')
                <span class="badge badge-outline text-warning text-capitalize fw-normal fs-6">{{ $inv->tax_code_id? 'Tax Certificate Receivable': 'Fully collected'}}</span>
                @break
              @case('Tax certificate on-hand')
                <span class="badge badge-outline text-warning text-capitalize fw-normal fs-6">Tax certificate on-hand</span>
                @break
              @default
                <span class="badge badge-outline text-info text-capitalize fw-normal fs-6">Draft</span>
            @endswitch
          </td>
          <td class="text-end">
            @if ($inv->currentStatus()?->name == 'Draft')
              <span class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6">Unbilled</span>
            @else
              {{ format2dec($inv->ptd) }}
            @endif
          </td>
          <td class="text-end">
            @if ($inv->currentStatus()?->name == 'Draft')
              <span class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6">Unbilled</span>
            @else
              {{ format2dec($inv->balance) }}
            @endif
          </td>
          <td class="text-center">
            @if ($inv->currentStatus()?->name == 'Fully collected' || $inv->currentStatus()?->name == 'Tax certificate on-hand')
              <span class="badge badge-link bg-green-lt text-capitalize fw-normal fs-6">Fully Paid</span>
            @elseif($inv->currentStatus()?->name == 'Draft')
              <span class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6">Unbilled</span>
            @else
              {{ daysPastDue($inv->due_date, date('Y-m-d')) ?? 0 }}
            @endif
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="10">
            @include('portal.organization.master-lists.projects.empty-table')
          </td>
        </tr>
      @endforelse
    </tbody>
  </table>
  <div class="pt-2 m-1">
    {!! $allInvoices->render() !!}
  </div>
</div>
