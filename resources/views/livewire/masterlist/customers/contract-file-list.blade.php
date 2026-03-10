<div>
  <div class="card mb-3">
    <div class="card-header py-2 d-flex justify-content-between align-items-start">
    
      <div>
        <h3 class="card-title mb-1">Contract Files</h3>
        <small class="text-muted">
            Upload and manage the customer's contract-related and credential documents for verification and record-keeping purposes.
        </small>
      </div>

      <button class="store-contract btn btn-sm-new-variation btn-outline-primary"
          type="button"
          data-customer_code="{{ encrypt($customer->code) }}"
          data-bs-toggle="modal"
          data-bs-target="#modal-edit-files">
      <i class="ti ti-plus fs-3 me-1"></i> Add File
      </button>

    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table card-table table-vcenter">
          <thead>
            <tr>
              <th class="dtheader">Contract No</th>
              <th class="dtheader">Status</th>
              <th class="dtheader text-center">File</th>
              <th class="dtheader">Name</th>
              <th class="dtheader">Contract Date</th>
              <th class="dtheader">Doc Type</th>
              <th class="dtheader">Date Uploaded</th>
              <th class="dtheader w-1"></th>
            </tr>
          </thead>
          <tbody>
            @forelse ($contract_files as $file)
              <tr>
                <!-- Contract No. -->
                <td>{{ $file->code }}</td>
                <!-- Status -->
                <td>
                  <span class="contract-stat-marker badge badge-pill bg-{{ $file->is_active? 'primary':'secondary' }}">{{ $file->is_active? 'Active': 'Inactive' }}</span>
                </td>
                <!-- File -->
                <td>

                  @if ($file->filepath())
                    <a target="_blank" href="{{ route('portal.media-files.retrieve', $file->ff_uuid) }}" class="card card-sm p-0">
                      <div class="card-body p-2">
                        <div class="row align-items-center">
                          <div class="col-auto">
                            <span class="avatar avatar-sm bg-muted-lt"><i class="ti ti-file-description icon"></i></span>
                          </div>
                          <div class="col ps-1">
                            <span>{{ $file->remarks ?? '' }}</span>
                            <div class="text-muted fs-5">
                              {{ strtoupper(pathinfo($file->filepath(), PATHINFO_EXTENSION)) }}
                              <i class="ti ti-point-filled mid-dot"></i>
                              {{ getFileSize($file->filepath()) }}
                            </div>
                          </div>
                        </div>
                      </div>
                    </a>
                  @endif

                  <!-- Document Link Card -->
                  @if ($file->document_link)
                    <a target="_blank" href="{{ $file->document_link }}" class="card card-sm p-0">
                      <div class="card-body p-2">
                        <div class="row align-items-center">
                          <div class="col-auto">
                            <span class="avatar avatar-sm bg-muted-lt"><i class="ti ti-link icon"></i></span>
                          </div>
                          <div class="col ps-1">
                            <span>Document Link</span>
                            <div class="text-muted fs-5 text-truncate" title="{{ $file->document_link }}">
                              {{ parse_url($file->document_link, PHP_URL_HOST) }}
                            </div>
                          </div>
                        </div>
                      </div>
                    </a>
                  @endif

                </td>
                <!-- Name -->
                <td>{{ $file->name }}</td>
                <!-- Contract Date -->
                <td>
                  {{ date('M d, Y', strtotime($file->contract_date)) ?? '' }}
                </td>
                <!-- Doc Type -->
                <td>
                  {{ ucfirst($file->type) }}
                </td>
                <!-- Date Uploaded -->
                <td>
                  {{ date('M d, Y', strtotime($file->created_at)) ?? '' }}
                </td>
                <!-- Actions -->
                <td>
                  <div class="dropdown">
                    <a href="#" class="btn btn-ghost-primary px-0" data-bs-toggle="dropdown" aria-expanded="false">
                      <i class="ti ti-dots-vertical fs-3"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end">
                      <a href="javascript:void(0);" class="dropdown-item update-contract" 
                        data-bs-toggle="modal" 
                        data-customer_code="{{ encrypt($customer->code) }}"
                        data-id="{{ $file->id }}" 
                        data-bs-target="#modal-edit-files">
                        <i class="ti ti-pencil icon me-2"></i>Edit
                      </a>
                      <a href="javascript:void(0);" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#delete-file" data-url="{{ route('portal.customer-files.destroy', ['customer_id' => encrypt($customer->code), 'id' => $file->id]) }}">
                        <span class="text-danger"><i class="ti ti-trash icon me-2"></i>Delete</span>
                      </a>
                    </div>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="10">
                  @include('_partials.empty-with-add')
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>


