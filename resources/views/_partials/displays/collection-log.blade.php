@push('styles')
  <link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-first-style.css')}}">
  <link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-second-style.css')}}">
  <style>
    .text-wrap-lg {
      min-width: 300px; 
      max-width: 500px; 
      word-wrap: break-word; 
      white-space: normal; 
    }
    #view-receipts .accordion-button::after { display: none; }

  .data-field{
    content: " ";
    display: flex;
    justify-content: left;
    align-items: center;
    width:282px;
    height: 36px;
    border-radius: 4px;
    border: 1px solid var(--tblr-primary);;
    position: relative;
    margin-bottom: 1em;
  }

  .data-field span{
    margin-left: 1em;
    margin-top: 0.5em;
    font-weight: normal;
  }
  .data-field-amount::before{
    content: "Amount to Apply";
    height: 20px;
    background: var(--tblr-primary);
    border-radius: 5px;
    color: white;
    position: absolute;
    top: -10px;
    left: 10px;
    padding: 0px 5px;
  }
  .data-field-credit::before{
    content: "Amount to Credit";
    height: 20px;
    background: var(--tblr-primary);
    border-radius: 5px;
    color: white;
    position: absolute;
    top: -10px;
    left: 10px;
    padding: 0px 5px;
  }
  </style>
@endpush
<h3>Collection History</h3>

