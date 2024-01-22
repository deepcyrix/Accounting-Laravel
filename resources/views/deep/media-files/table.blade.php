<div id="fileManager">
  @foreach ($groupedMediaFiles as $type => $files)
    <div class="card mb-3">
      <h3 class="card-header">{{ pascalToWords(getLastWord($type)) }}</h3>
      <div class="card-body">
        <div class="row">
          @foreach ($files as $file)
            <div class="col-auto mb-3">
              <div class="file-entry">
                <div class="file-name text-{{ $file->type == 'ff'? 'green':'primary' }}">{{ $file->name }}</div>
                {{-- <div>Size: {{ filesizeUrl(getSftpFile($file->attachment)) }}</div> --}}
                <small>Last Modified: {{ $file->updated_at?->diffForHumans() }}</small>
                <div class="mt-3">
                  <a href="#" class="btn btn-primary btn-sm">Download</a>
                  <a href="#" class="btn btn-danger btn-sm">Delete</a>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  @endforeach
</div>
<div class="text-center mt-4">
  {{ $mediaFiles->render() }}
</div>
