@include('_partials.modals.delete', ['entity' => 'Media File'])
@include('_partials.modals.replacewt', ['entity' => 'Bank Transfer File'])
{{-- @include('_partials.modals.replaceewt', ['entity' => 'CWT File']) --}}

<!-- Uploaded Files Start -->
<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    <div class="col-12">
      <div class="d-grid gap-2 mb-3">
        <div class="mt-1">
          <div class="form-label">Supporting Documents</div>
        </div>

        <a href="{{ route(userside() .'.media-files.index', array_merge([
            'folder'=> $folder,
            'model'=> class_basename($model),
            'id' => encrypt($model->code)]
            , isset($breadcrumbs) ? ['breadcrumbs' => json_encode($breadcrumbs)] : [])
          ) }}"
        class="btn btn-outline-primary">Upload</a>

        <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#attach-link-modal">Attach Link</button>

      </div>
      @if($model->hasFormFile() || $model->attachments->count() > 0)
      <div class="text-center">
        <span class="text-center">
          @if($model->hasFormFile())
            <div class="form-label mb-0">Form File</div>

            <div class="d-flex justify-content-center align-items-center">

              <!-- View Links -->
              <div class="me-2">
                @if ($model->attachmentFormFile && $model->attachmentFormFile->attachment)
                  <a href="{{ route(userside(). '.media-files.retrieve', $model->ff_uuid) }}" target="_blank">
                    <i class="link ti ti-file-symlink me-1"></i> View Uploaded Form File
                  </a>
                @else
                  <div class="form-label mb-0 text-primary">
                    No Uploaded File
                  </div>
                @endif
              </div>

              <!-- Button Actions -->
              <div>
                @if ($model->attachmentFormFile && $model->attachmentFormFile->attachment)
                  @livewire('core.replace-button-modal', [
                    'type' => 'replace-file',
                    'uuid' => $model->ff_uuid,
                    'url' => route('portal.media-files.replace', ['uuid' => $model->ff_uuid, 'type' => 'replace-file']),
                    'modelFolder' => $folder,
                    'modelClass' => class_basename($model),
                    'modelCode' => encrypt($model->code)
                  ])
                @endif
              </div>
            </div>


          @endif
          @if(isset($statuses))
            @if (in_array("Tax certificate on-hand", $statuses))
              @if($model->hasEwtFile())
                {{-- <form action="{{ route('portal.media-files.replacewt', $model->ewt_uuid) }}" method="POST" enctype="multipart/form-data" id="replacementewt-form">
                  @csrf
                  <input type="file" name="replacementFile" accept=".pdf" id="fileewt-input" style="display: none;" required>
                  <input type="hidden" name="modelFolder" value="{{ $folder }}">
                  <input type="hidden" name="modelClass" value="{{ class_basename($model) }}">
                  <input type="hidden" name="modelCode" value="{{ encrypt($model->code) }}">
                </form> --}}
                <div class="form-label mb-0">CWT File</div>
                  <div class="d-flex justify-content-center align-items-center">
                    <!-- View Links -->
                    <div class="me-2">
                      @if ($model->attachmentEwtFile && $model->attachmentEwtFile->attachment)
                        <a href="{{ route(userside(). '.media-files.retrieve', $model->ewt_uuid) }}" target="_blank">
                          <i class="link ti ti-external-link me-1"></i> View Uploaded CWT File
                        </a>
                      @else
                        <div class="form-label mb-0 text-primary">
                          No Uploaded File
                        </div>
                      @endif
                    </div>


                    <!-- Button Actions -->
                    <div>
                      @if ($model->attachmentEwtFile && $model->attachmentEwtFile->attachment)
                        @livewire('core.replace-button-modal', [
                          'type' => 'replace-file',
                          'uuid' => $model->ewt_uuid,
                          'url' => route('portal.media-files.replace', ['uuid' => $model->ewt_uuid, 'type' => 'replace-file']),
                          'modelFolder' => $folder,
                          'modelClass' => class_basename($model),
                          'modelCode' => encrypt($model->code)
                        ])
                        <a class="me-1 delete-record" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete"
                          data-url="{{ route('portal.media-files.destroyCwt', ['invoice' => encrypt($model->id) ,'uuid' => encrypt($model->ewt_uuid)]) }}">
                          <i class="ti ti-x text-danger" data-bs-toggle="tooltip" data-bs-placement="right" title="" data-bs-original-title="Delete"></i>
                        </a>
                      @endif
                    </div>

                  </div>

              @endif
            @endif
          @endif

          <div class="form-label mt-1 mb-0">Supporting Files</div>
          @foreach($model->attachments as $file)
            @if(strpos($file->remarks, 'Tax certificate') !== false)
              @continue
            @endif
            @if(!empty($file->document_link))
              @continue
            @endif
            @if($file->type == 'sf')
              <a href="{{ route(userside(). '.media-files.retrieve', $file->uuid) }}"
                target="_blank"><i class="ti ti-file-symlink me-1"></i>{{$file->name}}</a>
              @if($file->remarks == 'wt_doc')
                <form class="d-none" action="{{ route('portal.media-files.replacewt', $file->uuid) }}" method="POST" enctype="multipart/form-data" id="replacementwt-form">
                  @csrf
                  <input type="file" name="replacementFile" accept=".pdf,.docx,.png,.jpg" id="filewt-input" style="display: none;" required>
                  <input type="hidden" name="modelFolder" value="{{ $folder }}">
                  <input type="hidden" name="modelClass" value="{{ class_basename($model) }}">
                  <input type="hidden" name="modelCode" value="{{ encrypt($model->code) }}">
                </form>
                <a class="me-1 delete-record" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-replacewt"><i class="ti ti-refresh text-danger" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Reupload"></i></a>
              @else
                <a class="me-1 rename-record" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#multiple-rename" data-url="{{ route('portal.media-files.rename', $file->uuid) }}" data-filename="{{ $file->name }}"><i class="ti ti-edit text-danger" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Rename Filename"></i>
                </a>
                <a class="me-1 delete-record" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('portal.media-files.destroy', encrypt($file->id)) }}"><i class="ti ti-x text-danger" data-bs-toggle="tooltip" data-bs-placement="right" title="" data-bs-original-title="Delete"></i>
                </a>
              @endif
                <br>
            @endif
          @endforeach
        </span>
      </div>
      @endif
    </div>
  </div>