<div class="card mb-3">
  <div class="card-body">
    @if($histories->count() < 1)
      No histories found..
    @endif
    @foreach($histories as $history)
      @php
        $historyDate = \Carbon\Carbon::parse($history->date);
        $dueDate = \Carbon\Carbon::parse($invoice->due_date);
      @endphp
      @if($loop->first)
        <div class="row g-0">
          <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-3">
            <div class="w-100 d-flex sh-1"></div>
            <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
              {{-- <div class="bg-primary verified-stat rounded-xl"><i class="ti ti-hourglass-high"></i></div> --}}              
              <div class="bg-primary sw-1 sh-1 rounded-xl position-relative"></div>
            </div>
            <div class="w-100 d-flex h-100 justify-content-center position-relative">
              <div class="line-w-1 bg-separator h-100 position-absolute"></div>
            </div>
          </div>
          <div class="col mb-1">
            <div class="h-100">
              <div class="d-flex flex-column justify-content-start">
                <div class="d-flex flex-column">
                  {{-- <a @auth data-bs-toggle="modal" href="#history-add" role="button" aria-controls="offcanvasEnd" data-id="{{ encrypt($history->id) }}" @endauth class="heading edit-record text-decoration-none" id="collection-edit"
                  data-ptd="{{ $ptd }}"> --}}
                  <a class="heading edit-record text-decoration-none" id="collection-edit">
                    <div class="badge bg-primary-lt mb-1" data-bs-toggle="tooltip" data-bs-placement="right" title="" data-bs-original-title="Mode of Payment">{{ $history->type ? parseCollectibleType($history->type) : ''}} </div><br />
                    <div class="d-flex justify-content-between">
                      <div data-bs-toggle="tooltip" data-bs-placement="right" title="" data-bs-original-title="Reference No.">{{ $history->reference }}</div>
                    </div>
                  </a>
                  <div class="text-alternate mb-1">
                    <span data-bs-toggle="tooltip" data-bs-placement="left" title="" data-bs-original-title="Payment Date">
                      {{ date('M j, Y', strtotime($history->date)) }}
                    </span>
                    @if ($historyDate->lt($dueDate))
                      <!-- Early Payment -->
                      <span class="badge badge-link bg-green-lt text-capitalize fw-normal fs-6 ms-1" data-bs-toggle="tooltip" data-bs-placement="right" title="Payment Status">Early Payment</span>
                    @elseif ($historyDate->eq($dueDate))
                      <!-- On-Time Payment -->
                      <span class="badge badge-link bg-cyan-lt text-capitalize fw-normal fs-6 ms-1" data-bs-toggle="tooltip" data-bs-placement="right" title="Payment Status">On-Time Payment</span>
                    @else
                      <!-- Late Payment -->
                      <span class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6 ms-1" data-bs-toggle="tooltip" data-bs-placement="right" title="Payment Status">Overdue</span>
                    @endif
                  </div>
                  <div class="text-muted mt-1">
                    <p class="mb-3" data-bs-toggle="tooltip" data-bs-placement="right" title="" data-bs-original-title="Amount Paid & Remarks">
                      {{ monefy($history->amount, getDocSymbol($history)) }}: {{ $history->remarks ?? 'No remarks..' }}
                    </p>
                    @if ($history->attachments->count() > 0)
                      @if ($history->attachments->count() > 1)
                        <div class="accordion border-0" id="view-receipts">
                          <div class="accordion-item border-0">
                              <a class="accordion-button p-0 text-primary fw-normal cursor-pointer" data-bs-toggle="collapse" data-bs-target="#collapse-{{ $history->id }}" aria-expanded="true">
                                <i class="ti ti-files me-1"></i>View Receipts
                              </a>
                            <div id="collapse-{{ $history->id }}" class="accordion-collapse collapse mt-1" data-bs-parent="#view-receipts">
                              <div class="accordion-body pt-0">
                                @foreach ($history->attachments as $attachment)
                                  <div class="mb-1">
                                    <a href="{{ route("public.media-files.retrieve", $attachment->uuid) }}" target="_blank">
                                      <i class="ti ti-file me-1"></i>
                                      {{ $attachment->name }}
                                    </a>
                                  </div>
                                @endforeach
                              </div>
                            </div>
                          </div>
                        </div>
                      @else
                        <a href="{{ route("public.media-files.retrieve", $history->attachments->first()->uuid) }}"
                          target="_blank">
                          <i class="ti ti-file me-1"></i>View Receipt
                        </a>
                      @endif
                    @endif

                    <!-- Acknowledgement Receipts -->
                    @if ($history->acknowledgementReceipts->count() > 0)
                      <a href="{{ route("portal.acknowledgement-receipts.show", encrypt($history->acknowledgementReceipts->first()->code)) }}"
                        target="_blank">
                        <i class="ti ti-file me-1"></i>View Acknowledgement Receipt
                      </a>
                      {{-- <p class="text-muted fs-5">
                        <b>Amount Allocated:</b>
                        {{ moneyFormat($history->acknowledgementReceipts->first()->pivot->amount) }}
                      </p> --}}
                    @endif

                    <p><small>Recorded on {{ date('M j, Y', strtotime($history->created_at)) }} by {{ $history->creator->full_name ?? "System Account" }}</small></p>
                    @if ($history->credit != 0)
                      <p class="text-muted">
                        <b>Amount Applied:</b>
                        {{ monefy($history->pivot?->amount, getDocSymbol($history->pivot)) }}
                      </p>
                      <p class="text-muted">
                        <b>Overpayment:</b>
                        {{ monefy($history->credit, getDocSymbol($history)) }}
                      </p>
                    @endif
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      @elseif($loop->last)
        <div class="row g-0">
          <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-3">
            <div class="w-100 d-flex sh-1 position-relative justify-content-center">
              <div class="line-w-1 bg-separator h-100 position-absolute"></div>
            </div>
            <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
              <div class="bg-primary sw-1 sh-1 rounded-xl position-relative"></div>
            </div>
            <div class="w-100 d-flex h-100 justify-content-center position-relative"></div>
          </div>
          <div class="col">
            <div class="h-100">
              <div class="d-flex flex-column justify-content-start">
                <div class="d-flex flex-column">
                  <div class="d-inline-flex">
                    {{-- <a @auth data-bs-toggle="modal" href="#history-add" role="button" aria-controls="offcanvasEnd" data-id="{{ encrypt($history->id) }}" @endauth class="heading edit-record text-decoration-none" id="collection-edit"
                    data-ptd="{{ $ptd }}"> --}}
                    <a class="heading edit-record text-decoration-none" id="collection-edit">
                    <div class="badge bg-primary-lt mb-1" data-bs-toggle="tooltip" data-bs-placement="right" title="" data-bs-original-title="Mode of Payment">{{ $history->type ? parseCollectibleType($history->type) : ''}} </div> <br>
                      <div data-bs-toggle="tooltip" data-bs-placement="right" title="" data-bs-original-title="Reference No.">{{ $history->reference }} </div>
                    </a>
                  </div>
                  <div class="text-alternate mb-1">
                    <span data-bs-toggle="tooltip" data-bs-placement="left" title="" data-bs-original-title="Payment Date">
                      {{ date('M j, Y', strtotime($history->date)) }}
                    </span>
                    @if ($historyDate->lt($dueDate))
                      <!-- Early Payment -->
                      <span class="badge badge-link bg-green-lt text-capitalize fw-normal fs-6 ms-1" data-bs-toggle="tooltip" data-bs-placement="right" title="Payment Status">Early Payment</span>
                    @elseif ($historyDate->eq($dueDate))
                      <!-- On-Time Payment -->
                      <span class="badge badge-link bg-cyan-lt text-capitalize fw-normal fs-6 ms-1" data-bs-toggle="tooltip" data-bs-placement="right" title="Payment Status">On-Time Payment</span>
                    @else
                      <!-- Late Payment -->
                      <span class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6 ms-1" data-bs-toggle="tooltip" data-bs-placement="right" title="Payment Status">Overdue</span>
                    @endif
                  </div>
                  <div class="text-muted mt-1">
                    <p class="mb-3" data-bs-toggle="tooltip" data-bs-placement="right" title="" data-bs-original-title="Amount Paid & Remarks">
                      {{ monefy($history->amount, getDocSymbol($history)) }}: {{ $history->remarks ?? 'No remarks..' }}
                    </p>
                    @if ($history->attachments->count() > 0)
                      @if ($history->attachments->count() > 1)
                        <div class="accordion border-0" id="view-receipts">
                          <div class="accordion-item border-0">
                              <a class="accordion-button p-0 text-primary fw-normal cursor-pointer" data-bs-toggle="collapse" data-bs-target="#collapse-{{ $history->id }}" aria-expanded="true">
                                <i class="ti ti-files me-1"></i>View Receipts
                              </a>
                            <div id="collapse-{{ $history->id }}" class="accordion-collapse collapse mt-1" data-bs-parent="#view-receipts">
                              <div class="accordion-body pt-0">
                                @foreach ($history->attachments as $attachment)
                                  <div class="mb-1">
                                    <a href="{{ route("public.media-files.retrieve", $attachment->uuid) }}" target="_blank">
                                      <i class="ti ti-file me-1"></i>
                                      {{ $attachment->name }}
                                    </a>
                                  </div>
                                @endforeach
                              </div>
                            </div>
                          </div>
                        </div>
                      @else
                        <a href="{{ route("public.media-files.retrieve", $history->attachments->first()->uuid) }}"
                          target="_blank">
                          <i class="ti ti-file me-1"></i>View Receipt
                        </a>
                      @endif
                    @endif

                    <!-- Acknowledgement Receipts -->
                    @if ($history->acknowledgementReceipts->count() > 0)
                      <a href="{{ route("portal.acknowledgement-receipts.show", encrypt($history->acknowledgementReceipts->first()->code)) }}"
                        target="_blank">
                        <i class="ti ti-file me-1"></i>View Acknowledgement Receipt
                      </a>
                      {{-- <p class="text-muted fs-5">
                        <b>Amount Allocated:</b>
                        {{ moneyFormat($history->acknowledgementReceipts->first()->pivot->amount) }}
                      </p> --}}
                    @endif

                    <p><small>Recorded on {{ date('M j, Y', strtotime($history->created_at)) }} by {{ $history->creator->full_name ?? "System Account" }}</small></p>
                    @if ($history->credit != 0)
                      <p class="text-muted">
                        <b>Amount Applied:</b>
                        {{ monefy($history->pivot?->amount, getDocSymbol($history->pivot)) }}
                      </p>
                      <p class="text-muted">
                        <b>Overpayment:</b>
                        {{ monefy($history->credit, getDocSymbol($history)) }}
                      </p>
                    @endif
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      @else
        <div class="row g-0">
          <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-3">
            <div class="w-100 d-flex sh-1 position-relative justify-content-center">
              <div class="line-w-1 bg-separator h-100 position-absolute"></div>
            </div>
            <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
              <div class="bg-primary sw-1 sh-1 rounded-xl position-relative"></div>
            </div>
            <div class="w-100 d-flex h-100 justify-content-center position-relative">
              <div class="line-w-1 bg-separator h-100 position-absolute"></div>
            </div>
          </div>
          <div class="col">
            <div class="h-100">
              <div class="d-flex flex-column justify-content-start">
                <div class="d-flex flex-column">
                  <div class="d-inline-flex">
                    {{-- <a @auth data-bs-toggle="modal" href="#history-add" role="button" aria-controls="offcanvasEnd" data-id="{{ encrypt($history->id) }}" @endauth class="heading edit-record text-decoration-none" id="collection-edit"
                    data-ptd="{{ $ptd }}"> --}}
                    <a class="heading edit-record text-decoration-none" id="collection-edit">
                      <div class="badge bg-primary-lt mb-1" data-bs-toggle="tooltip" data-bs-placement="right" title="" data-bs-original-title="Mode of Payment">{{ $history->type ? parseCollectibleType($history->type) : ''}} </div> <br>
                      <div data-bs-toggle="tooltip" data-bs-placement="right" title="" data-bs-original-title="Reference No.">{{ $history->reference }}</div>
                    </a>
                  </div>
                  <div class="text-alternate mb-1">
                    <span data-bs-toggle="tooltip" data-bs-placement="left" title="" data-bs-original-title="Payment Date">
                      {{ date('M j, Y', strtotime($history->date)) }} 
                    </span>
                    @if ($historyDate->lt($dueDate))
                      <!-- Early Payment -->
                      <span class="badge badge-link bg-green-lt text-capitalize fw-normal fs-6 ms-1" data-bs-toggle="tooltip" data-bs-placement="right" title="Payment Status">Early Payment</span>
                    @elseif ($historyDate->eq($dueDate))
                      <!-- On-Time Payment -->
                      <span class="badge badge-link bg-cyan-lt text-capitalize fw-normal fs-6 ms-1" data-bs-toggle="tooltip" data-bs-placement="right" title="Payment Status">On-Time Payment</span>
                    @else
                      <!-- Late Payment -->
                      <span class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6 ms-1" data-bs-toggle="tooltip" data-bs-placement="right" title="Payment Status">Overdue</span>
                    @endif
                  </div>
                  <div class="text-muted mt-1">
                    <p class="mb-3" data-bs-toggle="tooltip" data-bs-placement="right" title="" data-bs-original-title="Amount Paid & Remarks">
                      {{ monefy($history->amount, getDocSymbol($history)) }}: {{ $history->remarks ?? 'No remarks..' }}
                    </p>
                    @if ($history->attachments->count() > 0)
                      @if ($history->attachments->count() > 1)
                        <div class="accordion border-0" id="view-receipts">
                          <div class="accordion-item border-0">
                              <a class="accordion-button p-0 text-primary fw-normal cursor-pointer" data-bs-toggle="collapse" data-bs-target="#collapse-{{ $history->id }}" aria-expanded="true">
                                <i class="ti ti-files me-1"></i>View Receipts
                              </a>
                            <div id="collapse-{{ $history->id }}" class="accordion-collapse collapse mt-1" data-bs-parent="#view-receipts">
                              <div class="accordion-body pt-0">
                                @foreach ($history->attachments as $attachment)
                                  <div class="mb-1">
                                    <a href="{{ route("public.media-files.retrieve", $attachment->uuid) }}" target="_blank">
                                      <i class="ti ti-file me-1"></i>
                                      {{ $attachment->name }}
                                    </a>
                                  </div>
                                @endforeach
                              </div>
                            </div>
                          </div>
                        </div>
                      @else
                        <a href="{{ route("public.media-files.retrieve", $history->attachments->first()->uuid) }}"
                          target="_blank">
                          <i class="ti ti-file me-1"></i>View Receipt
                        </a>
                      @endif
                    @endif

                    <!-- Acknowledgement Receipts -->
                    @if ($history->acknowledgementReceipts->count() > 0)
                      <a href="{{ route("portal.acknowledgement-receipts.show", encrypt($history->acknowledgementReceipts->first()->code)) }}"
                        target="_blank">
                        <i class="ti ti-file me-1"></i>View Acknowledgement Receipt
                      </a>
                      {{-- <p class="text-muted fs-5">
                        <b>Amount Allocated:</b>
                        {{ moneyFormat($history->acknowledgementReceipts->first()->pivot->amount) }}
                      </p> --}}
                    @endif

                    <p><small>Recorded on {{ date('M j, Y', strtotime($history->created_at)) }} by {{ $history->creator->full_name ?? "System Account" }}</small></p>
                    @if ($history->credit != 0)
                      <p class="text-muted">
                        <b>Amount Applied:</b>
                        {{ monefy($history->pivot?->amount, getDocSymbol($history->pivot)) }}
                      </p>
                      <p class="text-muted">
                        <b>Overpayment:</b>
                        {{ monefy($history->credit, getDocSymbol($history)) }}
                      </p>
                    @endif
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      @endif
    @endforeach
    
    @auth
      <div class="d-flex justify-content-center my-1">
        <button id="" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modal-collecthistory">
          <span id="button-text">
            <i class="ti ti-eye icon"></i>
            Show Detailed Collection History
          </span>
          <div id="spinner" class="spinner-border text-white text-center" role="status" style="display: none;"></div>
        </button>
      </div>
    @endauth
    
  </div>
