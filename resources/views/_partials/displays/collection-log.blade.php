@push('styles')
  <style>
    .text-wrap-lg {
      min-width: 300px; 
      max-width: 500px; 
      word-wrap: break-word; 
      white-space: normal; 
    }
    #view-receipts .accordion-button::after { display: none; }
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
        $ptd = $invoice->histories->where('id','!=',$history->id)->sum('pivot.amount');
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
                  <a data-bs-toggle="modal" href="#history-add" role="button" aria-controls="offcanvasEnd" data-id="{{ encrypt($history->id) }}" class="heading edit-record text-decoration-none" id="collection-edit"
                  data-ptd="{{ $ptd }}">
                    <div class="badge bg-primary-lt mb-1" data-bs-toggle="tooltip" data-bs-placement="right" title="" data-bs-original-title="Mode of Payment">{{ $history->type ? parseCollectibleType($history->type) : ''}} </div><br />
                    <div class="d-flex justify-content-between">
                      <div data-bs-toggle="tooltip" data-bs-placement="right" title="" data-bs-original-title="Reference No.">{{ $history->reference }}</div>
                    </div>
                  </a>
                  <div class="text-alternate mb-1">
                    <span data-bs-toggle="tooltip" data-bs-placement="left" title="" data-bs-original-title="Payment Date">
                      {{ date('M j, Y h:i A', strtotime($history->date)) }}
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
                      {{ monefy($history->pivot?->amount, getDocSymbol($history->pivot)) }}: {{ $history->remarks ?? 'No remarks..' }}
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
                                    <a href="{{ route(userSide().".media-files.retrieve", $attachment->uuid) }}" target="_blank">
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
                        <a href="{{ route(userSide().".media-files.retrieve", $history->attachments->first()->uuid) }}"
                          target="_blank">
                          <i class="ti ti-file me-1"></i>View Receipt
                        </a>
                      @endif
                    @endif

                    <p><small>Recorded on {{ date('M j, Y h:i A', strtotime($history->created_at)) }} by {{ $history->creator->full_name ?? "System Account" }}</small></p>
                    @if ($history->credit != 0)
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
                    <a data-bs-toggle="modal" href="#history-add" role="button" aria-controls="offcanvasEnd" data-id="{{ encrypt($history->id) }}" class="heading edit-record text-decoration-none" id="collection-edit"
                    data-ptd="{{ $ptd }}">
                    <div class="badge bg-primary-lt mb-1" data-bs-toggle="tooltip" data-bs-placement="right" title="" data-bs-original-title="Mode of Payment">{{ $history->type ? parseCollectibleType($history->type) : ''}} </div> <br>
                      {{ $history->reference }}
                    </a>
                  </div>
                  <div class="text-alternate mb-1">
                    <span data-bs-toggle="tooltip" data-bs-placement="left" title="" data-bs-original-title="Payment Date">
                      {{ date('M j, Y h:i A', strtotime($history->date)) }}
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
                    <p class="mb-3">
                      {{ monefy($history->pivot?->amount, getDocSymbol($history->pivot)) }} : {{ $history->remarks ?? 'No remarks..' }}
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
                                    <a href="{{ route(userSide().".media-files.retrieve", $attachment->uuid) }}" target="_blank">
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
                        <a href="{{ route(userSide().".media-files.retrieve", $history->attachments->first()->uuid) }}"
                          target="_blank">
                          <i class="ti ti-file me-1"></i>View Receipt
                        </a>
                      @endif
                    @endif
                    <p><small>Recorded on {{ date('M j, Y h:i A', strtotime($history->created_at)) }} by {{ $history->creator->full_name ?? "System Account" }}</small></p>
                    @if ($history->credit != 0)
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
                    <a data-bs-toggle="modal" href="#history-add" role="button" aria-controls="offcanvasEnd" data-id="{{ encrypt($history->id) }}" class="heading edit-record text-decoration-none" id="collection-edit"
                    data-ptd="{{ $ptd }}">
                      <div class="badge bg-primary-lt mb-1" data-bs-toggle="tooltip" data-bs-placement="right" title="" data-bs-original-title="Mode of Payment">{{ $history->type ? parseCollectibleType($history->type) : ''}} </div> <br>
                      {{ $history->reference }} 
                    </a>
                  </div>
                  <div class="text-alternate mb-1">
                    <span data-bs-toggle="tooltip" data-bs-placement="left" title="" data-bs-original-title="Payment Date">
                      {{ date('M j, Y h:i A', strtotime($history->date)) }} 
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
                    <p class="mb-3">
                      {{ monefy($history->pivot?->amount, getDocSymbol($history->pivot)) }} : {{ $history->remarks ?? 'No remarks..' }}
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
                                    <a href="{{ route(userSide().".media-files.retrieve", $attachment->uuid) }}" target="_blank">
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
                        <a href="{{ route(userSide().".media-files.retrieve", $history->attachments->first()->uuid) }}"
                          target="_blank">
                          <i class="ti ti-file me-1"></i>View Receipt
                        </a>
                      @endif
                    @endif
                    <p><small>Recorded on {{ date('M j, Y h:i A', strtotime($history->created_at)) }} by {{ $history->creator->full_name ?? "System Account" }}</small></p>
                    @if ($history->credit != 0)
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

    <div class="d-flex justify-content-center my-1">
      <button id="btn-print" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modal-collecthistory">
        <span id="button-text">
          <i class="ti ti-eye icon"></i>
          Show Detailed Collection History
        </span>
        <div id="spinner" class="spinner-border text-white text-center" role="status" style="display: none;"></div>
      </button>
    </div>
  </div>
