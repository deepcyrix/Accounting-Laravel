<div>
  <div class="row">
    <div class="col-12 mb-1">
      <button type="button" class="btn btn-sm-new-variation btn-outline-primary me-2" wire:click.prevent="addrowDefault">
        <i class="ti ti-plus"></i> Add Expense Item
      </button>
    </div>
  </div>

  <div id="repeated-form">
    @foreach($itemArray as $itemIndex => $item)
      <div class="row mb-3">
        <div class="col-md-11 col-11">
          <div class="d-flex flex-column">
            <input type="hidden" name="pr_item_group[{{ $loop->iteration }}][particular_id]" value="{{ $item['particular_id'] ?? '' }}">
            <div class="d-flex flex-row">
              <div class="me-1">
                <input
                  type="text"
                  name="pr_item_group[{{ $loop->iteration }}][expense_item]"
                  wire:model.defer="itemArray.{{ $itemIndex }}.expense_item"
                  aria-label="Expense Item"
                  class="expense_item form-control @error('itemArray.' . $itemIndex . '.expense_item') is-invalid @enderror me-1"
                  placeholder="Expense Item"
                  required
                  value="{{ $item['expense_item'] ?? '' }}"
                >
                @include('_partials.validation', ['invalid' => 'enter expense item'])
              </div>

              <div class="input-group">
                <span class="input-group-text" style="height: 36px; background-color: transparent;">
                  {{ getCurrencySymbol() }}
                </span>
                <input
                  type="text"
                  name="pr_item_group[{{ $loop->iteration }}][expense_item_amt]"
                  wire:model.live="itemArray.{{ $itemIndex }}.expense_item_amt"
                  x-mask:dynamic="$money($input)"
                  class="form-control expense_item_amt @error('itemArray.' . $itemIndex . '.expense_item_amt') is-invalid @enderror input-right-radius"
                  placeholder="Amount"
                  step="0.01"
                  required
                  value="{{ $item['expense_item_amt'] ?? '' }}"
                >
                @include('_partials.validation', ['invalid' => 'enter expense item amount'])
              </div>
            </div>

            <div class="d-flex flex-row">
              {{-- @if (!($form_type == 'edit' && isset($item['attachments']) && count($item['attachments']) > 0))
                <div class="d-flex flex-column me-1 expense_file" wire:ignore>
                  <input
                    type="file"
                    name="pr_item_group[{{ $loop->iteration }}][expense_item_file]"
                    aria-label="Attachment"
                    class="form-control mt-1 me-1 @error('itemArray.' . $itemIndex . '.expense_item_file') is-invalid @enderror"
                    placeholder="Attachment"
                    accept=".pdf, .jpeg, .jpg, .png"
                  >
                  @include('_partials.validation', ['invalid' => 'upload expense file'])
                  @if (old('pr_item_group'))
                    <small class="text-muted fst-italic">Note: Files must be reuploaded after form errors.</small>
                  @endif
                </div>
              @endif --}}

              <div class="d-flex flex-column flex-fill expense_purpose">
                  <input
                    type="text"
                    name="pr_item_group[{{ $loop->iteration }}][expense_item_purpose]"
                    wire:model.defer="itemArray.{{ $itemIndex }}.expense_item_purpose"
                    aria-label="Purpose"
                    class="form-control mt-1"
                    placeholder="Purpose"
                    value="{{ $item['expense_item_purpose'] ?? '' }}"
                  >
                  @include('_partials.validation', ['invalid' => 'write the purpose of your request'])
              </div>
            </div>
            @if ($form_type == 'edit')
              @php
                if (isset($item['attachments'])) {
                  $attachments = collect($item['attachments'])->map(function ($attachment) {
                    return (object) $attachment;
                  });
                }
                else {
                  $attachments = collect([]);
                }
              @endphp
              <div class="">
                @if(count($attachments) > 0)
                  <div class="d-flex flex-row">
                    <div>
                      <h3>PRF No. {{ $item['item_code'] }}
                        {{-- <small class="no-print">
                          <a class="me-1 rename-record" href="javascript:void(0);" data-bs-toggle="modal"
                            data-bs-target="#atmt-rename" data-url="{{ route('portal.media-files.rename', $attachments->first()?->uuid) }}"
                            data-filename="{{ $attachments->first()?->name }}"
                            >
                            <i class="ti ti-edit text-danger" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Rename Filename"></i>
                          </a>
                        </small> --}}
                      </h3>
                    </div>
                  </div>
                  <div>
                    <small class="fs-5">
                      <a href="{{ $attachments->first()->document_link }}" target="_blank">
                        <i class="ti ti-external-link icon me-1"></i>View Link
                      </a>
                    </small>
                  </div>
                @endif
              </div>
              <div class="d-flex flex-row with_attachments">
                @if(count($attachments) > 0)
                  @php
                    $extension = pathinfo($attachments->first()->attachment, PATHINFO_EXTENSION);
                    $isImage = in_array($extension, ['jpeg', 'jpg', 'png', 'gif']);
                    $isDocument = in_array($extension, ['pdf', 'doc', 'docx', 'txt']);
                  @endphp

                  @if ($isImage)
                    @php
                      $hasImage = true;
                    @endphp
                    <div class="item">
                      <a href="{{ route('portal.media-files.retrieve', $attachments->first()->uuid) }}" class="imageLink" target="_blank">
                        <i class="ti ti-external-link icon me-1"></i>View {{ $attachments->first()->name }}
                      </a>
                    </div>
                  @elseif ($isDocument)
                    <a href="{{ route('portal.media-files.retrieve', $attachments->first()->uuid) }}" target="_blank">
                      <i class="ti ti-external-link icon me-1"></i>View {{ $attachments->first()->name }}
                    </a>
                  @endif
                @endif
              </div>
            @endif
          </div>
        </div>

        <div class="col-md-1 col-1">
          @php
            $hasItemAttachments = collect($item['attachments'] ?? [])->filter(function ($attachment) {
              return !empty($attachment->attachment) || !empty($attachment->document_link) || !empty($attachment->uuid);
            })->count() > 0;
          @endphp
          @if (count($itemArray) > 1)
            <button class="btn btn-icon btn-ghost-danger pr-item-delete" type="button" data-item-index="{{ $itemIndex }}" data-has-attachments="{{ $hasItemAttachments ? 'true' : 'false' }}">
              <i class="ti ti-trash icon"></i>
            </button>
          @endif
        </div>
      </div>
    @endforeach
  </div>

  <div class="mb-2">
    <input type="hidden" name="total_amt_breakdown_inp" id="total_amt_breakdown_inp" value="{{ $total }}">
    <strong>Total:</strong>
    <strong id="total_amt_breakdown" style="border-bottom-style: double;">
      {{-- 0.00 --}}
      {{ format2Dec($total) }}
    </strong>
    <strong id="breakdown_cta"></strong>
  </div>
  {{-- <input type="hidden" name="pr_item_group" value="{{ json_encode($itemArray) }}"> --}}
</div>
