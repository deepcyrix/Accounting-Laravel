<div class="card mt-3 mb-3">
  <div class="card-header">
    <h3>Acknowledgement Receipts</h3>
  </div>
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          {{-- <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th> --}}
          <th class="dtheader">ID</th>
          <th class="dtheader">Status</th>
          <th class="dtheader">Bank</th>
          <th class="dtheader">Bank Account Number</th>
          <th class="dtheader">Receiver</th>
          <th class="dtheader">Purpose</th>
          <th class="dtheader text-end">Amount</th>
          <th class="dtheader text-center">Created At</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($acknowledgementReceipts as $record)
          <tr>
            <!-- ID -->
            <td>
              <a href="{{ route("portal.acknowledgement-receipts.show",encrypt($record->code)) }}" target="_blank">
                {{ $record->code }}
              </a>
            </td>
            <!-- Status --> 
            <td class="text-start">
              @switch($record->currentStatus()->name)
                @case('Draft')
                  <span class="badge badge-outline text-muted text-capitalize fw-normal fs-6">Draft</span>
                  @break
                @case('Pending')
                  <span class="badge badge-outline text-yellow text-capitalize fw-normal fs-6">Pending</span>
                  @break
                @case('Received')
                  <span class="badge badge-outline text-green text-capitalize fw-normal fs-6">Received</span>
                  @break
                @default
                  <span class="badge badge-outline text-info text-capitalize fw-normal fs-6">None</span>
              @endswitch
            </td>
            <!-- Bank -->
            <td>
              {{ isset($record->bank) ? $record->bank->name : '' }}
            </td>
            <!-- Bank Account Number -->
            <td>
              {{ $record->reference }}
            </td>
            <!-- Receiver --> 
            <td>
              {{ $record->receiver }}
            </td>
            <!-- Purpose -->
            <td style="max-width: 300px;" class="wrap-requestor">
              {{ ($record->purpose)}}
            </td>
            <!-- Amount -->
            <td class="text-end">
              {{ accting_format($record->amount) }}
            </td>
            <!-- Created At -->
            <td class="text-center">{{ $record->created_at?->diffForHumans() }}</td>
          </tr>
        @empty
          <tr>
            <td colspan="10" class="text-center">
              @include('_partials.empty-state')
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
    </div>
    <div class="px-3">
      {!! $acknowledgementReceipts->links(data: ['scrollTo' => false]) !!}
    </div>
</div>