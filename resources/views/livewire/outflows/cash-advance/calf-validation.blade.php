<div>
  {{-- @if($advanceEntry->reimbursement || $advanceEntry->cashReturn) --}}
    <div class="row mt-3 pagebreak">
      <div class="col-3"></div>
      <section id="doc-title" class="text-center">
        <h1>
          CALF VALIDATION
          @if($advanceEntry->latestStatus->name == 'liquidated' && $viewType !== 'pdf')
            <button type="button" wire:click="toggleEdit" class="btn btn-sm btn-outline-primary ms-2" title="Edit">
              <i class="ti ti-pencil"></i>
            </button>
          @endif
        </h1>
      </section>
      <div class="col-3"></div>
    </div>

    <div class="row mt-3 mb-3">
      <div class="col-1"></div>
      <div class="col-10">
        <dl class="row mt-2">
          @if($advanceEntry->variance_value < 0)
            <form class="mt-1 needs-validation" 
                action="{{ $advanceEntry->reimbursement
                  ? route('portal.reimbursements.update', ['reimbursement' => encrypt($advanceEntry->reimbursement->id), 'mode' => 'edit'])
                  : route('portal.reimbursements.store') }}"
                method="POST" enctype="multipart/form-data"
                novalidate>
              @csrf
              {{-- Use PUT method if updating --}}
              @if($advanceEntry->reimbursement)
                @method('PUT')
              @endif
              <input type="hidden" name="cacode" value="{{ $advanceEntry->code }}">
              <input type="hidden" name="type" value="{{ $type }}" readonly>
              {{-- Cash Reimbursed --}}
              <div class="row mb-0 align-items-center">
                <label class="col-sm-4 col-form-label">Cash Reimbursed</label>
                <div class="col-sm-8">
                  @if($isEditMode)
                    <input x-mask:dynamic="$money($input)" 
                          type="text" name="cash_reimbursed" step="0.01" autocomplete="off"
                          class="form-control @error('cash_reimbursed') is-invalid @enderror"
                          value="{{ $cash_reimbursed }}" required>
                    @error('cash_reimbursed')
                      {{-- <div class="invalid-feedback">{{ $message }}</div> --}}
                    @enderror
                  @else
                    @if ($advanceEntry->reimbursement)
                      <span>{{ monefy($cash_reimbursed, getDocSymbol($advanceEntry->reimbursement)) }}</span>
                    @else
                      <span class="badge badge-outline text-danger ">No Data</span>
                    @endif
                  @endif
                </div>
              </div>

              {{-- Reimbursed By --}}
              <div class="row mb-0 align-items-center">
                <label class="col-sm-4 col-form-label">Reimbursed By</label>
                <div class="col-sm-8">
                  @if($isEditMode)
                    <input type="text" name="reimburser" placeholder="Reimbursed by.."
                          class="form-control @error('reimburser') is-invalid @enderror" required
                          value="{{ $reimbursed_by }}">
                    @error('reimburser')
                      {{-- <div class="invalid-feedback">{{ $message }}</div> --}}
                    @enderror
                  @else
                    @if ($advanceEntry->reimbursement)
                      <span>{{ $reimbursed_by }}</span>
                    @else
                      <span class="badge badge-outline text-danger ">No Data</span>
                    @endif
                  @endif
                </div>
              </div>

              {{-- Reimbursed Date --}}
              <div class="row mb-0 align-items-center">
                <label class="col-sm-4 col-form-label">Reimbursed Date</label>
                <div class="col-sm-8">
                  @if($isEditMode)
                    <input type="date" name="reimbursed_date"
                          class="form-control @error('reimbursed_date') is-invalid @enderror"
                          value="{{ $reimbursed_date ? date('Y-m-d',strtotime($reimbursed_date)) : date('Y-m-d') }}" required>
                    @error('reimbursed_date')
                      {{-- <div class="invalid-feedback">{{ $message }}</div> --}}
                    @enderror
                  @else
                    @if ($advanceEntry->reimbursement)
                      <span>{{ date('M d, Y', strtotime($reimbursed_date)) }}</span>
                    @else
                      <span class="badge badge-outline text-danger ">No Data</span>
                    @endif
                  @endif
                </div>
              </div>

              {{-- Variance --}}
              <div class="row mb-0 align-items-center">
                <label class="col-sm-4 col-form-label">Variance</label>
                <div class="col-sm-8">
                    @if ($advanceEntry->reimbursement)
                      <span>{{ monefy(abs($advanceEntry->reimbursement->variance_value), getDocSymbol($advanceEntry->reimbursement)) }}</span>
                    @else
                      <span class="badge badge-outline text-danger ">No Data</span>
                    @endif
                </div>
              </div>

              {{-- Proof of Reimbursement --}}
              @if ($viewType !== 'pdf')
                <div class="row mb-0 align-items-center">
                  <label class="col-sm-4 col-form-label">Proof of Reimbursement</label>
                  <div class="col-sm-8">
                    @if($isEditMode)
                      <input type="file" name="attachment"
                            class="form-control @error('attachment') is-invalid @enderror"
                            accept="image/png, image/jpeg, .pdf, .docx">
                      <small class="text-muted">(Upload a file if replacing the attachment)</small>
                      @error('attachment')
                        {{-- <div class="invalid-feedback">{{ $message }}</div> --}}
                      @enderror

                      <p class="text-muted text-center my-2">
                        You can either <strong>upload a File</strong> or provide a <strong>Dropbox / Google Drive link</strong> to the document.
                      </p>

                      <div class="form-floating mb-3">
                        <input 
                            type="text" 
                            class="form-control @error("document_link") is-invalid @enderror"
                            name="document_link" 
                            autocomplete="off" 
                            placeholder="e.g https://drive.google.com/..."
                            value="{{ $advanceEntry->reimbursement?->document_link }}"
                            >
                        <label for="lq_document_link" 
                          class="form-label"> 
                            Document Link
                        </label>
                      </div>
                    @else
                      @if ($advanceEntry->reimbursement)
                        @php
                          $attachment = $advanceEntry->reimbursement->attachments->first();
                        @endphp

                        @if ($attachment->attachment != null)
                          <h3>Attachment</h3>
                          @include('_partials.attachment-display', ['model' => $advanceEntry->reimbursement, 'type' => 'uploaded-file'])
                        @endif
                        
                        @if ($attachment->document_link != null)
                          <h3 class="mt-3">Alternative Doc Reference Link</h3>
                          @include('_partials.attachment-display', ['model' => $advanceEntry->reimbursement, 'type' => 'document-link'])
                        @endif
                        
                      @else
                        <span class="badge badge-outline text-danger ">No Data</span>
                      @endif
                    @endif
                  </div>
                </div>
              @endif
              

              {{-- Save Button --}}
              @if($isEditMode)
                <div class="row mt-3">
                  <div class="col-sm-8 offset-sm-4">
                    <button type="submit" class="btn btn-primary">
                      <i class="ti ti-device-floppy me-1"></i> Save
                    </button>
                  </div>
                </div>
              @endif
            </form>
          
          @elseif($advanceEntry->variance_value > 0)
            <form class="mt-1 needs-validation" 
                action="{{ $advanceEntry->cashReturn
                  ? route('portal.cash-returns.update', ['cash_return' => encrypt($advanceEntry->cashReturn->id), 'mode' => 'edit'])
                  : route('portal.cash-returns.store') }}"
                method="POST" enctype="multipart/form-data"
                novalidate>
              @csrf
              {{-- Use PUT method if updating --}}
              @if($advanceEntry->cashReturn)
                @method('PUT')
              @endif
              <input type="hidden" name="cacode" value="{{ $advanceEntry->code }}">
              <input type="hidden" name="type" value="{{ $type }}" readonly>

              {{-- Cash Returned --}}
              <div class="row mb-0 align-items-center">
                <label class="col-sm-4 col-form-label">Cash Returned</label>
                <div class="col-sm-8">
                  @if($isEditMode)
                    <input x-mask:dynamic="$money($input)" 
                          type="text" name="cash_returned" step="0.01" autocomplete="off"
                          class="form-control @error('cash_returned') is-invalid @enderror"
                          value="{{ $cash_returned }}" required>
                    @error('cash_returned')
                      {{-- <div class="invalid-feedback">{{ $message }}</div> --}}
                    @enderror
                  @else
                    @if ($advanceEntry->cashReturn)
                      <span>{{ monefy($cash_returned, getDocSymbol($advanceEntry->cashReturn)) }}</span>
                    @else
                      <span class="badge badge-outline text-danger ">No Data</span>
                    @endif
                  @endif
                </div>
              </div>

              {{-- Received By --}}
              <div class="row mb-0 align-items-center">
                <label class="col-sm-4 col-form-label">Received By</label>
                <div class="col-sm-8">
                  @if($isEditMode)
                    <input type="text" name="receiver" placeholder="Received by.."
                          class="form-control @error('receiver') is-invalid @enderror" required
                          value="{{ $received_by }}">
                    @error('receiver')
                      {{-- <div class="invalid-feedback">{{ $message }}</div> --}}
                    @enderror
                  @else
                    @if ($advanceEntry->cashReturn)
                      <span>{{ $received_by }}</span>
                    @else
                      <span class="badge badge-outline text-danger ">No Data</span>
                    @endif
                  @endif
                </div>
              </div>

              {{-- Cash Return Date --}}
              <div class="row mb-0 align-items-center">
                <label class="col-sm-4 col-form-label">Cash Return Date</label>
                <div class="col-sm-8">
                  @if($isEditMode)
                    <input type="date" name="returned_date"
                          class="form-control @error('returned_date') is-invalid @enderror"
                          value="{{ $returned_date ? date('Y-m-d',strtotime($returned_date)) : date('Y-m-d') }}" required>
                    @error('returned_date')
                      {{-- <div class="invalid-feedback">{{ $message }}</div> --}}
                    @enderror
                  @else
                    @if ($advanceEntry->cashReturn)
                      <span>{{ date('M d, Y', strtotime($returned_date)) }}</span>
                    @else
                      <span class="badge badge-outline text-danger ">No Data</span>
                    @endif
                  @endif
                </div>
              </div>

              {{-- Variance --}}
              <div class="row mb-0 align-items-center">
                <label class="col-sm-4 col-form-label">Variance</label>
                <div class="col-sm-8">
                  <span>
                    @if ($advanceEntry->cashReturn)
                      {{ monefy(abs($advanceEntry->cashReturn->variance_value), getDocSymbol($advanceEntry->cashReturn)) }}
                    @else
                      <span class="badge badge-outline text-danger ">No Data</span>
                    @endif
                  </span>
                </div>
              </div>

              {{-- Proof of Cash Return --}}
              @if ($viewType !== 'pdf')
                <div class="row mb-0 align-items-center">
                  <label class="col-sm-4 col-form-label">Proof of Cash Return</label>
                  <div class="col-sm-8">
                    @if($isEditMode)
                      <input type="file" name="attachment"
                            class="form-control @error('attachment') is-invalid @enderror"
                            accept="image/png, image/jpeg, .pdf, .docx">
                      @if ($advanceEntry->cashReturn)
                        <small class="text-muted">(Upload a file if replacing the attachment)</small>
                      @endif
                      @error('attachment')
                        {{-- <div class="invalid-feedback">{{ $message }}</div> --}}
                      @enderror
                      <p class="text-muted text-center my-2">
                        You can either <strong>upload a File</strong> or provide a <strong>Dropbox / Google Drive link</strong> to the document.
                      </p>

                      <div class="form-floating mb-3">
                        <input 
                            type="text" 
                            class="form-control @error("document_link") is-invalid @enderror"
                            name="document_link" 
                            autocomplete="off" 
                            placeholder="e.g https://drive.google.com/..."
                            value="{{ $advanceEntry->cashReturn?->document_link }}"
                            >
                        <label for="lq_document_link" 
                          class="form-label"> 
                            Document Link
                        </label>
                      </div>
                    @else
                      @if ($advanceEntry->cashReturn)
                        @php
                          $attachment = $advanceEntry->cashReturn->attachments->first();
                        @endphp

                        @if ($attachment->attachment != null)
                          <h3>Attachment</h3>
                          @include('_partials.attachment-display', ['model' => $advanceEntry->cashReturn, 'type' => 'uploaded-file'])
                        @endif
                        
                        @if ($attachment->document_link != null)
                          <h3 class="mt-3">Alternative Doc Reference Link</h3>
                          @include('_partials.attachment-display', ['model' => $advanceEntry->cashReturn, 'type' => 'document-link'])
                        @endif

                      @else
                        <span class="badge badge-outline text-danger ">No Data</span>
                      @endif
                    @endif
                  </div>
                </div>
              @endif

              {{-- Save Button --}}
              @if($isEditMode)
                <div class="row mt-3">
                  <div class="col-sm-8 offset-sm-4">
                    <button type="submit" class="btn btn-primary">
                      <i class="ti ti-device-floppy me-1"></i> Save
                    </button>
                  </div>
                </div>
              @endif

            </form>
          @endif
        </dl>
      </div>
      <div class="col-1"></div>
    </div>
  {{-- @endif --}}

</div>
