@if($model->attachments()->count() > 0)
  <h3>
    {{ $model->code }}
    <small class="no-print">
      <a class="me-1 repd-record" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-replacepd" data-uuid="{{ $model->attachments()->first()?->uuid }}">
        <i class="ti ti-refresh text-danger" data-bs-toggle="tooltip" title="Reupload"></i>
      </a>
      <a class="me-1 rename-record" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#atmt-rename"
         data-url="{{ route('portal.media-files.rename', $model->attachments()->first()?->uuid) }}"
         data-filename="{{ $model->attachments()->first()?->name }}">
        <i class="ti ti-edit text-danger" data-bs-toggle="tooltip" title="Rename Filename"></i>
      </a>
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
      <a href="{{ route('portal.media-files.retrieve', $atmt->uuid) }}">
        <i class="ti ti-external-link icon me-1"></i>View {{ $atmt->name }}
      </a>
    @endif
  @endforeach
@endif