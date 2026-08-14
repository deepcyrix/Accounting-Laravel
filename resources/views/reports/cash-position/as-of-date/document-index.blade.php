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
      page-break-after: auto;
      /* page-break-before: always; */
  }
</style>
@include('reports.aging-report.ar-layout')
@php
  $endingTotal = 0;
@endphp
  <div class="page-break">
    <div class="card mb-3 bg-white">
    <table id="tbl-rolling-cf" class="table card-table table-vcenter text-nowrap">
      <thead>
        <tr>
          <th class="dtheader">Bank Account Number</th>
          <th class="dtheader">Bank Account Purpose</th>
          <th class="dtheader" style="text-align: right">Balance</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($bankAccounts as $bankAccount)
          @php
            $balance = $dayBalances[$bankAccount->id]['balance'];
          @endphp
          @if ($balance > 0)
            <tr>
              <td style="text-align: center" class="text-primary">
                <h3>{{ $bankAccount->bank_filter }}</h3>
                {{-- @if($status === 'unreconciled')
                  <span class="text-yellow">*</span>
                @endif --}}
              </td>
              <td class="wrap-requestor">
                {{ $bankAccount->description }}
              </td>
              <td style="text-align: right;">
                <h3>{{ numReport($balance) }}</h3>
              </td>
            </tr>
          @endif
        @endforeach
      </tbody>
      <tfoot>
        <tr>
          <td colspan="2" style="text-align: right">Total Balance</td>
          <td style="text-align: right">
            <h2>{{ numReport($totalBalances['total']) }}</h2>
          </td>
        </tr>
      </tfoot>
    </table>
    </div>
    <div class="cash-pos-legend text-end my-2"><span class="text-muted">Amounts in PHP</span></div>
  </div>

