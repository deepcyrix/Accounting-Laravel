
        <div class="card card-lg">
          <div class="card-body p-3" id="form-printable">
            <div class="row d-flex justify-content-between">
              @include('_partials.displays.org-info', ['organization' => $organization])
              <div class="col-7 mt-3">
                <div class="d-flex">
                  <label class="form-label ms-2 me-3">To:</label>
                  <div class="col">
                    <strong>{{ strtoupper($voucher->payee?->entry) }}</strong>
                    <label class="form-label">
                      {{ $voucher->payee?->primaryAddress()?->entry_display }}
                    </label>
                  </div>
                </div>
              </div>
              <div class="col-5">
                <h1>PETTY CASH VOUCHER</h1>
                <div class="form-group row">
                  <label class="form-label col-2">No.</label>
                  <div class="col">
                    <b>{{ $voucher->code }}</b>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="form-label col-2">Date: </label>
                  <div class="col">
                    <strong>{{ date('M d, Y', strtotime($voucher->date)) }}</strong>
                  </div>
                </div>
              </div>
            </div>
            <table id="doc-items-list" class="table table-bordered table-hover">
              <thead>
                <tr>
                  <th class="col-md-1">Item ID:</th>
                  <th class="col-md-7">Particulars:</th>
                  <th class="col-md-4 text-end">Amount:</th>
                </tr>
              </thead>
              <tbody>
                @foreach($voucher->pettyCashItems as $cashItem)
                <tr>
                  <td class="p-2">{{ $cashItem->code }}</td>
                  <td class="p-2">{{ $cashItem->name }}</td>
                  <td class="p-2"><span style="float:right;">{{ monefy($cashItem->amt, getDocSymbol($cashItem)) }}</span></td>
                </tr>
                @endforeach
              </tbody>
              <tfoot>
                @if ($voucher->ewt > 0)
                  <tr class="text-end">
                    <td class="text-end fw-bold p-2">EWT Amount</td>
                    <td class="p-2">
                      <span style="float:right;">{{ monefy($voucher->ewt, getDocSymbol($voucher)) }}</span>
                    </td>
                  </tr>
                @endif
                <tr>
                  <td class="p-2"></th>
                  <td class="text-end fw-bold p-2">TOTAL:</th>
                  <td class="p-2"><span style="float:right;"><strong>{{ monefy($voucher->total_amt, getDocSymbol($voucher)) }}</strong></span></td>
                </tr>
              </tfoot>
            </table>

            <table class="table table-borderless">
              <tr>
                <td class="block p-2">
                  <table>
                    <tr>
                      <td>
                        <label class="form-label">Approved For Payment By:</label>
                        <strong>
                          {{ $voucher->approvedPaymentBy?->name ?? $voucher->payment_approver }}
                        </strong>
                      </td>
                    </tr>
                  </table>
                </td>
                <td class="block p-2">
                  <table>
                    <tr>
                      <td>
                        <label class="form-label">Released Payment By: </label>
                        <strong>{{ $voucher->releasedPaymentBy?->name ?? $voucher->payment_releaser }}</strong>
                      </td>
                    </tr>
                  </table>
                </td>
                <td class="block p-2">
                  <table>
                    <tr>
                      <td class="text-end">
                        <label class="form-label">Received Payment By: </label>
                        <strong>{{ $voucher->receivedPaymentBy?->full_name ?? $voucher->payment_receiver }}</strong>
                      </td>
                    </tr>
                  </table>
                </td>
              </tr>
            </table>
            @if($voucher->pettyCashItems()->count() > 0)
              <div class="row mt-4">
                <div class="col-3">
                </div>
                <section id="doc-title" class="text-center">
                  <h1>ATTACHMENTS</h1>
                </section>
                <div class="col-3">
                </div>
              </div>
              <div class="row mt-3 mb-3">
                <div class="col-1"></div>
                <div class="col-10">
                  @foreach($voucher->pettyCashItems as $pci)
                    @php
                      $attachments = $pci->attachments;
                    @endphp
                    @if(count($attachments) > 0)
                      <h3>PCV No. {{ $voucher->code }}.{{ $pci->code }}
                        <small class="no-print">
                          <a class="me-1 repd-record" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-replacepd" data-uuid="{{ $attachments->first()?->uuid }}"><i class="ti ti-refresh text-danger" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Reupload"></i>
                          </a>
                          <a class="me-1 rename-record" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#atmt-rename" data-url="{{ route('portal.media-files.rename', $attachments->first()?->uuid) }}" data-filename="{{ $attachments->first()?->name }}"><i class="ti ti-edit text-danger" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Rename Filename"></i>
                          </a>
                        </small>
                      </h3>
                      @php
                        $extension = pathinfo($attachments->first()->attachment, PATHINFO_EXTENSION);
                        $isImage = isImage($extension);
                        $isDocument = isDocument($extension);
                      @endphp
                      <form action="{{ route('portal.media-files.replacepd', $attachments->first()->uuid) }}" method="POST" enctype="multipart/form-data" id="replacementpd-form-{{ $attachments->first()->uuid }}" style="display:none;">
                        @csrf
                        <input type="file" name="replacementFile" accept=".docx, .pdf, .png, .jpg" id="file-inputpd-{{ $attachments->first()->uuid }}" style="display: none;" required>
                        <input type="hidden" name="modelFolder" value="Outflows">
                        <input type="hidden" name="modelClass" value="{{ class_basename($pci) }}">
                        <input type="hidden" name="modelCode" value="{{ encrypt($pci->code) }}">
                      </form>
                      @if ($isImage)
                        @php
                          $hasImage = true;
                        @endphp
                        <div class="item">
                          <a href="{{ route('portal.media-files.retrieve', $attachments->first()->uuid) }}" class="imageLink">
                            <i class="ti ti-external-link icon me-1"></i>View {{ $attachments->first()->name }}
                          </a>
                          <img class="image" src="{{ route('portal.media-files.retrieveImg', $attachments->first()->uuid) }}" style="display: none;" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="{{ $attachments->first()->name }}">
                      </div>
                      @elseif ($isDocument)
                        <a href="{{ route('portal.media-files.retrieve', $attachments->first()->uuid) }}">
                          <i class="ti ti-external-link icon me-1"></i>View {{ $attachments->first()->name }}
                        </a>
                      @endif
                      @if(!$loop->last)
                      <hr class="mb-3 mt-1">
                      @endif
                    @endif
                  @endforeach
                </div>
                <div class="col-1"></div>
              </div>
            @endif
            <!--DOCUMENT STAMP COMPONENT -->
            @if($voucher->approvers)
              @include('_partials.displays.document-stamp', [
                'entity' => $voucher
              ])
            @endif
            <div class="row d-flex justify-content-center">
              @include('_partials.signatories.show-page', ['entry' => $voucher])
            </div>
          </div>
        </div>