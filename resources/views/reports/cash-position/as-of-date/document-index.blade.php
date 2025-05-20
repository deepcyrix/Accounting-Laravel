<style>
  /* Basic style for the document */
  body {
      font-family: Arial, sans-serif;
  }

  .card {
      border: 1px solid #ddd;
      margin-bottom: 20px;
  }

  .table {
      width: 100%;
      border-collapse: collapse;
      table-layout: fixed;
  }

  .table th, .table td {
      /* border: 1px solid #ddd; */
      padding: 0.5rem;
      /* text-align: left; */
  }

  .table th {
      /* background-color: #f4f4f4; */
  }

  .text-center {
      text-align: center;
  }

  .text-end {
      text-align: right;
  }

  .ar-total-amt {
      font-weight: bold;
  }

  .fs-6 {
      font-size: 12px;
  }

  .pe-4 {
      padding-right: 4px;
  }

  .dtheader {
    max-width: 100px;
    /* overflow: hidden; */
    word-wrap: break-word; 
    white-space: normal;
  }
  

  .ar-total {
    text-align: right;
  }
  .page-break {
      page-break-after: always;
      /* page-break-before: always; */
  }
</style>

@php
  $endingTotal = 0;
@endphp
  <div class="page-break">
    <table id="tbl-rolling-cf" class="table card-table table-vcenter text-nowrap">
      <thead>
        <tr>
          <th class="dtheader">Bank Account</th>
          <th class="dtheader">Status</th>
          <th class="dtheader">Balance</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($bankAccounts as $bankAccount)
          @php
            $status = $dayBalances[$bankAccount->id]['status'];
            $balance = $dayBalances[$bankAccount->id]['balance'];
          @endphp
          @if ($balance > 0)
            <tr>
              <td style="text-align: center">
                {{ $bankAccount->bank_filter }}
                @if($status === 'unreconciled')
                  <span class="text-yellow">*</span>
                @endif
              </td>
              <td style="text-align: center">{{ ucfirst($status) }}</td>
              <td style="text-align: center" class="{{ $status === 'reconciled' ? '' : ($status === 'beginning' ? 'text-primary' : 'text-yellow') }}">
                {{ format2Dec($balance) }}
              </td>
            </tr>
          @endif
        @endforeach
      </tbody>
      <tfoot>
        <tr>
          <td colspan="2" style="text-align: right">Ending Balance</td>
          @php
            $status = $totalBalances['status'];
          @endphp
          <td style="text-align: center" class="{{ ($status === 'reconciled' || $status === 'beginning') ? '' : 'text-yellow'}}">
            <h2>{{ format2Dec($totalBalances['total']) }}</h2>
          </td>
        </tr>
      </tfoot>
    </table>
    <div class="cash-pos-legend text-end my-2"><span class="text-primary">*Beginning Balance</span></div>
    <div class="cash-pos-legend text-end my-2"><span class="text-yellow">*Pending Bank Recon</span></div>
  </div>