</div>

@push('modals-push')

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
                    <th class="dtheader">Last Updated By</th>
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
                        <span class="badge bg-primary-lt me-1">{{ $history->reference }}</span>
                        <a href="#" class="text-decoration-none fs-3" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Copy"><i class="ti ti-copy"></i></a>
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
                      <td> 
                        @php
                          $activity = \Spatie\Activitylog\Models\Activity::where('subject_type', get_class($history))
                              ->where('subject_id', $history->id)
                              ->first();
                          $updated_by = $activity ? $activity->causer : null;
                        @endphp
                        {{ $updated_by->full_name ?? '' }}
                        {{-- Updated By --}}
                      </td>
                      <td class="text-end text-nowrap">
                        <a href="" class="me-1 text-decoration-none cursor-pointer">
                          <i class="ti ti-edit"></i>
                        </a>
                        <a class="text-decoration-none text-hover cursor-pointer" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url=""><i class="ti ti-trash"></i>
                        </a>                    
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
          <button type="button" class="btn btn-primary px-4 mt-3 store-record" data-bs-toggle="modal" data-bs-target="#history-add"><i class="ti ti-plus icon"></i> Add Collection Entry</button>
          <button type="button" class="btn mt-3 px-4" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>
{{-- Detailed Collection History Modal End --}}

{{-- New Entry Modal for Collection History --}}
  <!-- in case we want to transfer the collection-form.blade here ? -->
{{-- New Entry Modal for Collection History --}}

@endpush

@push('scripts')
<script>
  $(document).on('click', '.store-record', function () {
    var url = route('portal.collection-histories.store');
    var offcanvas = $('#offcanvas-form');

    $('#form-title').text('New Collection History');

    offcanvas.attr('action', url);
    offcanvas.find('input[id=ptd]').val($(this).data('ptd'));
    offcanvas.find('input[name=_method]').val('POST');

    $('.collection-files').hide();

    $(':input','#offcanvas-form')
      .not(':button, :submit, :reset, :hidden')
      .val('')
      .prop('checked', false)
      .prop('selected', false);
  });
</script>
<script>
  $(document).on('click', '.edit-record', function () {
    var id = $(this).data('id');
    var url = route('portal.collection-histories.update',id);
    var offcanvas = $('#offcanvas-form');

    $('#form-title').text('Edit Collection History');

    offcanvas.attr('action', url);
    offcanvas.find('input[id=ptd]').val($(this).data('ptd'));
    offcanvas.find('input[name=_method]').val('PATCH');
    $('.collection-files').show();

    $.get(route('portal.collection-histories.edit', id), function (data) {
      $('input[name="date"]').val(data.history.date).trigger('change');
      $('.maskedInput').val(data.history.amount).trigger('input');
      $('select[name="type"]').val(data.history.type).trigger('change');
      $('input[name="reference"]').val(data.history.reference);
      $('textarea[name="remarks"]').val(data.history.remarks);
      $('textarea[name="other_notes"]').val(data.history.other_notes);

      //Attachment
      $('.actual-collection-file').html('');
      var userSide = "{{ userSide() }}";
      $.each(data.attachment, function(index, attachment){
        $('.actual-collection-file').append(`
          <div class="d-flex mb-1">
            <a href="`+ route(userSide + '.media-files.retrieve', {uuid: attachment.uuid}) +`" target="_blank"><i class="ti ti-file me-1"></i> `+ attachment.name +`</a>
            <a class="text-decoration-none text-red cursor-pointer ms-3" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="`+ route(userSide +'.media-files.destroy', {media_file: attachment.id}) +`"><i class="ti ti-trash"></i></a>
          </div>
        `);
      })
    });
  });
</script>
@endpush
