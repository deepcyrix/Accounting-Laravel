<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    <div class="col-12">
      <div class="d-grid gap-2 mb-3">
        <div class="mt-1">
          <div class="form-label">Multiple Upload</div>
        </div>
        @if(auser()->type == 'deepend')
        <a href="{{ route('core.media-files.index', [
          'folder'=> $folder, 'model'=> class_basename($model),'id' => vaultin($model->code)
        ]) }}"
        class="btn btn-outline-primary">Upload</a>
        @else
        <a href="{{ route(userSide() .'.media-files.index', [
          'folder'=> $folder, 'model'=> class_basename($model),'id' => vaultin($model->code)
        ]) }}"
        class="btn btn-outline-primary">Upload</a>
        @endif
      </div>
      @if($model->hasFormFile() || $model->attachments->count() > 0)
      <div class="text-center">
        <span class="text-center">
          @if($model->hasFormFile())
            <div class="form-label mb-0">Form File</div>
            <a href="{{ route(userSide(). '.media-files.retrieve', $model->ff_uuid) }}" target="_blank"><i class="ti ti-file-symlink me-1"></i>View uploaded Form File</a>
          @endif
          @if(isset($statuses))
            @if (in_array("Tax certificate on-hand", $statuses))
              @if($model->hasEwtFile())
              <div class="form-label mt-1 mb-0">EWT File</div>
                <a href="{{ route(userSide(). '.media-files.retrieve', $model->ewt_uuid) }}" target="_blank"><i class="ti ti-file-symlink me-1"></i>View uploaded EWT File</a>
              @endif
            @endif
          @endif

          <div class="form-label mt-1 mb-0">Supporting Files</div>
          @foreach($model->attachments as $file)
            @if(strpos($file->remarks, 'Tax certificate') !== false)
              @continue
            @endif
            @if($file->type == 'sf')
              <a href="{{ route(userSide(). '.media-files.retrieve', $file->uuid) }}"
                target="_blank"><i class="ti ti-file-symlink me-1"></i>{{$file->name}}</a>
                <br>
            @endif
          @endforeach
        </span>
      </div>
      @endif
    </div>
  </div>
</div>
