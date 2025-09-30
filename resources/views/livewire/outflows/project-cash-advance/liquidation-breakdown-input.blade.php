<div>
  <div class="row mb-3" id="liquidation-table">
    <div class="col-3">
    </div>
    <div class="col-6 text-center">
      <h1 style="font-weight:800">PROJECT LIQUIDATION FORM</h1>
    </div>
    <div class="col-3">
    </div>
    <div class="col-1"></div>
    <div class="col-10">
      <div class="card-table table-responsive">
        <table class="table table-bordered table-vcenter" style="border-color:black;">
          <tbody>
            <tr>
              <td class="col-12 m-0 pb-0 pt-1">
                <div>
                  <!-- Button -->
                  <div class="row mt-1 mb-1">
                    <div class="col-4 trlabel ps-2 pt-1">Liquidation Breakdown:</div>
                    <div class="col-8 mb-1">
                      <button class="btn btn-sm-new-variation btn-outline-primary add_liquidation_item" type="button"
                        wire:click.prevent="addrowDefault">
                        <i class="ti ti-code-plus me-1"></i>
                        Add Liquidation Item
                      </button>
                    </div>
                    @include('_partials.info-alert')
                  </div>
                  <!-- Repeater Item -->
                  @foreach ($itemArray as $itemIndex => $item)
                  <form 
                    wire:submit.prevent="{{ $item['lq_mode'] === 'edit' ? 'updateItem(' . $itemIndex . ')' : 'storeItem(' . $itemIndex . ')' }}"
                    enctype="multipart/form-data">
                    <div class="row mb-1">
                      <hr class="mb-3 mt-1">

                      <div class="col-md-11 col-11">

                        <div class="row mb-1">

                          <div class="col-3">
                            <div class="form-floating mb-3">
                              <input type="text" 
                                class="form-control lq_budget_item 
                                @error("itemArray.{$itemIndex}.lq_budget_item") is-invalid @enderror" 
                                wire:model="itemArray.{{ $itemIndex }}.lq_budget_item"
                                autocomplete="off"
                                @disabled($item['lq_mode'] == 'saved')>
                              <label for="lq_budget_item" class="form-label required">Budget Item</label>
                            </div>
                            @error("itemArray.{$itemIndex}.lq_budget_item")
                              <span class="text-danger" role="alert">
                                <small><strong>{{ $message }}</strong></small>
                              </span>
                            @enderror

                          </div>

                          <div class="col-6">
                            <div class="form-floating mb-3">
                              <input type="text" 
                                class="form-control lq_purpose @error("itemArray.{$itemIndex}.lq_purpose") is-invalid @enderror"  

                                wire:model="itemArray.{{ $itemIndex }}.lq_purpose"
                                autocomplete="off"
                                @disabled($item['lq_mode'] == 'saved')>
                              <label for="lq_purpose" class="form-label required">Purpose</label>
                              @error("itemArray.{$itemIndex}.lq_purpose")
                                <span class="text-danger" role="alert">
                                  <small><strong>{{ $message }}</strong></small>
                                </span>
                              @enderror
                            </div>
                          </div>

                          <div class="col-3">
                            <div class="form-floating mb-3">
                              <input type="date" 
                                class="form-control lq_date @error("itemArray.{$itemIndex}.lq_date") is-invalid @enderror"  

                                wire:model="itemArray.{{ $itemIndex }}.lq_date"
                                value="{{ date('Y-m-d') }}" 
                                autocomplete="off"
                                @disabled($item['lq_mode'] == 'saved')>
                              <label for="lq_date" class="form-label required">Date</label>
                              @error("itemArray.{$itemIndex}.lq_date")
                                <span class="text-danger" role="alert">
                                  <small><strong>{{ $message }}</strong></small>
                                </span>
                              @enderror
                            </div>
                          </div>

                        </div>

                        <div class="row">

                          <div class="col-3">
                            <div class="form-floating input-icon mb-3">
                              <input 
                                x-mask:dynamic="$money($input)"
                                type="text" 
                                class="maskedInput form-control lq_budget_amtx @error("itemArray.{$itemIndex}.lq_budget_amt") is-invalid @enderror"  
                                data-hidden-input="lq_budget_amt" 
                                wire:model.blur="itemArray.{{ $itemIndex }}.lq_budget_amt"
                                autocomplete="off"
                                @disabled($item['lq_mode'] == 'saved')>
                              {{-- <input type="hidden" id="lq_budget_amt" name="lq_budget_amt" class="lq_budget_amt" /> --}}
                              <label for="lq_budget_amt" class="form-label required">Budget Amount</label>
                              @error("itemArray.{$itemIndex}.lq_budget_amt")
                                <span class="text-danger" role="alert">
                                  <small><strong>{{ $message }}</strong></small>
                                </span>
                              @enderror
                            </div>
                          </div>

                          <div class="col-3">
                            <div class="form-floating input-icon mb-3">
                              <input 
                                x-mask:dynamic="$money($input)"
                                type="text" 
                                class="maskedInput form-control lq_actual_amtx @error("itemArray.{$itemIndex}.lq_actual_amt") is-invalid @enderror"
                                data-hidden-input="lq_actual_amt" 
                                wire:model.blur="itemArray.{{ $itemIndex }}.lq_actual_amt"
                                autocomplete="off"
                                @disabled($item['lq_mode'] == 'saved')>
                              {{-- <input type="hidden" id="lq_actual_amt" name="lq_actual_amt" class="lq_actual_amt" /> --}}
                              <label for="lq_actual_amt" class="form-label required">Actual Amount</label>
                              @error("itemArray.{$itemIndex}.lq_actual_amt")
                                <span class="text-danger" role="alert">
                                  <small><strong>{{ $message }}</strong></small>
                                </span>
                              @enderror
                            </div>
                          </div>

                          <div class="col-3">
                            <div class="form-floating mb-3">
                              <input 
                                type="text" 
                                class="form-control lq_supplier @error("itemArray.{$itemIndex}.lq_supplier") is-invalid @enderror"

                                wire:model="itemArray.{{ $itemIndex }}.lq_supplier"
                                autocomplete="off"
                                @disabled($item['lq_mode'] == 'saved')>
                              <label for="lq_supplier" class="form-label required">Supplier</label>
                              @error("itemArray.{$itemIndex}.lq_supplier")
                                <span class="text-danger" role="alert">
                                  <small><strong>{{ $message }}</strong></small>
                                </span>
                              @enderror
                            </div>
                          </div>

                          <div class="col-3">
                            <div class="form-floating mb-3">
                              <input 
                                type="text" 
                                class="form-control lq_ref @error("itemArray.{$itemIndex}.lq_ref") is-invalid @enderror"

                                wire:model="itemArray.{{ $itemIndex }}.lq_ref"
                                autocomplete="off"
                                @disabled($item['lq_mode'] == 'saved')>
                              <label for="lq_ref" class="form-label required">Reference No.</label>
                              @error("itemArray.{$itemIndex}.lq_ref")
                                <span class="text-danger" role="alert">
                                  <small><strong>{{ $message }}</strong></small>
                                </span>
                              @enderror
                            </div>
                          </div>
                          <!-- in this condition so it won't return to default -->
                          @if ($item['lq_mode'] == 'saved')

                            <!-- Disabled -->
                            <div class="col-12" @if ($item['lq_mode'] != 'saved') wire:ignore @endif>
                              <div class="mb-3">
                                <label for="" class="form-label required">Project</label>
                                <select  
                                  id=""
                                  class="form-control project_select @error("itemArray.{$itemIndex}.lq_project_id") is-invalid @enderror"
                                  wire:model="itemArray.{{ $itemIndex }}.lq_project_id"
                                  disabled
                                  >
                                  <option value="" selected disabled>
                                    Select Project
                                  </option>
                                  @foreach ($projects as $project)
                                    <option value="{{ $project->id }}"
                                      {{ $item['lq_project_id'] == $project->id ? 'selected' : '' }}>
                                      {{ $project->name }}
                                    </option>
                                  @endforeach
                                </select>
                                
                                @error("itemArray.{$itemIndex}.lq_project_id")
                                  <span class="text-danger" role="alert">
                                    <small><strong>{{ $message }}</strong></small>
                                  </span>
                                @enderror
                              </div>
                            </div>

                          @else
                            <!-- Not Disabled -->
                            <div class="col-12" @if ($item['lq_mode'] != 'saved') wire:ignore @endif>
                              <div class="mb-3">
                                <label for="" class="form-label required">Project</label>
                                <select  
                                  id="project_select{{ $itemIndex }}"
                                  class="form-control project_select @error("itemArray.{$itemIndex}.lq_project_id") is-invalid @enderror"
                                  wire:model="itemArray.{{ $itemIndex }}.lq_project_id"
                                  required
                                  >
                                  <option value="" selected disabled>
                                    Select Project
                                  </option>
                                  @foreach ($projects as $project)
                                    <option value="{{ $project->id }}"
                                      {{ $item['lq_project_id'] == $project->id ? 'selected' : '' }}>
                                      {{ $project->name }}
                                    </option>
                                  @endforeach
                                </select>
                                
                                @error("itemArray.{$itemIndex}.lq_project_id")
                                  <span class="text-danger" role="alert">
                                    <small><strong>{{ $message }}</strong></small>
                                  </span>
                                @enderror
                              </div>
                            </div>

                          @endif

                          <div class="col-6">
                            <div class="form-floating mb-3">
                              <select  
                                id=""
                                class="form-control @error("itemArray.{$itemIndex}.lq_vat_category") is-invalid @enderror"
                                wire:model="itemArray.{{ $itemIndex }}.lq_vat_category"
                                @disabled($item['lq_mode'] == 'saved')
                                >
                                <option value="" selected disabled>
                                  Select VAT Category
                                </option>
                                <option value="domestic_purchase_of_goods">
                                  Domestic Purchase of Goods
                                </option>
                                <option value="domestic_purchase_of_services">
                                  Domestic Purchase of Services
                                </option>
                                <option value="purchases_not_qualified_for_input_vat">
                                  Purchases Not Qualified For Input VAT
                                </option>
                                <option value="non_deductible">
                                  Non-Deductible
                                </option>
                              </select>
                              <label for="" class="form-label required">VAT Category</label>
                              @error("itemArray.{$itemIndex}.lq_vat_category")
                                <span class="text-danger" role="alert">
                                  <small><strong>{{ $message }}</strong></small>
                                </span>
                              @enderror
                            </div>
                          </div>

                          <div class="col-6">
                            <div class="form-floating mb-3">
                              <select 
                                class="form-control @error("itemArray.{$itemIndex}.lq_deductibility") is-invalid @enderror"
                                wire:model="itemArray.{{ $itemIndex }}.lq_deductibility"
                                @disabled($item['lq_mode'] == 'saved')
                                >
                                <option value="" selected disabled>
                                  Select Deductibility
                                </option>
                                <option value="non_deductible">
                                  Non-Deductible
                                </option>
                                <option value="deductible">
                                  Deductible
                                </option>
                              </select>
                              <label for="" class="form-label required">Deductibility</label>
                              @error("itemArray.{$itemIndex}.lq_deductibility")
                                <span class="text-danger" role="alert">
                                  <small><strong>{{ $message }}</strong></small>
                                </span>
                              @enderror
                            </div>
                          </div>

                          <div class="col-12">
                            @if ($item['lq_id'] !== null && $item['lq_mode'] == 'saved')
                              @forelse($item['lq_attachment_collections'] as $attachment)
                                @if ($attachment->attachment != null)
                                  <h3>
                                    {{ $projectCashAdvance->code }}.{{ $item['lq_code'] }}
                                    <small class="no-print">
                                    </small>
                                  </h3>
                                  <a 
                                    href="{{ route('portal.media-files.retrieve', $attachment->uuid) }}"
                                    target="_blank"
                                    >
                                    <i class="ti ti-external-link icon me-1"></i>
                                    View
                                    {{ $attachment->name }}
                                  </a>
                                @else
                                  <h3>
                                    {{ $projectCashAdvance->code }}.{{ $item['lq_code'] }}
                                  </h3>
                                  <small class="form-label mb-0 text-primary">
                                    No Uploaded File
                                  </small>
                                @endif
                              @empty
                                <span class="text-warning">
                                  <i class="ti ti-alert-triangle"></i>
                                  Missing Attachment, link a new File.
                                </span>
                              @endforelse
                            @else
                              <div class="form-floating mb-3">
                                <input 
                                  type="file" 
                                  class="form-control lq_attachment @error("itemArray.{$itemIndex}.lq_attachment") is-invalid @enderror"
                                  name="lq_attachment" 
                                  autocomplete="off" 
                                  wire:model="itemArray.{{ $itemIndex }}.lq_attachment"
                                  accept="image/png, image/jpeg, .pdf"
                                  wire:loading.attr="disabled"
                                  wire:target="itemArray.{{ $itemIndex }}.lq_attachment"
                                  @disabled($item['lq_mode'] == 'saved')
                                  >
                                <label for="lq_attachment" 
                                  class="form-label {{ $item['lq_mode'] == 'edit' ? '' : 'required' }}"> 
                                    Attachment
                                    @if ($item['lq_mode'] == 'edit')
                                      <small class="text-muted">(Upload a file if replacing the attachment)</small>
                                    @endif
                                </label>
                                @error("itemArray.{$itemIndex}.lq_attachment")
                                  <span class="text-danger" role="alert">
                                    <small><strong>{{ $message }}</strong></small>
                                  </span>
                                @enderror
                              </div>

                              <p class="text-muted text-center my-2">
                                You can either <strong>upload a File</strong> or provide a <strong>Dropbox / Google Drive link</strong> to the document.
                              </p>
                            @endif

                            @if ($item['lq_id'] !== null && $item['lq_mode'] == 'saved')
                              @forelse($item['lq_attachment_collections'] as $attachment)
                                @if ($attachment->document_link != null)
                                  <h3>
                                    {{ $projectCashAdvance->code }}.{{ $item['lq_code'] }}
                                    <small class="no-print">
                                    </small>
                                  </h3>
                                  <a 
                                    href="{{ $attachment->document_link }}"
                                    target="_blank"
                                    >
                                    <i class="ti ti-external-link icon me-1"></i>
                                    View
                                    {{ $attachment->name }} Link
                                  </a>
                                @else
                                  <h3>
                                    {{ $projectCashAdvance->code }}.{{ $item['lq_code'] }}
                                  </h3>
                                  <small class="form-label mb-0 text-primary">
                                    No Document Link
                                  </small>
                                @endif
                              @empty
                                <span class="text-warning">
                                  <i class="ti ti-alert-triangle"></i>
                                  Missing Document link.
                                </span>
                              @endforelse
                            @else
                              <div class="form-floating mb-3">
                                <input 
                                  type="text" 
                                  class="form-control @error("itemArray.{$itemIndex}.lq_document_link") is-invalid @enderror"
                                  name="lq_document_link" 
                                  autocomplete="off" 
                                  wire:model="itemArray.{{ $itemIndex }}.lq_document_link"
                                  placeholder="e.g https://drive.google.com/..."
                                  wire:loading.attr="disabled"
                                  wire:target="itemArray.{{ $itemIndex }}.lq_document_link"
                                  @disabled($item['lq_mode'] == 'saved')
                                  >
                                <label for="lq_document_link" 
                                  class="form-label {{ $item['lq_mode'] == 'edit' ? '' : 'required' }}"> 
                                    Document Link
                                </label>
                                @error("itemArray.{$itemIndex}.lq_document_link")
                                  <span class="text-danger" role="alert">
                                    <small><strong>{{ $message }}</strong></small>
                                  </span>
                                @enderror
                              </div>
                            @endif
                            
                            <div wire:loading wire:target="itemArray.{{ $itemIndex }}.lq_attachment">
                              <span class="text-success">
                                <strong>Uploading...</strong>
                              </span>
                            </div>
                          </div>

                        </div>


                      </div>

                      <!-- Repeater Buttons -->
                      <div class="col-md-1 col-1">
                        <div class="d-flex flex-column">
                          @if ($item['lq_mode'] == 'edit' || $item['lq_mode'] == 'create')
                            <div class="p-2">
                              <button 
                                class="btn btn-icon btn-ghost-success save-btn" 
                                type="submit"
                                data-bs-toggle="tooltip" 
                                data-bs-placement="bottom" 
                                data-bs-original-title="Save Liquidation"
                                wire:loading.attr="disabled"
                                wire:target="itemArray.{{ $itemIndex }}.lq_attachment"
                                >
                                <i class="ti ti-device-floppy icon"></i>
                              </button>
                            </div>
                          @else
                            <div class="p-2">
                              <button 
                                class="btn btn-icon btn-ghost-primary edit-btn" 
                                type="button"
                                data-bs-toggle="tooltip" 
                                data-bs-placement="bottom" 
                                data-bs-original-title="Edit Liquidation"
                                wire:loading.attr="disabled"
                                wire:target="itemArray.{{ $itemIndex }}.lq_attachment"
                                wire:click.prevent="toggleEdit({{ $itemIndex }})"
                                >
                                <i class="ti ti-pencil icon"></i>
                              </button>
                            </div>
                          @endif
                          
                          @if (!$loop->first)
                            <div class="p-2">
                              <button 
                                class="btn btn-icon btn-ghost-danger lq-item-delete" 
                                type="button"
                                data-bs-toggle="tooltip" 
                                data-bs-placement="bottom" 
                                data-bs-original-title="Delete Liquidation"
                                wire:click.prevent="removeItem({{ $itemIndex }})"
                                >
                                <i class="ti ti-trash icon"></i>
                              </button>
                            </div>
                          @endif

                        </div>
                      </div>

                    </div>
                  </form>
                  @endforeach
                  
                </div>
                {{-- <span>Updated: {{ now() }}</span> --}}
                <div class="mt-3 mb-2">
                  <strong>Total Budget Amount:</strong>
                  <strong id="ca_budget_breakdown">
                    <span class="text-success me-1">
                      &nbsp;
                      {{ decimy($total_budget) }}
                    </span>
                    <i class="ti ti-checks text-success"></i>
                  </strong>
                  <strong>Total Actual Amount:</strong>
                  <strong id="ca_amt_breakdown">
                    <span class="text-success me-1">
                      &nbsp;
                      {{-- {{ monefy($advanceEntry->actual_amt, getDocSymbol($advanceEntry)) }} --}}
                      {{ decimy($total_actual) }}
                    </span>
                    <i class="ti ti-checks text-success"></i>
                  </strong>
                  <small id="ca_amt_msg">
                    @if ($total_actual == $total_budget)
                      <strong>Liquidation breakdown</strong> matched with <strong>total budget amount</strong>.
                    @elseif ($total_actual > $total_budget)
                      Cash to <span class="text-danger">reimburse: {{ decimy($total_variance)  }}</span>.
                    @else
                      Cash to <span class="text-success">return: {{ decimy($total_variance)  }}</span>.
                    @endif
                  </small>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

