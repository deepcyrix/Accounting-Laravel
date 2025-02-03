@extends('_layouts.deep')

@section('title', 'DIP Settings')

@section('vendor-styles')
<link rel="stylesheet" href="{{ asset('doi/js/vendors/jstree/jstree.css') }}">
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset('doi/css/styles/interface/components/tabs.css') }}">
<link rel="stylesheet" href="{{ asset('doi/prime/css/cashflow-categories.css') }}">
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
  /*.card.dip-item:hover {
    border: 1px solid var(--tblr-primary);
    /*cursor: pointer;*
  }*
  /*.card.dip-item:hover h5.card-title {
    color: var(--tblr-primary);
  }*/
  a.dip-link {
    text-decoration: none;
  }
  .card-title {
    color: var(--tblr-blue);
  }
 /* .card-title:hover {
    color: var(--tblr-primary);
  }*/
  .dip-icon > a  {
    font-size: 1rem;
    font-weight: 400;
    text-decoration: none;
    color: #989da3;
  }
  /*.dip-icon > .ico-view:hover {
    color: var(--tblr-blue);
  }
  .dip-icon > .ico-edit:hover {
    color: var(--tblr-primary);
  }
  .dip-icon > .ico-delete:hover {
    color: var(--tblr-red);
  }*/
  /*.dip.card-actions {
    z-index: 99;
  }*/
</style>
@endsection

@section('header-actions')
  <div class="col-auto ms-auto">
    <div class="btn-list">
      <a href="{{ route('deep.settings.perspectives.create') }}" class="btn btn-blue">
        <i class="ti ti-plus icon"></i>
        Create DIP Template
      </a>
    </div>
  </div>
@endsection

@section('content')
  <div class="container-fluid">
    <div class="search-dip mb-3">
      <div class="row">
        <div class="col input-icon">
          <input id="tree-search" type="text" class="form-control" placeholder="Search…">
          <span class="input-icon-addon me-3">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="10" cy="10" r="7" /><line x1="21" y1="21" x2="15" y2="15" /></svg>
          </span>
        </div>

        <div class="col-auto">
          <a href="#" class="btn btn-outline-primary">
            Filter >
          </a>
        </div>

        <div class="col-auto">
          <a href="#" class="btn btn-primary">
            Select Multiple
          </a>
        </div>
      </div>

      <div class="search-conditions ms-2 mt-1">
        <label class="form-check form-check-inline">
          <input id="search-contains" class="form-check-input" type="radio" name="search-cond" checked>
          <span class="form-check-label">Contains</span>
        </label>
        <label class="form-check form-check-inline">
          <input id="search-exactmatch" class="form-check-input" type="radio" name="search-cond">
          <span class="form-check-label">Exact Match</span>
        </label>
      </div>
    </div>

    <!-- ========================================================================
    // == START EMPTY STATE - No entries added yet
    // ======================================================================== -->

    {{-- <div class="empty">
      <div class="mb-4">
        <img src="{{ asset('assets/illustrations/undraw_quitting_time_dm8t.svg') }}" height="128" alt="">
      </div>
      <p class="empty-title">No entries found</p>
      <p class="empty-subtitle text-muted">
        Click on <strong>Create Template</strong> button to add an entry.
      </p>
    </div> --}}

    <!-- = END EMPTY STATE ==================================================== -->


    <!-- ========================================================================
    // == START PERSPECTIVE LIST
    // ======================================================================== -->

    <div class="perspect-list">
      <div class="row px-4">
        @forelse($perspectives as $perspective)
          <div class="dip-link col-lg-4 col-md-6 mb-3 d-flex align-items-stretch">
            <div class="card dip-item w-100">
              <div class="card-header align-items-start border-0">
                <div>
                  <div class="card-title">{{ $perspective->name }}</div>
                </div>
                <div class="card-actions">
                  <div class="dropdown">
                    <a href="#" class="btn-action dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                      <i class="ti ti-dots-vertical text-decoration-none icon"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end">
                      <a class="dropdown-item text-primary" href="{{ route('deep.settings.perspectives.create') }}"><i class="ti ti-eye me-2"></i> View</a>
                      <a class="dropdown-item text-green" href="{{ route('deep.settings.perspectives.edit', encrypt($perspective->id)) }}"><i class="ti ti-pencil me-2"></i>Edit</a>
                      <a class="dropdown-item text-danger" href="#"><i class="ti ti-trash text-decoration-none me-2"></i>Delete</a>
                    </div>
                  </div>
                </div>
              </div>
              <div class="card-body d-flex flex-column pt-1">
                <p class="card-text text-muted">{{ $perspective->description }}</p>
                <div class="category-badges mt-auto align-self-start">
                  @foreach($perspective->categories->whereNull('parent_id') as $cat)
                  {{-- {{ $cat->descendants }} --}}
                  <span class="badge bg-indigo text-capitalize fw-normal fs-6 mb-2">{{ $cat->name }}</span>
                    @foreach($cat->descendants as $desc)
                      <span class="badge bg-purple text-capitalize fw-normal fs-6 mb-2">{{ $desc->name }}</span>
                    @endforeach
                  @endforeach
                </div>
              </div>
            </div>
          </div>

          @empty

          <div class="empty">
            <div class="mb-4">
              <img src="{{ asset('assets/illustrations/undraw_quitting_time_dm8t.svg') }}" height="128" alt="">
            </div>
            <p class="empty-title">No entries found</p>
            <p class="empty-subtitle text-muted">
              Click on <strong>Create Template</strong> button to add an entry.
            </p>
          </div>

        @endforelse
      </div>
    </div>

    <!-- = END PERSPECTIVE LIST =============================================== -->
  </div>
@endsection

@section('vendor-scripts')
  <script src="{{ asset('doi/js/vendors/jstree/jstree.js') }}"></script>
@endsection

@section('page-scripts')
  <script src="{{ asset('doi/js/scripts/interface/plugins/cashflow-categories.js') }}"></script>
@endsection