</div>
<!-- Uploaded Files End -->


<!-- Alternative Doc Reference Link -->
@if ($model->attachments->contains(fn($attachment) => !empty($attachment->document_link)))
  <div class="card border-0 mb-3">
    <div class="card-body row m-1">
      <div class="col-12">
        <div class="d-grid gap-2 mb-3">
          <div class="mt-1">
            <div class="form-label">Alternative Doc Reference Links</div>
          </div>
        </div>
        @if($model->hasFormFile() || $model->attachments->count() > 0)
          <div class="text-center">
            <span class="text-center">

              @if($model->hasFormFile())
              <div class="form-label mb-0">Form File</div>
              <div class="d-flex justify-content-center align-items-center">

                <!-- View Links -->
                <div class="me-2">
                  @if ($model->attachmentFormFile && $model->attachmentFormFile->document_link)
                    <a href="{{ $model->attachmentFormFile->document_link }}" target="_blank">
                      <i class="link ti ti-external-link me-1"></i> View Document Link
                    </a>
                  @else
                    <div class="form-label mb-0 text-primary">
                      No Document Link
                    </div>
                  @endif
                </div>

                <!-- Button Actions -->
                <div>
                  @if ($model->attachmentFormFile && $model->attachmentFormFile->document_link)
                    @livewire('core.replace-button-modal', [
                      'type' => 'replace-link',
                      'uuid' => $model->ff_uuid,
                      'url' => route('portal.media-files.replace', ['uuid' => $model->ff_uuid, 'type' => 'replace-link']),
                      'modelFolder' => $folder,
                      'modelClass' => class_basename($model),
                      'modelCode' => encrypt($model->code)
                    ])
                  @endif
                </div>
              </div>
              @endif

              @if(isset($statuses))
                @if (in_array("Tax certificate on-hand", $statuses))
                  @if($model->hasEwtFile())

                    <div class="form-label mb-0">CWT File</div>
                    <div class="d-flex justify-content-center align-items-center">

                      <!-- View Links -->
                      <div class="me-2">
                        @if ($model->attachmentEwtFile && $model->attachmentEwtFile->document_link)
                          <a href="{{ $model->attachmentEwtFile->document_link }}" target="_blank">
                            <i class="link ti ti-external-link me-1"></i> View Document Link
                          </a>
                        @else
                          <div class="form-label mb-0 text-primary">
                            No Document Link
                          </div>
                        @endif
                      </div>

                      <!-- Button Actions -->
                      <div>
                        @if ($model->attachmentEwtFile && $model->attachmentEwtFile->document_link)
                          @livewire('core.replace-button-modal', [
                            'type' => 'replace-link',
                            'uuid' => $model->ewt_uuid,
                            'url' => route('portal.media-files.replace', ['uuid' => $model->ewt_uuid, 'type' => 'replace-link']),
                            'modelFolder' => $folder,
                            'modelClass' => class_basename($model),
                            'modelCode' => encrypt($model->code)
                          ])
                          <a class="me-1 delete-record" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete"
                            data-url="{{ route('portal.media-files.destroyCwt', ['invoice' => encrypt($model->id) ,'uuid' => encrypt($model->ewt_uuid)]) }}">
                            <i class="ti ti-x text-danger" data-bs-toggle="tooltip" data-bs-placement="right" title="" data-bs-original-title="Delete"></i>
                          </a>
                        @endif
                      </div>

                    </div>

                  @endif
                @endif
              @endif

              @foreach($model->attachments->where(fn($attachment) => !empty($attachment->document_link)) as $linkAttachment)
                @if($linkAttachment->uuid === ($model->ff_uuid ?? null) || $linkAttachment->uuid === ($model->ewt_uuid ?? null))
                  @continue
                @endif
                <div class="form-label mb-0">Supporting Links</div>
                <div class="d-flex justify-content-center align-items-center mt-2">
                  <div class="me-2">
                    <a href="{{ $linkAttachment->document_link }}" target="_blank">
                      <i class="link ti ti-external-link me-1"></i> {{ $linkAttachment->name }}
                    </a>
                  </div>
                  <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#replace-link-entry-{{ $linkAttachment->uuid }}" class="ms-2">
                    <i class="ti ti-refresh text-danger" data-bs-toggle="tooltip" data-bs-placement="right" title="Replace"></i>
                  </a>
                  <a class="me-1 delete-record" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('portal.media-files.destroy', encrypt($linkAttachment->id)) }}"><i class="ti ti-x text-danger" data-bs-toggle="tooltip" data-bs-placement="right" title="" data-bs-original-title="Delete"></i>
                  </a>
                </div>
              @endforeach

            </span>
          </div>
        @endif
      </div>
    </div>
  </div>
