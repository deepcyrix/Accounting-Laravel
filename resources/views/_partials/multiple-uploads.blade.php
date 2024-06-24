@include('_partials.modals.delete', ['entity' => 'Media File'])
@include('_partials.modals.replace', ['entity' => 'Media File'])
@include('_partials.modals.replacewt', ['entity' => 'Bank Transfer File'])
@include('_partials.modals.replaceewt', ['entity' => 'EWT File'])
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
            <form action="{{ route('portal.media-files.replace', $model->ff_uuid) }}" method="POST" enctype="multipart/form-data" id="replacement-form">
              @csrf
              <input type="file" name="replacementFile" accept=".pdf" id="file-input" style="display: none;" required>
              <input type="hidden" name="modelFolder" value="{{ $folder }}">
              <input type="hidden" name="modelClass" value="{{ class_basename($model) }}">
              <input type="hidden" name="modelCode" value="{{ encrypt($model->code) }}">
            </form>
            <div class="form-label mb-0">Form File</div>
            <a href="{{ route(userside(). '.media-files.retrieve', $model->ff_uuid) }}" target="_blank"><i class="link ti ti-file-symlink me-1"></i>View Uploaded Form File</a>
            <a class="me-1 delete-record" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-replace"><i class="ti ti-refresh text-danger" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Reupload"></i>
            </a>
          @endif
          @if(isset($statuses))
            @if (in_array("Tax certificate on-hand", $statuses))
              @if($model->hasEwtFile())
              <form action="{{ route('portal.media-files.replaceewt', $model->ewt_uuid) }}" method="POST" enctype="multipart/form-data" id="replacementewt-form">
                @csrf
                <input type="file" name="replacementFile" accept=".pdf" id="fileewt-input" style="display: none;" required>
                <input type="hidden" name="modelFolder" value="{{ $folder }}">
                <input type="hidden" name="modelClass" value="{{ class_basename($model) }}">
                <input type="hidden" name="modelCode" value="{{ encrypt($model->code) }}">
              </form>
              <div class="form-label mt-1 mb-0">EWT File</div>
                <a href="{{ route(userside(). '.media-files.retrieve', $model->ewt_uuid) }}" target="_blank"><i class="ti ti-file-symlink me-1"></i>View uploaded EWT File</a>
                <a class="me-1 delete-record" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-replaceewt"><i class="ti ti-refresh text-danger" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Reupload"></i>
                </a>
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

@push('scripts')
  @include('_partials.modals.delete-js')
  <script>
    $(document).ready(function() {
        $('#replace-btn').on('click', function () {
            $('#file-input').click();
        });

        $('#file-input').on('change', function () {
            $('#replacement-form').submit();
        });
    });
  </script>
  <script>
    $(document).ready(function() {
        $('#replaceewt-btn').on('click', function () {
            $('#fileewt-input').click();
        });

        $('#fileewt-input').on('change', function () {
            $('#replacementewt-form').submit();
        });
    });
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
@endpush