@script
  <script>
    $(".project_select").select2({
      dropdownAutoWidth: true,
      width: '100%',
      placeholder: "Select a Project",
    });

    // $(document).on('click', '.edit-btn', function(){
    //   setTimeout(function() {
    //     $(".project_select").select2({
    //       dropdownAutoWidth: true,
    //       width: '100%',
    //       placeholder: "Select a Project",
    //     });
    //   }, 500);
    // });

    // $(document).on('click', '.add_liquidation_item', function() {
    //   setTimeout(function() {
    //     $(".project_select").select2({
    //       dropdownAutoWidth: true,
    //       width: '100%',
    //       placeholder: "Select a Project",
    //     });
    //   }, 500);

    // });

    Livewire.on('disable_project_select', function (index) {
      setTimeout(function() {
        var item_index = index[0].item_index;
        $("#project_select" + item_index).prop('disabled', true);
      }, 500);
    });

    Livewire.on('populate_project', function (index) {

      setTimeout(function() {
        var item_index = index[0].item_index;
        var option_value = index[0].project_id;

        $("#project_select" + item_index).select2({
          dropdownAutoWidth: true,
          width: '100%',
          placeholder: "Select a Project",
        }).val(option_value).trigger('change');

        $("#project_select" + item_index).on('change', function (e) {
          let value = $(this).val();
          Livewire.dispatch('setProject', { item_index: item_index, value: value });
        });

      }, 500);

    });
  
  </script>
  
@endscript