</div>

@push('modals-push')

@auth
{{-- Detailed Collection History Modal Start --}}
  <div class="modal modal-blur fade scroll-out mt-3" id="modal-collecthistory" tabindex="-1" role="dialog" aria-labelledby="emailcollectpopup" aria-hidden="true">
    <div class="modal-dialog modal-full-width modal-dialog-scrollable" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Detailed Collection History</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-0">
          <div class="scroll-track-visible">
            <div class="card-table table-responsive">
              <table id="tbl-collect-hist" class="table table-vcenter text-nowrap">
                <thead>
                  <tr>
                    <th class="dtheader">Due Date</th>
                    <th class="dtheader">Collection Date</th>
                    <th class="dtheader">Payment Status</th>
                    <th class="dtheader">Mode of Payment</th>
                    <th class="dtheader">Reference No.</th>
                    <th class="dtheader text-end">Amount Paid</th>
                    <th class="dtheader text-wrap text-wrap-lg">Remarks (Visible to Clients)</th>
                    <th class="dtheader">Proof of Payment File</th>
                    <th class="dtheader text-wrap-lg">Other Notes</th>
                    <th class="dtheader">Recorded Date</th>
                    <th class="dtheader">Recorded By</th>
                    {{-- <th class="dtheader">Last Updated By</th> --}}
                    <th class="dtheader text-end">Actions</th>
                  </tr>
                </thead>
                <tbody class="bg-white">
                  @forelse($histories as $history)
                    @php
                      $forhistoryDate = \Carbon\Carbon::parse($history->date);
                    @endphp
                    <tr>
                      <td class="text-muted">{{ date('M d, Y', strtotime($invoice->due_date)) }}</td>
                      <td>{{ date('M d, Y', strtotime($history->date)) }}</td>
                      <td>
                        @if ($forhistoryDate->lt($dueDate))
                          <!-- Early Payment -->
                          <div class="badge bg-green-lt mb-1"><i class="ti ti-clock-hour-3 me-1"></i>Early Payment</div>
                        @elseif ($forhistoryDate->eq($dueDate))
                          <!-- On-Time Payment -->
                          <div class="badge bg-cyan-lt mb-1"><i class="ti ti-clock-hour-3 me-1"></i> On-Time Payment</div>
                        @else
                          <!-- Late Payment -->
                          <div class="badge bg-pink-lt mb-1"><i class="ti ti-clock-exclamation me-1"></i> Overdue</div>
                        @endif
                      </td>
                      <td>{{ $history->type ? parseCollectibleType($history->type) : ''}}</td>
                      <td>
                        <span class="badge bg-primary-lt me-1 reference-text">{{ $history->reference }}</span>
                        <a href="#" class="text-decoration-none fs-3 copy-btn" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Copy"
                          data-copy="{{ $history->reference }}">
                          <i class="ti ti-copy"></i>
                        </a>
                      </td>
                      <td class="text-end">{{ monefy($history->pivot?->amount, getDocSymbol($history->pivot)) }}</td>
                      <td>{{ $history->remarks ?? 'No remarks..' }}</td>
                      <td>
                        @if ($history->attachments->count() > 0)
                          @foreach ($history->attachments as $attachment)
                            <div>
                              <a href="{{ route(userSide().".media-files.retrieve", $attachment->uuid) }}" target="_blank"><i class="ti ti-file me-1"></i> 
                                {{ $attachment->name }}
                              </a>
                            </div>
                          @endforeach
                        @endif
                        {{-- Files --}}
                      </td>
                      <td class="text-wrap text-wrap-lg">{{ $history->other_notes }}</td>
                      <td>{{ date('M d, Y h:i A', strtotime($history->created_at)) }}</td>
                      <td>{{ $history->creator->full_name ?? 'System Account' }}</td>
                      {{-- <td> 
                        @php
                          $activity = \Spatie\Activitylog\Models\Activity::where('subject_type', get_class($history))
                              ->where('subject_id', $history->id)
                              ->first();
                          $updated_by = $activity ? $activity->causer : null;
                        @endphp
                        {{ $updated_by->full_name ?? '' }}
                        Updated By
                      </td> --}}
                      <td class="text-end text-nowrap">
                        {{-- <a data-bs-toggle="modal" href="#history-add" role="button" aria-controls="offcanvasEnd" class="me-1 text-decoration-none cursor-pointer edit-record" data-id="{{ encrypt($history->id) }}"
                          data-ptd="{{ $ptd }}">
                          <i class="ti ti-edit"></i>
                        </a> --}}
                        <span data-bs-toggle="tooltip" data-bs-placement="left" title="" data-bs-original-title="Delete & Redo">
                          <a class="text-decoration-none text-hover cursor-pointer" data-bs-toggle="modal" data-bs-target="#collection-delete" 
                          data-url="{{ route(userSide().'.collection-histories.destroy', encrypt($history->id)) }}">
                            <i class="ti ti-trash"></i>
                          </a>   
                        </span>             
                      </td>
                    </tr>
                    @empty
                    <tr>
                      <td colspan="13" class="text-center">
                        @include('_partials.empty-with-add')
                      </td>
                    </tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </div>
        <div class="modal-footer border-top">
          @if ($invoice->balance > 0)
            <button type="button" class="btn btn-primary px-4 mt-3 store-record" data-bs-toggle="modal" data-bs-target="#history-add"
            data-ptd="{{ $total_paid ?? 0 }}">
              <i class="ti ti-plus icon"></i> Add Collection Entry
            </button>
          @endif
          <button type="button" class="btn mt-3 px-4" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>
{{-- Detailed Collection History Modal End --}}
@endauth

