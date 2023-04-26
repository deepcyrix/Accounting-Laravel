@extends('_layouts.deep')

@section('title', 'Application Platforms')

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
      <a data-bs-toggle="offcanvas" href="#add-platform" role="button" aria-controls="offcanvasEnd" 
        href="#" class="btn btn-primary store-record">
          <i class="ti ti-apps icon"></i>
        Add Platform
      </a>
    </div>
  </div>     
@endsection

@section('content')
 <div class="container-fluid">   
    <div class="search-categories mb-3">
      <form>
        <span class="input-icon">
          <input id="indexSearch" type="text" class="form-control" placeholder="Search…" name="search" value="{{ $search ?? '' }}">
          <span class="input-icon-addon me-3">
            <!-- Download SVG icon from http://tabler-icons.io/i/search -->
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="10" cy="10" r="7" /><line x1="21" y1="21" x2="15" y2="15" /></svg>
          </span>
        </span>
      </form>
    </div>

    <div class="perspect-list">
      <div class="row">
        @forelse($platforms as $platform)
          <div class="dip-link col-lg-4 col-md-6 mb-3 d-flex align-items-stretch">
          <div class="card dip-item w-100">
            <div class="card-header align-items-start border-0">
              <div>
                <div class="card-title">
                  <a href="{{ $platform->url }}" target="_blank">{{ $platform->name ?? '-' }} ({{ $platform->alias ?? '-' }})
                  </a>
                </div>
              </div>
              <div class="card-actions" style="z-index: 99">
                <div class="dropdown">
                  <a href="javascript:void(0);" class="card-dropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="ti ti-dots-vertical icon"></i>
                  </a>
                  <div class="dropdown-menu dropdown-menu-end" style="">
                    <a class="me-1 dropdown-item update-record" data-id="{{ $platform->id }}" data-bs-toggle="offcanvas" href="#add-platform" role="button" aria-controls="offcanvasEnd"><i class="ti ti-edit me-1"></i>Edit
                    </a>
                    @can('delete platform')
                    <a class="dropdown-item" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('deep.platforms.destroy', $platform->id) }}"><i class="ti ti-trash me-1"></i>Delete
                    </a>
                    @endcan
                  </div>
                </div>
              </div>
            </div>
            <div class="card-body d-flex flex-column pt-0">
              <div class="row g-2 align-items-center">
                <div class="col-auto">
                  {{-- <span class="avatar avatar-lg" style="background-image: url({{ route('deep.platforms.retrieve', $platform->uuid) }})"></span> --}}
                  @if($platform->uuid && $platform->logo)
                    <span class="avatar avatar-lg" style="background-image: url({{ config('solarflow.primecc_url') . '/storage/'.$platform->logo }})">
                    </span>
                  @else
                    <span class="avatar avatar-lg" style="background-image: url({{ asset('/doi/assets/branding/fw-logo-icon.png') }})">
                    </span>
                  @endif
                </div>
                <div class="col">
                  {{-- <h4 class="card-title m-0">
                    <a href="{{ $platform->url }}" target="_blank">{{ $platform->code ?? '-' }}</a>
                  </h4> --}}
                  <div class="text-muted">
                    {{ $platform->description ?? '-' }}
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
        {!! $platforms->render() !!}
      </div>
    </div>
  </div>
@endsection

@section('modals')
<div class="modal modal-blur fade" id="entity-delete" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      <div class="modal-status bg-danger"></div>
      <div class="modal-body text-center py-4">
        <!-- Download SVG icon from http://tabler-icons.io/i/alert-triangle -->
        <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-danger icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 9v2m0 4v.01" /><path d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75" /></svg>
        <h3>Are you sure?</h3>
        <div class="text-muted">Do you really want to remove this platform? All related data will also be deleted.</div>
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
              <form id="entity-delete-form" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger w-100">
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
@endsection

@section('offcanvas')
<div class="offcanvas offcanvas-end" tabindex="-1" id="add-platform" aria-labelledby="offcanvasEndLabel">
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
            <input type="text" class="form-control" name="name" placeholder="Enter platform Name" required>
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
            <input type="text" class="form-control" name="alias" placeholder="Enter Alias" min="3" required>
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
          <textarea class="form-control" id="description" name="description" placeholder="Write platform description.." rows="3" required></textarea>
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
                <input type="file" name="logo" class="form-control" />
                <span>Please upload image less than 5MB.</span>
              </div>
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label required">URL</label>
          <div class="input-group">
            <input type="text" class="form-control" name="url" placeholder="e.g. https://google.com" autocomplete="off" required>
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
      <button class="btn btn-primary float-end" type="submit">
        SAVE
      </button>
    </div>
  </form>
</div>
@endsection

@section('vendor-scripts')
@endsection

@section('page-scripts')
<script>
  (function () {
    'use strict'
    var forms = document.querySelectorAll('.needs-validation');
    Array.prototype.slice.call(forms)
      .forEach(function (form) {
        form.addEventListener('submit', function (event) {
          if (!form.checkValidity()) {
            event.preventDefault()
            event.stopPropagation()
          }

          form.classList.add('was-validated')
        }, false)
      })
  })()
</script>
<script>
  $(document).on('click', '.store-record', function () {
    var url = route('deep.platforms.store');
    var offcanvas = $('#offcanvas-form');

    $('#form-title').text('Add Platform');

    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('POST');

    var logostyle = 'background-image: url(' + '{{ config('solarflow.primecc_url') }}' + '/doi/assets/branding/fw-logo-icon.png)';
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
        // var logostyle = 'background-image: url(' + route('deep.platforms.retrieve', data.uuid) + ')';
        var logostyle = 'background-image: url(' + '{{ config('solarflow.primecc_url') }}' + '/storage/' + data.logo + ')';
      } else {
        var logostyle = 'background-image: url(' + '{{ config('solarflow.primecc_url') }}' + '/doi/assets/branding/fw-logo-icon.png)';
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
<script type="text/javascript">
  $('#entity-delete').on('show.bs.modal', function(e) {
    var link = $(e.relatedTarget),
      url = link.data('url'),
      modal = $(this);
    $('#entity-delete-form').attr('action', url);
  });
</script>
@endsection
