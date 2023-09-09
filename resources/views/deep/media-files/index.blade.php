@extends('_layouts.deep')

@section('title', 'Media Files')

@section('vendor-styles')
@endsection

@section('page-styles')
<style>
  .subheader-2 {
    font-size: 0.9rem;
    font-weight: 400;
  }
  .perspect-item > span.perspect-name:hover {
    font-weight: 600 !important;
  }
  .card.dip-item {
    border: 1px solid transparent;
  }
  .dip-icon > a  {
    font-size: 1rem;
    font-weight: 400;
    text-decoration: none;
    color: #989da3;
  }
  .dip-icon > .ico-view:hover {
    color: var(--tblr-blue);
  }
  .dip-icon > .ico-edit:hover {
    color: var(--tblr-primary);
  }
  .dip-icon > .ico-delete:hover {
    color: var(--tblr-red);
  }
</style>
@endsection

@section('header-actions')
  <div class="col-auto ms-auto">
    <div class="btn-list">
      @include('_partials.forms.search')

      <a data-bs-toggle="offcanvas" href="#add-platform" role="button" aria-controls="offcanvasEnd"
        href="#" class="btn btn-primary store-record" data-cy="entity-add-btn">
          <i class="ti ti-apps icon"></i>
        Media Upload
      </a>
    </div>
  </div>
@endsection

@section('content')
 <div class="container-fluid">
    <div class="perspect-list">
      <div class="row">
        @forelse($mediaFiles as $item)
          <div class="dip-link col-lg-4 col-md-6 mb-3 d-flex align-items-stretch">
          <div class="card dip-item w-100">
            <div class="card-header align-items-start border-0">
              <div>
                <div class="card-title">
                  <a href="#">{{ $item->name }} ({{ $item->mediable_name }})
                  </a>
                </div>
              </div>
              <div class="card-actions" style="z-index: 99">
                <div class="dropdown">
                  <a href="javascript:void(0);" class="card-dropdown" data-bs-toggle="dropdown" aria-expanded="false" data-cy="entity-three-dots">
                    <i class="ti ti-dots-vertical icon"></i>
                  </a>
                  <div class="dropdown-menu dropdown-menu-end" style="">
                    <a class="me-1 dropdown-item update-record" data-id="{{ $item->id }}" data-bs-toggle="offcanvas" href="#add-mediafile" role="button" aria-controls="offcanvasEnd" data-cy="entity-update-btn"><i class="ti ti-edit me-1"></i>Edit
                    </a>
                    @can('delete platform')
                    <a class="dropdown-item" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('deep.media-files.destroy', $item->id) }}" data-cy="entity-delete-btn"><i class="ti ti-trash me-1"></i>Delete
                    </a>
                    @endcan
                  </div>
                </div>
              </div>
            </div>
            <div class="card-body d-flex flex-column pt-0">
              <div class="row g-2 align-items-center">
                <div class="col-auto">
                  @if($item->uuid && $item->attachment)
                    <span class="avatar avatar" style="background-image: url({{ getLocalFile($item->attachment) }})">
                    </span>
                  @else
                    <span class="avatar avatar" style="background-image: url({{ asset('/doi/assets/branding/fw-logo-icon.png') }})">
                    </span>
                  @endif
                </div>
                <div class="col">
                  <div class="text-muted">
                    {{ $item->remarks ?? '-' }}
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        @empty
          No Items Found
        @endforelse
      </div>
      <div class="text-center mt-4">
        {!! $mediaFiles->render() !!}
      </div>
    </div>
  </div>
@endsection

@section('modals')
@include('_partials.modals.delete', ['entity' => 'Platform'])
@endsection