@endif

@push('modals-push')
  <div class="modal modal-blur fade" id="attach-link-modal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Attach Document Link(s)</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="{{ route(userside().'.media-files.attach-links', [
            'folder' => $folder,
            'model' => class_basename($model),
            'id' => encrypt($model->code),
        ]) }}" method="POST">
          @csrf
          <div class="modal-body">
            <div id="link-repeater-items"></div>
            <button type="button" class="btn btn-outline-primary btn-sm mt-2" id="add-link-row"><i class="ti ti-plus me-1"></i>Add Another Link</button>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary">Save Links</button>
          </div>
        </form>
      </div>
    </div>
  </div>
@endpush

@push('modals-push')
  @foreach($model->attachments->where(fn($attachment) => !empty($attachment->document_link)) as $linkAttachment)
    @if($linkAttachment->uuid === ($model->ff_uuid ?? null) || $linkAttachment->uuid === ($model->ewt_uuid ?? null))
      @continue
    @endif
    <div class="modal modal-blur fade" id="replace-link-entry-{{ $linkAttachment->uuid }}" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          <div class="modal-status bg-danger"></div>
          <form action="{{ route('portal.media-files.replace', ['uuid' => $linkAttachment->uuid, 'type' => 'replace-link']) }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
            @csrf
            <input type="hidden" name="modelFolder" value="{{ $folder }}">
            <input type="hidden" name="modelClass" value="{{ class_basename($model) }}">
            <input type="hidden" name="modelCode" value="{{ encrypt($model->code) }}">
            <div class="modal-body py-4">
              <div class="text-center mb-3">
                <h3>Replace Link Entry</h3>
                <div class="text-muted small">Update the link name and URL for this attachment.</div>
              </div>
              <div class="mb-3">
                <label class="form-label required">Link Name</label>
                <input type="text" name="entity_link_name" class="form-control" value="{{ $linkAttachment->name }}" required>
              </div>
              <div class="mb-3">
                <label class="form-label required">Document Link</label>
                <input type="url" name="entity_document_link" class="form-control" value="{{ $linkAttachment->document_link }}" placeholder="https://" required>
              </div>
            </div>
            <div class="modal-footer">
              <div class="w-100">
                <div class="row">
                  <div class="col">
                    <a href="#" class="btn w-100" data-bs-dismiss="modal">Cancel</a>
                  </div>
                  <div class="col">
                    <button type="submit" class="btn btn-danger w-100">Save Changes</button>
                  </div>
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  @endforeach

  <div class="modal modal-blur fade" id="multiple-rename" tabindex="-1" role="dialog" aria-hidden="true" data-cy="entity-delete">
    <div class="modal-dialog modal-sm" role="document">
      <div class="modal-content">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="modal-status bg-danger"></div>
        <div class="modal-body text-center py-4">
          <!-- Download SVG icon from http://tabler-icons.io/i/alert-triangle -->
          <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-danger icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 9v2m0 4v.01" /><path d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75" /></svg>
          <h3>Are you sure?</h3>
          <form id="multiple-rename-form" class="needs-validation" novalidat method="POST" enctype="multipart/form-data">
            @csrf
            @method('PATCH')
            <label class="form-label required">New Filename:</label>
            <input type="text" name="rename" class="form-control" id="multiple-rename-file-field">
            <input type="hidden" name="modelFolder" value="{{ $folder }}">
            <input type="hidden" name="modelClass" value="{{ class_basename($model) }}">
            <input type="hidden" name="modelCode" value="{{ encrypt($model->code) }}">
          </form>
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
                <button type="submit" form="multiple-rename-form" id="rename-btn" class="btn btn-danger w-100" data-cy="multiple-rename-confirm">
                  Rename
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endpush

