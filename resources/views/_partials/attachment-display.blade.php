@if($model->attachments()->count() > 0 && $type == 'uploaded-file')
  @if ($model->attachments()->first()->attachment != null)
    <h3 class="d-flex justify-content-start align-items-start">
      <div>
        {{ $model->code }}
      </div>
      <small class="no-print d-flex justify-content-start">
        <div class="mx-1">
          @livewire('core.replace-button-modal', [
            'type' => 'replace-file',
            'uuid' => $model->attachments()->first()?->uuid,
            'url' => route('portal.media-files.replace', ['uuid' => $model->attachments()->first()?->uuid, 'type' => 'replace-file']),
            'modelFolder' => $model->folder,
            'modelClass' => class_basename($model),
            'modelCode' => encrypt($model->code)
          ])
        </div>
        <div class="mx-1">
          <a class="me-1 rename-record" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#atmt-rename"
            data-url="{{ route('portal.media-files.rename', $model->attachments()->first()?->uuid) }}"
            data-filename="{{ $model->attachments()->first()?->name }}">
            <i class="ti ti-edit text-danger" data-bs-toggle="tooltip" title="Rename Filename"></i>
          </a>
        </div>
      </small>
    </h3>

    @foreach($model->attachments as $atmt)
      @php
        $extension = pathinfo($atmt->attachment, PATHINFO_EXTENSION);
        $isImage = in_array($extension, ['jpeg', 'jpg', 'png', 'gif']);
        $isDocument = in_array($extension, ['pdf', 'doc', 'docx', 'txt']);
      @endphp

      @if($isImage)
        <div class="item">
          <a href="{{ route('portal.media-files.retrieve', $atmt->uuid) }}" class="imageLink">
            <i class="ti ti-external-link icon me-1"></i>View {{ $atmt->name }}
          </a>
          <img class="image" src="{{ route('portal.media-files.retrieveImg', $atmt->uuid) }}" style="display: none;" data-bs-toggle="tooltip" title="{{ $atmt->name }}">
        </div>
      @elseif($isDocument)
        <a href="{{ route('portal.media-files.retrieve', $atmt->uuid) }}" target="_blank">
          <i class="ti ti-external-link icon me-1"></i>View {{ $atmt->name }}
        </a>
      @endif
    @endforeach
  @else
    {{-- <h3>
      {{ $model->code }}
    </h3>
    <small class="form-label mb-0 text-primary">
      No Uploaded File
    </small> --}}
  @endif
  
@endif

@if ($type == 'document-link')
  <h3 class="mt-3 d-flex justify-content-start align-items-start">
    <div>
      {{ $model->code }}
    </div>
    <small class="no-print d-flex justify-content-start">
      <div class="mx-1">
        @livewire('core.replace-button-modal', [
          'type' => 'replace-link',
          'uuid' => $model->attachments()->first()?->uuid,
          'url' => route('portal.media-files.replace', ['uuid' => $model->attachments()->first()?->uuid, 'type' => 'replace-link']),
          'modelFolder' => $model->folder,
          'modelClass' => class_basename($model),
          'modelCode' => encrypt($model->code)
        ])
      </div>
    </small>
  </h3>
  <div class="item">
    @foreach($model->attachments as $attachment)
      @if ($attachment->document_link != null)
        <a href="{{ $attachment->document_link }}" target="_blank">
          <i class="ti ti-external-link icon me-1"></i>View {{ $attachment->name }} Link
        </a>
      @else
        <small class="form-label mb-0 text-primary">
          No Document Link
        </small>
      @endif
    @endforeach
  </div>
@endif