@section('offcanvas')
<div class="offcanvas offcanvas-end" tabindex="-1" id="add-platform" aria-labelledby="offcanvasEndLabel" data-cy="entity-add-modal">
  <div class="offcanvas-header">
      <h2 class="offcanvas-title" id="offcanvasEndLabel"><i class="ti ti-apps me-1"></i><span id="form-title">Add Platform</span></h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <form action="" class="needs-validation" novalidate id="offcanvas-form" method="POST" enctype="multipart/form-data">
    <div class="offcanvas-body">
      @csrf
      @method('PATCH')
      <div class="row">
        <div class="col">
          <div class="mb-3">
            <label class="form-label required">Name</label>
            <input type="text" class="form-control" name="name" placeholder="Enter platform Name" required data-cy="platform-name">
            <div class="valid-feedback">
              Looks good!
            </div>
            <div class="invalid-feedback">
              Please enter platform name
            </div>
          </div>
        </div>
        <div class="col-auto">
          <div class="mb-3">
            <label class="form-label required">Alias</label>
            <input type="text" class="form-control" name="alias" placeholder="Enter Alias" min="3" required data-cy="platform-alias">
            <div class="valid-feedback">
              Looks good!
            </div>
            <div class="invalid-feedback">
              Please enter platform alias
            </div>
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label required">Description</label>
          <textarea class="form-control" id="description" name="description" placeholder="Write platform description.." rows="3" required data-cy="platform-description"></textarea>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter platform description
          </div>
        </div>
        <div class="mb-3">
          <div class="d-flex py-1 align-items-center">
            <span id="logo-span" class="avatar avatar-lg me-2" style="background-image: url({{ asset('doi/assets/branding/fw-logo-icon.png')  }})"></span>
              <div class="flex-fill">
                <div class="form-label">Logo <i>(Optional)</i></div>
                <input type="file" name="logo" class="form-control" data-cy="platform-logo" />
                <span>Please upload image less than 5MB.</span>
              </div>
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label required">URL</label>
          <div class="input-group">
            <input type="text" class="form-control" name="url" placeholder="e.g. https://google.com" autocomplete="off" required data-cy="platform-url">
            <div class="valid-feedback">
              Looks good!
            </div>
            <div class="invalid-feedback">
              Please enter platform URL
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="offcanvas-footer">
      <button class="btn btn-primary float-end" type="submit" data-cy="submit">
        SAVE
      </button>
    </div>
  </form>
</div>
@endsection

@section('vendor-scripts')
@endsection

@section('page-scripts')
@include('_partials.validation-js')
@include('_partials.tables.ajax-table-js')
@include('_partials.forms.search-js')
@include('_partials.modals.delete-js')
<script>
  $(document).on('click', '.store-record', function () {
    var url = route('deep.platforms.store');
    var offcanvas = $('#offcanvas-form');

    $('#form-title').text('Add Platform');

    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('POST');

    var srcfile = '{{ asset('doi/assets/branding/fw-logo-icon.png') }}';
    var logostyle = 'background-image: url(' + srcfile + ')';
    offcanvas.find('#logo-span').attr('style', logostyle);
    offcanvas.find('#form-submit-btn').text('SAVE');

    //Clears out the whole inputs in the form
    $(':input','#update-form')
      .not(':button, :submit, :reset, :hidden')
      .val('')
      .prop('checked', false)
      .prop('selected', false);
  });
</script>

<script>
  $(document).on('click', '.update-record', function () {
    var platform_id = $(this).data('id');
    var offcanvas = $('#offcanvas-form');
    var url = route('deep.platforms.update', platform_id);

    $('#form-title').text('Edit Platform');
    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('PATCH');

    $.get(route('deep.platforms.edit', platform_id), function (data) {
      if(data.logo && data.uuid){
        var logostyle = 'background-image: url(' + route('deep.platforms.retrieve', data.uuid) + ')';
      } else {
        var srcfile2 = '{{ asset('doi/assets/branding/fw-logo-icon.png') }}';
        var logostyle2 = 'background-image: url(' + srcfile2 + ')';
      }
      offcanvas.find('#logo-span').attr('style', logostyle);
      offcanvas.find('input[name="name"]').val(data.name);
      offcanvas.find('input[name="alias"]').val(data.alias);
      offcanvas.find('#description').val(data.description);
      offcanvas.find('input[name="url"]').val(data.url);

      offcanvas.find('#form-submit-btn').text('UPDATE');
    });
  });
</script>
@endsection