@push('scripts')
  @include('_partials.modals.delete-js')
  {{-- <script>
    $(document).ready(function() {
        $('#replace-btn').on('click', function () {
            $('#file-input').click();
        });

        $('#file-input').on('change', function () {
            $('#replacement-form').submit();
        });
    });
  </script> --}}
  <script>
    // $(document).ready(function() {
    //     $('#replaceewt-btn').on('click', function () {
    //         $('#fileewt-input').click();
    //     });

    //     $('#fileewt-input').on('change', function () {
    //         $('#replacementewt-form').submit();
    //     });
    // });
  </script>
  <script>
    $(document).ready(function() {
        $('#replacewt-btn').on('click', function () {
            $('#filewt-input').click();
        });

        $('#filewt-input').on('change', function () {
            $('#replacementwt-form').submit();
        });
    });
  </script>
  <script>
    $(document).ready(function() {
      function addLinkRow() {
        var index = $('#link-repeater-items').find('[data-link-row]').length;
        var row = $('<div class="row g-2 mb-2 align-items-end" data-link-row></div>');

        row.append('<div class="col-md-4"><label class="form-label">Name</label><input type="text" name="links[' + index + '][name]" class="form-control" required></div>');
        row.append('<div class="col-md-7"><label class="form-label">Link</label><input type="url" name="links[' + index + '][link]" class="form-control" placeholder="https://" required></div>');
        row.append('<div class="col-md-1"><button type="button" class="btn btn-outline-danger btn-sm remove-link-row"><i class="ti ti-x"></i></button></div>');

        $('#link-repeater-items').append(row);
      }

      function reindexLinkRows() {
        $('#link-repeater-items').find('[data-link-row]').each(function(index) {
          $(this).find('input').each(function() {
            var name = $(this).attr('name');
            if (name) {
              $(this).attr('name', name.replace(/\[(\d+)\]/, '[' + index + ']'));
            }
          });
        });
      }

      addLinkRow();

      $('#add-link-row').on('click', function(e) {
        e.preventDefault();
        addLinkRow();
      });

      $(document).on('click', '.remove-link-row', function(e) {
        e.preventDefault();
        var rows = $('#link-repeater-items').find('[data-link-row]');

        if (rows.length > 1) {
          $(this).closest('[data-link-row]').remove();
          reindexLinkRows();
        } else {
          $(this).closest('[data-link-row]').find('input').val('');
        }
      });

      $('#attach-link-modal').on('hidden.bs.modal', function() {
        $('#link-repeater-items').empty();
        addLinkRow();
      });

      $('#multiple-rename').on('show.bs.modal', function(e) {
        var link = $(e.relatedTarget),
          url = link.data('url'),
          modal = $(this);

          $('#multiple-rename-file-field').val(link.data('filename'));
          $('#multiple-rename-form').attr('action', url);
      });
    });
  </script>
@endpush