@push('modals-push')
  <div class="modal modal-blur fade" id="delete-file" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm" role="document">
      <div class="modal-content">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="modal-status bg-danger"></div>
        <div class="modal-body text-center py-4">
          <!-- Download SVG icon from http://tabler-icons.io/i/alert-triangle -->
          <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-danger icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 9v2m0 4v.01" /><path d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75" /></svg>
          <h3>Are you sure?</h3>
          <div class="text-muted">Do you really want to remove this <b>Contract File</b>? All related data will also be deleted.</div>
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
                <form id="delete-file-form" method="POST">
                  @csrf
                  @method('DELETE')
                  <button type="submit" id="delete-file-btn" class="btn btn-danger w-100" data-cy="delete-file-confirm">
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

  <div class="modal modal-right fade" id="modal-edit-files" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="contract-modal-title">Add Contract File</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="contract-file-form" class="needs-validation" novalidate method="POST" enctype="multipart/form-data">
          @csrf
          @method('PATCH')
          {{-- <input type="hidden" name="project_cipher" value="{{ $cipher }}"> --}}
          <div class="modal-body">

            <div class="mb-3">
              <div class="d-flex py-1 align-items-center">
                <div class="flex-fill">
                  <div class="form-label required">Contract File</div>
                  <small class="d-none" id="current_contract">Current File: <b id="contract_file_exists"></b></small>
                  <input type="file" id="contract_file_field" name="contract_file" class="form-control" accept=".pdf, .doc, .docx" />
                  {{-- <span>Please upload image less than 5MB.</span> --}}
                  <span>Please upload file less than 5MB. Supported File Format: PDF, DOC, DOCX</span>
                </div>
              </div>

              <p class="text-muted text-center my-2">
                You can either <strong>upload a File</strong> or provide a <strong>Dropbox / Google Drive link</strong> to the document.
              </p>

              <div class="d-flex py-1 align-items-center">
                <div class="flex-fill">
                  <div class="form-label required">Document Link</div>
                  <small class="d-none" id="current_contract">Current File: <b id="contract_file_exists"></b></small>
                  <input 
                    type="text" 
                    id="document_link" 
                    name="document_link" 
                    class="form-control" 
                    placeholder="e.g https://drive.google.com/..." />
                  <span class="text-muted text-center">Make sure the document link is accessible.</span>
                </div>
              </div>

            </div>

            <div class="mb-3">
              <label class="form-label required">File Name</label>
              <input type="text" name="name" id="file_name" class="form-control" required>
            </div>

            <div class="mb-3">
              <label class="form-label required">Contract Date</label>
              <div class="input-icon">
                <span class="input-icon-addon">
                  <i class="ti ti-calendar icon"></i>
                </span>
                <input type="date" class="form-control" id="contract_date_field" name="contract_date" placeholder="Select a date" id="datepicker-icon-prepend" value="{{ date('Y-m-d') }}" required/>
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label required">Document Type</label>
              <select class="form-select" id="doc_type_field" name="doc_type" required>
                <option value="agreement">Agreement</option>
                <option value="amendment">Amendment</option>
                <option value="addendum">Addendum</option>
              </select>
            </div>

            <div class="mb-3">
              <label class="form-label required">Contract Status</label>
              <select class="form-select" id="is_active_field" name="is_active" required>
                <option value="1">Active</option>
                <option value="0">Inactive</option>
              </select>
            </div>

            <div class="mb-3">
              <label class="form-label">Remarks</label>
              <textarea type="text" id="remarks_field" class="form-control" name="remarks" rows="2" placeholder="Remarks"></textarea>
            </div>
          </div>

          <div class="modal-footer">
            <button type="button" class="btn flex-grow-1" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary flex-grow-1" id="submit_contract_file">Save</button>
          </div>

        </form>
      </div>
    </div>
  </div>
@endpush

@push('scripts')
  <script>
    $(document).on('click', '.store-contract', function () {
      var customer_code = $(this).data('customer_code');
      var url = route('portal.customer-files.store', customer_code);
      var modal = $('#contract-file-form');

      $('#contract-modal-title').text('New Contract File');

      modal.attr('action', url);
      modal.find('input[name=_method]').val('POST');
      modal.find('#form-submit-btn').text('Save');
      var currentContract = modal.find('#current_contract');
      if (!currentContract.hasClass('d-none')) {
          currentContract.addClass('d-none');
      }

      $('#contract-file-form')[0].reset();
      $(':input','#contract-file-form')
        .not(':button, :submit, :reset, :hidden')
        .val('')
        .prop('checked', false)
        .prop('selected', false);
    });

    $(document).on('click', '.update-contract', function () {
      var customer = $(this).data('customer_code');
      var contract_id = $(this).data('id');
      var modal = $('#contract-file-form');
      var url = route('portal.customer-files.update', {
        customer_id: customer,
        id: contract_id
      });

      $('#form-title').text('Update Contract File');
      modal.attr('action', url);
      modal.find('input[name=_method]').val('PATCH');

      $.get(route('portal.customer-files.edit', {
        id: contract_id
      }), function (data) {
        var currentContract = modal.find('#current_contract');
        if (currentContract.hasClass('d-none')) {
          currentContract.removeClass('d-none');
        }
        modal.find('#contract_file_exists').text(data.path);
        modal.find('#document_link').val(data.document_link);
        modal.find('#contract_file_field').val(data.cf.contract_file);
        modal.find('#file_name').val(data.cf.name);
        modal.find('#contract_date_field').val(data.cf.contract_date);
        modal.find('#doc_type_field').val(data.cf.type).trigger('change');
        modal.find('#is_active_field').val(data.cf.is_active).trigger('change');
        modal.find('#remarks_field').html(data.cf.remarks);
        modal.find('#form-submit-btn').text('Save');
      });
    });
  </script>

  <script>
  $('#delete-file-btn').on('click',function(e){
    $('#delete-file-btn').prop('disabled', true);
    $("#delete-file-form").trigger( "submit" );
  })
  </script>

  <script type="text/javascript">
    $('#delete-file').on('show.bs.modal', function(e) {
      var link = $(e.relatedTarget),
        url = link.data('url'),
        modal = $(this);
      $('#delete-file-form').attr('action', url);
    });
  </script>
@endpush
