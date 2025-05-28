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
@include('reports.aging-report.ar-layout')
@php
  $endingTotal = 0;
@endphp
@foreach ($bankAccounts as $bankAccount)
  <div class="page-break">
    <h2>
      {{ $bankAccount->bank_filter }} 
      @php
        $statuses = collect();
        foreach($endOfRanges as $date){
          $statuses->push($dayBalances[$date][$bankAccount->id]['account_status']);
        }
        $containsUnrecon = $statuses->contains(fn($status) => in_array($status, ['unreconciled']));
      @endphp
      @if($containsUnrecon)
        <span class="text-yellow">*</span>
      @endif
    </h2>
    <div class="card">
    <table id="tbl-rolling-cf" class="table card-table table-vcenter text-nowrap">
      <thead>
        <tr>
          <th class="dtheader">Date</th>
          <th class="dtheader">Status</th>
          <th class="dtheader">Balance</th>
        </tr>
      </thead>
      <tbody>
        @foreach($endOfRanges as $date)
          @php
            $status = $dayBalances[$date][$bankAccount->id]['status'];
            $balance = $dayBalances[$date][$bankAccount->id]['balance'];
            if ($balance > 0) {
              $endingTotal = $balance;
            }
          @endphp
          @if ($balance > 0)
            <tr class="{{ $status === 'reconciled' ? '' : ($status === 'beginning' ? 'text-primary' : 'text-yellow') }}">
              <td class="text-center">{{ date('M d Y', strtotime($date)) }}</td>
              <td style="text-align: center">{{ ucfirst($status) }}</td>
              <td style="text-align: center">{{ format2Dec($balance) }}</td>
            </tr>
          @endif
        @endforeach
      </tbody>
      <tfoot>
        <tr>
          <td colspan="2" style="text-align: right">Ending Balance</td>
          <td style="text-align: center">
            <h2>{{ format2Dec($endingTotal) }}</h2>
          </td>
        </tr>
      </tfoot>
    </table>
    </div>
    <div class="cash-pos-legend text-end my-2"><span class="text-primary">*Beginning Balance</span></div>
    <div class="cash-pos-legend text-end my-2"><span class="text-yellow">*Pending Bank Recon</span></div>
  </div>
@endforeach
<div>
  <h2>Total Ending Balance Per Date Range</h2>
  <div class="card">
    <table id="tbl-rolling-cf" class="table card-table table-vcenter text-nowrap">
      <thead>
        <tr>
          <th class="dtheader">Date</th>
          <th class="dtheader">Total Balance</th>
        </tr>
      </thead>
      <tbody>
        @foreach($endOfRanges as $date)
          @php
            $status = $totalBalances[$date]['status'];
          @endphp
          <tr class="{{ ($status === 'reconciled' || $status === 'beginning') ? '' : 'text-yellow'}}">
            <td class="text-center">{{ date('M Y', strtotime($date)) }}</td>
            <td style="text-align: center">
              {{ format2Dec($totalBalances[$date]['total']) }}
            </td>
          </tr>
        @endforeach
      </tbody>
      <tfoot>
        <tr>
          <td></td>
          <td></td>
        </tr>
      </tfoot>
    </table>
  </div>
  <div class="cash-pos-legend text-end my-2"><span class="text-yellow">*Pending Bank Recon</span></div>
</div>