{{-- New Entry Modal for Collection History --}}
@auth
  @livewire('inflows.inflow-components.collection-history-form-modal',[
    'module' => $module,
    'invoice' => $invoice,
    'cipher' => $cipher,
    'ptd' => $total_paid ?? 0
  ])
@endauth
{{-- New Entry Modal for Collection History --}}


{{-- Delete Modal for Collection History --}}
<div class="modal modal-blur fade" id="collection-delete" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      <div class="modal-status bg-danger"></div>
      <div class="modal-body text-center py-4">
        <!-- Download SVG icon from http://tabler-icons.io/i/alert-triangle -->
        <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-danger icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 9v2m0 4v.01" /><path d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75" /></svg>
        <h3>Are you sure?</h3>
        <div class="text-muted">Do you really want to remove this <b>Collection</b>? All related data will also be deleted.</div>
      </div>
      <div class="modal-footer">
        <div class="w-100">
          <div class="row">
            <div class="col">
              <a href="#" class="btn w-100" data-bs-dismiss="modal">
                Cancel
              </a>
            </div>
            <div class="col">
              <form id="collection-delete-form" method="POST">
                @csrf
                @method('DELETE')
                <input type="hidden" name="cipher" value="{{ $cipher }}">
                <input type="hidden" name="inv_type" value="{{ $module }}">
                <button type="submit" id="delete-collection-btn" class="btn btn-danger w-100">
                  Delete
                </button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
{{-- Delete Modal for Collection History --}}

