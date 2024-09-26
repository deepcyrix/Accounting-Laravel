<table>
  <thead>
    <tr>
        <th>PRID</th>
        <th>Organization ID</th>
        <th>Organization</th>
        <th>Requestor</th>
        <th>Status</th>
        <th>Type</th>
        <th>Mode of Payment</th>
        <th>Purpose</th>
        <th>Request Date</th>
        <th>Required Payment Date</th>
        <th>Payee</th>
        <th>Total Amount Requested</th>
        <th>Special Instructions</th>
        <th>SD ID</th>
        <th>Expense Name</th>
        <th>Amount</th>
        <th>Tax Purpose</th>
        <th>Input Tax Type</th>
        <th>Input Tax</th>
        <th>Budget Item</th>
        <th>Budget Purpose</th>
        <th>Breakdown Amount</th>
        <th>Breakdown File</th>
        <th>Form File</th>
        <th>Approved By</th>
        <th>Approved On</th>
        <th>Approval ID</th>
        <th>Creator</th>
        {{-- <th>Date Drafted</th>
        <th>Date Submitted</th> --}}
        <th>Created At</th>
        <th>Last Update</th>
    </tr>
  </thead>
  <tbody>
  @foreach($rows as $row)
    @switch($row->type)
      @case('ca')
      @case('pca')
        @if ($row->cashAdvance?->liquidations)
          @foreach ($row->cashAdvance->liquidations as $pri)
            <tr>
              <td>{{ $row->code }}</td>
              <td>{{ $row->organization->code }}</td>
              <td>{{ $row->organization->name }}</td>
              <td>{{ $row->requestor }}</td>
              <td>{{ $row->status }}</td>
              <td>{{ $prTypes[$row->type] }}</td>
              <td>{{ $mops[$row->mop] }}</td>
              <td>{{ $row->purpose }}</td>
              <td>{{ $row->request_date ? date('m/d/Y', strtotime($row->request_date)) : null }}</td>
              <td>{{ $row->req_payment_date ? date('m/d/Y', strtotime($row->req_payment_date)) : null }}</td>
              <td>{{ $row->payee?->entry ?? '-' }}</td>
              <td>{{ $row->total_amt }}</td>
              <td>{{ $row->instructions }}</td>
              <td>{{ $pri->code }}</td>
              <td>{{ $pri->budget_item }}</td>
              <td>{{ $pri->budget_amt }}</td>
              <td>{{ $pri->purpose }}</td>
              <td>{{ $pri->input_tax_type ? inputTaxType($pri->input_tax_type) : '-' }}</td>
              <td>{{ $pri->input_tax ?? '-' }}</td>
              <td>{{ $pri->budget_item }}</td>
              <td>{{ 'SD' . $pri->purpose }}</td>
              <td>{{ $pri->budget_amt }}</td>
              <td>{{ $pri->attachments()?->first()?->uuid ? route('portal.media-files.retrieve', $pri->attachments()->first()->uuid) : '-' }}</td>
              {{-- Main File --}}
              <td>{{ $row->hasFormFile() ? route('portal.media-files.retrieve', $row->ff_uuid) : '' }}</td>
              {{-- Approver --}}
              @php
                $approver = $row->approvers->first();
              @endphp
              @if($approver)
                <td>{{ $approver->creator?->full_name }}</td>
                <td>{{ date('m/d/Y H:i:s', strtotime($approver->date_approved)) }}</td>
                <td>{{ $approver->code }}</td>
              @else
                <td></td>
                <td></td>
                <td></td>
              @endif
              <td>{{ $row->creator?->full_name }}</td>
              {{-- <td>{{ $row->drafted_date ? date('m/d/Y H:i:s', strtotime($row->drafted_date)) : null }}</td>
              <td>{{ $row->submitted_date ? date('m/d/Y H:i:s', strtotime($row->submitted_date)) : null }}</td> --}}
              <td>{{ date('m/d/Y H:i A', strtotime($row->created_at)) }}</td>
              <td>{{ date('m/d/Y H:i A', strtotime($row->updated_at)) }}</td>
            </tr>
          @endforeach
        @else
          <tr>
            <td>{{ $row->code }}</td>
            <td>{{ $row->organization->code }}</td>
            <td>{{ $row->organization->name }}</td>
            <td>{{ $row->requestor }}</td>
            <td>{{ $row->status }}</td>
            <td>{{ $prTypes[$row->type] }}</td>
            <td>{{ $mops[$row->mop] }}</td>
            <td>{{ $row->purpose }}</td>
            <td>{{ $row->request_date ? date('m/d/Y', strtotime($row->request_date)) : null }}</td>
            <td>{{ $row->req_payment_date ? date('m/d/Y', strtotime($row->req_payment_date)) : null }}</td>
            <td>{{ $row->payee?->entry ?? '-' }}</td>
            <td>{{ $row->total_amt }}</td>
            <td>{{ $row->instructions }}</td>
            <td></td> {{-- SD ID --}}
            <td></td> {{-- Expense Name --}}
            <td></td> {{-- Amount --}}
            <td></td> {{-- Tax Purpose --}}
            <td></td> {{-- Input Tax Type --}}
            <td></td> {{-- Input Tax --}}
            <td></td> {{-- Budget Item --}}
            <td></td> {{-- Budget Purpose --}}
            <td></td> {{-- Breakdown Amount --}}
            <td></td> {{-- Breakdown File --}}
            <td>{{ $row->hasFormFile() ? route('portal.media-files.retrieve', $row->ff_uuid) : '' }}</td>
             {{-- Approver --}}
             @php
              $approver = $row->approvers->first();
            @endphp
            @if($approver)
              <td>{{ $approver->creator?->full_name }}</td>
              <td>{{ date('m/d/Y H:i:s', strtotime($approver->date_approved)) }}</td>
              <td>{{ $approver->code }}</td>
            @else
              <td></td>
              <td></td>
              <td></td>
            @endif
            <td>{{ $row->creator?->full_name }}</td>
            {{-- <td>{{ $row->drafted_date ? date('m/d/Y H:i:s', strtotime($row->drafted_date)) : null }}</td>
            <td>{{ $row->submitted_date ? date('m/d/Y H:i:s', strtotime($row->submitted_date)) : null }}</td> --}}
            <td>{{ date('m/d/Y H:i A', strtotime($row->created_at)) }}</td>
            <td>{{ date('m/d/Y H:i A', strtotime($row->updated_at)) }}</td>
          </tr>
        @endif
        @break
      @default
        @foreach ($row->paymentRequestItems as $pri)
        <tr>
          <td>{{ $row->code }}</td>
          <td>{{ $row->organization->code }}</td>
          <td>{{ $row->organization->name }}</td>
          <td>{{ $row->requestor }}</td>
          <td>{{ $row->status }}</td>
          <td>{{ $prTypes[$row->type] }}</td>
          <td>{{ $mops[$row->mop] }}</td>
          <td>{{ $row->purpose }}</td>
          <td>{{ $row->request_date ? date('m/d/Y', strtotime($row->request_date)) : null }}</td>
          <td>{{ $row->req_payment_date ? date('m/d/Y', strtotime($row->req_payment_date)) : null }}</td>
          <td>{{ $row->payee?->entry ?? '-' }}</td>
          <td>{{ $row->total_amt }}</td>
          <td>{{ $row->instructions }}</td>
          <td>{{ $pri->code }}</td>
          <td>{{ $pri->budget_item }}</td>
          <td>{{ $pri->budget_amt }}</td>
          <td>{{ $pri->purpose }}</td>
          <td>{{ $pri->input_tax_type ? inputTaxType($pri->input_tax_type) : '-' }}</td>
          <td>{{ $pri->input_tax ?? '-' }}</td>
          <td></td> {{-- Budget item --}}
          <td></td> {{-- Budget Purpose --}}
          <td></td> {{-- Breakdown Amount --}}
          <td>{{ $pri->attachments()->first()->uuid ? route('portal.media-files.retrieve', $pri->attachments()->first()->uuid) : '-' }}</td>
          <td>{{ $row->hasFormFile() ? route('portal.media-files.retrieve', $row->ff_uuid) : '' }}</td>
           {{-- Approver --}}
           @php
            $approver = $row->approvers->first();
          @endphp
          @if($approver)
            <td>{{ $approver->creator?->full_name }}</td>
            <td>{{ date('m/d/Y H:i A', strtotime($approver->date_approved)) }}</td>
            <td>{{ $approver->code }}</td>
          @else
            <td></td>
            <td></td>
            <td></td>
          @endif
          <td>{{ $row->creator?->full_name }}</td>
          {{-- <td>{{ $row->drafted_date ? date('m/d/Y H:i:s', strtotime($row->drafted_date)) : null }}</td>
          <td>{{ $row->submitted_date ? date('m/d/Y H:i:s', strtotime($row->submitted_date)) : null }}</td> --}}
          <td>{{ date('m/d/Y H:i A', strtotime($row->created_at)) }}</td>
          <td>{{ date('m/d/Y H:i A', strtotime($row->updated_at)) }}</td>
        </tr>
        @endforeach
    @endswitch
  @endforeach
  <tr>
    <td colspan="11">Overall Total Amount Requested</td>
    <td>{{ $rows->sum('total_amt') }}</td>
  </tr>
  <tr>
    <td>
      <strong>Period</strong>
    </td>
    <td>{{ date('M-d-Y', strtotime($startDate)) ?? '' }}</td>
    <td>{{ date('M-d-Y', strtotime($endDate)) ?? '' }}</td>
  </tr>
  </tbody>
</table>