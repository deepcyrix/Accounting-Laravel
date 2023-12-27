<style>
.thead th{
  background-color:#f4f7fb !important; 
  color:#206bc4;
  text-align: center;
  width:100px;
}
</style>
<div class="text-center loader-per none" id="loader-per" style="display:none;">
  <div class="spinner-grow text-blue" role="status"></div><br>
  Loading..
</div>
<table id="main-table-allbank" class="main-table-allbank table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
  <tbody>
   <tr class="thead">
      <th data-column="bank-account">*Amounts in PHP</th>
      @php
        $currentYear = null;
        $colspan = 0;
        $previousYear = null;
      @endphp
      @forelse ($allBankBalances as $bankBalance)
        @php
          $year = date('Y', strtotime($bankBalance->date));
          $colspan++;
        @endphp
        @if ($year !== $currentYear)
          @if ($currentYear)
            <th colspan="{{ $colspan }}" data-column="week-header">
              @if ($previousYear !== $currentYear)
                {{ $currentYear }}
              @endif
            </th>
          @endif
          @php
            $previousYear = $currentYear;
            $currentYear = $year;
            $colspan = 1;
          @endphp
        @endif
        @empty
        <td rowspan="6" colspan="5"style="text-align: center;"> 
          @include('_partials.empty-state')
        </td>
      @endforelse
      @if ($currentYear)
        <th colspan="{{ $colspan }}" data-column="week-header">
          @if ($previousYear !== $currentYear)
            {{ $currentYear }}
          @endif
        </th>
      @endif
    </tr>
    <tr class="thead">
      <th data-column="bank-account"></th>
      @php
        $currentYear = null;
      @endphp
      @foreach ($allBankBalances as $bankBalance)
        @php
          $year = date('Y', strtotime($bankBalance->date));
        @endphp
        @if ($year !== $currentYear)
          @if ($currentYear)
            @if ($previousYear !== $currentYear)
              <th colspan="{{ $colspan }}" data-column="week-header"></th>
            @endif
            @php
              $colspan = 1;
            @endphp
          @endif
          @php
            $currentYear = $year;
          @endphp
        @endif
        <th data-column="bank-date">{{ date('M d', strtotime($bankBalance->date)) }}</th>
      @endforeach
      @if ($currentYear)
        @if ($previousYear !== $currentYear)
          <th colspan="{{ $colspan }}" data-column="week-header"></th>
        @endif
      @endif
    </tr>
    <tr>
      <th data-column="bank-account">Beginning Balance</th>
      @php
        $currentYear = null;
      @endphp
      @forelse ($allBankBalances as $bankBalance)
        @php
          $year = date('Y', strtotime($bankBalance->date));
        @endphp
        @if ($year !== $currentYear)
          @if ($currentYear)
            @if ($previousYear !== $currentYear)
              <td colspan="{{ $colspan }}" data-column="week-header"></td>
            @endif
            @php
              $colspan = 1;
            @endphp
          @endif
          @php
            $currentYear = $year;
          @endphp
        @endif
        <td data-column="bank-date">
          {{ numReport($bankBalance->beginning_balance) }}
        </td>
        @empty
      @endforelse
      @if ($currentYear)
        @if ($previousYear !== $currentYear)
          <td colspan="{{ $colspan }}" data-column="week-header"></td>
        @endif
      @endif
    </tr>
    <tr>
      <th data-column="bank-account" class="vertical-header-column">Total Deposits</th>
      @php
        $currentYear = null;
      @endphp
      @foreach ($allBankBalances as $bankBalance)
        @php
          $year = date('Y', strtotime($bankBalance->date));
        @endphp
        @if ($year !== $currentYear)
          @if ($currentYear)
            @if ($previousYear !== $currentYear)
              <td colspan="{{ $colspan }}" data-column="week-header"></td>
            @endif
            @php
              $colspan = 1;
            @endphp
          @endif
          @php
            $currentYear = $year;
          @endphp
        @endif
        <td data-column="bank-date">
          {{ numReport($bankBalance->deposits) }}
        </td>
      @endforeach
      @if ($currentYear)
        @if ($previousYear !== $currentYear)
          <td colspan="{{ $colspan }}" data-column="week-header"></td>
        @endif
      @endif
    </tr>
    <tr>
      <th data-column="bank-account" class="vertical-header-column">Total Withdrawals</th>
      @php
        $currentYear = null;
      @endphp
      @foreach ($allBankBalances as $bankBalance)
        @php
          $year = date('Y', strtotime($bankBalance->date));
        @endphp
        @if ($year !== $currentYear)
          @if ($currentYear)
            @if ($previousYear !== $currentYear)
              <td colspan="{{ $colspan }}" data-column="week-header"></td>
            @endif
            @php
              $colspan = 1;
            @endphp
          @endif
          @php
            $currentYear = $year;
          @endphp
        @endif
        <td data-column="bank-date">
          {{ numReport($bankBalance->withdrawals) }}
        </td>
      @endforeach
      @if ($currentYear)
        @if ($previousYear !== $currentYear)
          <td colspan="{{ $colspan }}" data-column="week-header"></td>
        @endif
      @endif
    </tr>
    <tr>
      <th data-column="bank-account" class="vertical-header-column">Ending Balance</th>
      @php
        $currentYear = null;
      @endphp
      @foreach ($allBankBalances as $bankBalance)
        @php
          $year = date('Y', strtotime($bankBalance->date));
        @endphp
        @if ($year !== $currentYear)
          @if ($currentYear)
            @if ($previousYear !== $currentYear)
              <td colspan="{{ $colspan }}" data-column="week-header"></td>
            @endif
            @php
              $colspan = 1;
            @endphp
          @endif
          @php
            $currentYear = $year;
          @endphp
        @endif
        <td data-column="bank-date">
          {{ numReport($bankBalance->ending_balance) }}
        </td>
      @endforeach
      @if ($currentYear)
        @if ($previousYear !== $currentYear)
          <td colspan="{{ $colspan }}" data-column="week-header"></td>
        @endif
      @endif
    </tr>
  </tbody>
</table>