@endpush

@push('scripts')
<script>
  $(document).on('click', '.store-record', function () {
    var url = route('portal.collection-histories.store');
    var offcanvas = $('#offcanvas-form');

    $('#form-title').text('New Collection History');

    // offcanvas.attr('action', url);
    // offcanvas.find('input[id=ptd]').val($(this).data('ptd'));
    offcanvas.find('input[name=_method]').val('POST');

    $('.collection-files').hide();

    $(':input','#offcanvas-form')
      .not(':button, :submit, :reset, :hidden')
      .val('')
      .prop('checked', false)
      .prop('selected', false);
  });
</script>
@auth
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>  
@endauth


<script src="{{asset('doi/js/vendors/select2.full.min.js')}}"></script>

@auth

<script type="text/javascript">
  $('#delete-collection-btn').on('click',function(e){
    $('#delete-collection-btn').prop('disabled', true);
    $("#collection-delete-form").trigger( "submit" );
  })
  $('#collection-delete').on('show.bs.modal', function(e) {
    var link = $(e.relatedTarget),
      url = link.data('url'),
      modal = $(this);
    $('#collection-delete-form').attr('action', url);
  });
</script>


<script>
  $(document).ready(function() {
    // Add click event on copy button
    $('.copy-btn').click(function(e) {
      var copy = $(this).data('copy');
      navigator.clipboard.writeText(copy);
      flashAlert('Reference copied to clipboard', 'success');
    });
  });
</script>  
@endauth

@endpush
