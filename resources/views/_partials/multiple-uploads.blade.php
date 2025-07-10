@include('_partials.modals.delete', ['entity' => 'Media File'])
@include('_partials.modals.replacewt', ['entity' => 'Bank Transfer File'])
{{-- @include('_partials.modals.replaceewt', ['entity' => 'CWT File']) --}}

<!-- Uploaded Files Start -->
<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    <div class="col-12">
      <div class="d-grid gap-2 mb-3">
        <div class="mt-1">
          <div class="form-label">Multiple Upload</div>
        </div>
        @if(auser()->type == 'deepend')
        <a href="{{ route(userside() .'.media-files.index', [
          'folder'=> $folder, 'model'=> class_basename($model),'id' => encrypt($model->code)
        ]) }}"
        class="btn btn-outline-primary">Upload</a>
        @else
        <a href="{{ route(userside() .'.media-files.index', [
          'folder'=> $folder, 'model'=> class_basename($model),'id' => encrypt($model->code)
        ]) }}"
        class="btn btn-outline-primary">Upload</a>
        @endif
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
              
            </span>
          </div>
        @endif
      </div>
    </div>
  </div>
@endif

@push('modals-push')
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
