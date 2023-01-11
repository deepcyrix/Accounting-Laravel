@extends('_layouts.portal')

@section('title', 'DIP Settings')

@section('vendor-styles')
<link rel="stylesheet" href="{{ asset ('doi/js/vendors/jstree/jstree.css') }}">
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
      <a href="{{ route('portal.settings.dip-create') }}" class="btn btn-blue">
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

        <div class="dip-link col-lg-4 col-md-6 mb-3 d-flex align-items-stretch">
          <div class="card dip-item w-100" {{-- onclick="window.location='{{ route('portal.settings.dip-edit') }}'" --}}>
            <div class="card-header align-items-start border-0">
              <div>
                <div class="card-title">Cash Inflow</div>
              </div>
              <div class="card-actions" style="z-index: 99">
                <div class="dropdown">
                  <a href="#" class="btn-action dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="ti ti-dots-vertical icon"></i>
                  </a>
                  <div class="dropdown-menu dropdown-menu-end">
                    <a class="dropdown-item text-primary" href="{{ route('portal.settings.dip-edit') }}"><i class="ti ti-eye me-2"></i> View</a>
                    <a class="dropdown-item text-green" href="{{ route('portal.settings.dip-edit') }}"><i class="ti ti-pencil me-2"></i>Edit</a>
                    <a class="dropdown-item text-danger" href="#"><i class="ti ti-trash me-2"></i>Delete</a>
                  </div>
                </div>
              </div>
            </div>
            <div class="card-body d-flex flex-column pt-1">
              <p class="card-text text-muted">Cash inflow describes all of the income that is brought to your business through its activities– any strategy to bring...</p>
              <div class="category-badges mt-auto align-self-start">
                <span class="badge bg-blue text-capitalize fw-normal fs-6 mb-2">Inflows</span>
                <span class="badge bg-azure text-capitalize fw-normal fs-6 mb-2">Sales Orders</span>
                <span class="badge bg-azure text-capitalize fw-normal fs-6 mb-2">Invoices</span>
                <span class="badge bg-azure text-capitalize fw-normal fs-6 mb-2">Acknowledgement Receipts</span>
              </div>
            </div>
          </div>
        </div>

        <div class="dip-link col-lg-4 col-md-6 mb-3 d-flex align-items-stretch">
          <div class="card dip-item w-100">
            <div class="card-header align-items-start border-0">
              <div>
                <div class="card-title">Cash Outflow</div>
              </div>
              <div class="card-actions">
                <div class="dropdown">
                  <a href="#" class="btn-action dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="ti ti-dots-vertical icon"></i>
                  </a>
                  <div class="dropdown-menu dropdown-menu-end">
                    <a class="dropdown-item text-primary" href="{{ route('portal.settings.dip-create') }}"><i class="ti ti-eye me-2"></i> View</a>
                    <a class="dropdown-item text-green" href="{{ route('portal.settings.dip-create') }}"><i class="ti ti-pencil me-2"></i>Edit</a>
                    <a class="dropdown-item text-danger" href="#"><i class="ti ti-trash me-2"></i>Delete</a>
                  </div>
                </div>
              </div>
            </div>
            <div class="card-body d-flex flex-column pt-1">
              <p class="card-text text-muted">Cash outflow refers to all of the expenses paid out by your business.</p>
              <div class="category-badges mt-auto align-self-start">
                <span class="badge bg-indigo text-capitalize fw-normal fs-6 mb-2">Outflows</span>
                <span class="badge bg-purple text-capitalize fw-normal fs-6 mb-2">Sample</span>
              </div>
            </div>
          </div>
        </div>  

        <div class="dip-link col-lg-4 col-md-6 mb-3 d-flex align-items-stretch">
          <div class="card dip-item w-100">
            <div class="card-header align-items-start border-0">
              <div>
                <div class="card-title">Business Segments</div>
              </div>
              <div class="card-actions">
                <div class="dropdown">
                  <a href="#" class="btn-action dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="ti ti-dots-vertical icon"></i>
                  </a>
                  <div class="dropdown-menu dropdown-menu-end">
                    <a class="dropdown-item text-primary" href="{{ route('portal.settings.dip-create') }}"><i class="ti ti-eye me-2"></i> View</a>
                    <a class="dropdown-item text-green" href="{{ route('portal.settings.dip-create') }}"><i class="ti ti-pencil me-2"></i>Edit</a>
                    <a class="dropdown-item text-danger" href="#"><i class="ti ti-trash me-2"></i>Delete</a>
                  </div>
                </div>
              </div>
            </div>
            <div class="card-body d-flex flex-column pt-1">
              <p class="card-text text-muted">Business segments are the individual businesses within a company that generate their own revenues with their dist...</p>
              <div class="category-badges mt-auto align-self-start">
                <span class="badge bg-blue text-capitalize fw-normal fs-6 mb-2">Inflows</span>
                <span class="badge bg-purple text-capitalize fw-normal fs-6 mb-2">Outflows</span>
                <span class="badge bg-green text-capitalize fw-normal fs-6 mb-2">Reports</span>
              </div>
            </div>
          </div>
        </div>

        <div class="dip-link col-lg-4 col-md-6 mb-3 d-flex align-items-stretch">
          <div class="card dip-item w-100">
            <div class="card-header align-items-start border-0">
              <div>
                <div class="card-title">Market Segments</div>
              </div>
              <div class="card-actions">
                <div class="dropdown">
                  <a href="#" class="btn-action dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="ti ti-dots-vertical icon"></i>
                  </a>
                  <div class="dropdown-menu dropdown-menu-end">
                    <a class="dropdown-item text-primary" href="{{ route('portal.settings.dip-create') }}"><i class="ti ti-eye me-2"></i> View</a>
                    <a class="dropdown-item text-green" href="{{ route('portal.settings.dip-create') }}"><i class="ti ti-pencil me-2"></i>Edit</a>
                    <a class="dropdown-item text-danger" href="#"><i class="ti ti-trash me-2"></i>Delete</a>
                  </div>
                </div>
              </div>
            </div>
            <div class="card-body d-flex flex-column pt-1">
              <p class="card-text text-muted">A market segment is a category of customers who have similar likes and dislikes in an otherwise homogeneous mar...</p>
              <div class="category-badges mt-auto align-self-start">
                <span class="badge bg-blue text-capitalize fw-normal fs-6 mb-2">Inflows</span>
                <span class="badge bg-purple text-capitalize fw-normal fs-6 mb-2">Outflows</span>
                <span class="badge bg-green text-capitalize fw-normal fs-6 mb-2">Reports</span>
              </div>
            </div>
          </div>
        </div>

        <div class="dip-link col-lg-4 col-md-6 mb-3 d-flex align-items-stretch">
          <div class="card dip-item w-100">
            <div class="card-header align-items-start border-0">
              <div>
                <div class="card-title">Key Performance Indicators</div>
              </div>
              <div class="card-actions">
                <div class="dropdown">
                  <a href="#" class="btn-action dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="ti ti-dots-vertical icon"></i>
                  </a>
                  <div class="dropdown-menu dropdown-menu-end">
                    <a class="dropdown-item text-primary" href="{{ route('portal.settings.dip-create') }}{{ route('portal.settings.dip-create') }}"><i class="ti ti-eye me-2"></i> View</a>
                    <a class="dropdown-item text-green" href="{{ route('portal.settings.dip-create') }}{{ route('portal.settings.dip-create') }}"><i class="ti ti-pencil me-2"></i>Edit</a>
                    <a class="dropdown-item text-danger" href="#"><i class="ti ti-trash me-2"></i>Delete</a>
                  </div>
                </div>
              </div>
            </div>
            <div class="card-body d-flex flex-column pt-1">
              <p class="card-text text-muted">A key performance indicator (KPI) is a measurable value that demonstrates how effectively a company is achieving...</p>
              <div class="category-badges mt-auto align-self-start">
                <span class="badge bg-blue text-capitalize fw-normal fs-6 mb-2">Inflows</span>
                <span class="badge bg-purple text-capitalize fw-normal fs-6 mb-2">Outflows</span>
                <span class="badge bg-green text-capitalize fw-normal fs-6 mb-2">Reports</span>
              </div>
            </div>
          </div>
        </div>

        <div class="dip-link col-lg-4 col-md-6 mb-3 d-flex align-items-stretch">
          <div class="card dip-item w-100">
            <div class="card-header align-items-start border-0">
              <div>
                <div class="card-title">Sample Long Content for Dynamic Infinite Perspectives to test card sizes' responsiveness</div>
              </div>
              <div class="card-actions">
                <div class="dropdown">
                  <a href="#" class="btn-action dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="ti ti-dots-vertical icon"></i>
                  </a>
                  <div class="dropdown-menu dropdown-menu-end">
                    <a class="dropdown-item text-primary" href="{{ route('portal.settings.dip-create') }}"><i class="ti ti-eye me-2"></i> View</a>
                    <a class="dropdown-item text-green" href="{{ route('portal.settings.dip-create') }}"><i class="ti ti-pencil me-2"></i>Edit</a>
                    <a class="dropdown-item text-danger" href="#"><i class="ti ti-trash me-2"></i>Delete</a>
                  </div>
                </div>
              </div>
            </div>
            <div class="card-body d-flex flex-column pt-1">
              <p class="card-text text-muted">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna...</p>
              {{-- <div class="category-badges mt-auto align-self-start">
                <span class="badge bg-green text-capitalize fw-normal fs-6 me-1 mb-2">Reports</span>
                <span class="badge bg-lime text-capitalize fw-normal fs-6 mb-2">Sample</span>
              </div> --}}
            </div>
          </div>
        </div>

        <!--a href="{{ route('portal.settings.dip-edit')}}" class="dip-link col-lg-4 mb-3 d-flex align-items-stretch">
          <div class="card dip-item">
            <div class="card-body d-flex flex-column">
              <h5 class="card-title">Sample Long Content for Dynamic Infinite Perspectives to test card sizes' responsiveness</h5>
              <p class="card-text text-muted">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna... {{--  aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. --}}</p>
              <!--div class="category-badges mt-auto align-self-start">
                <span class="badge bg-teal text-capitalize fw-normal fs-6 me-1 mb-2">Reports</span>
                <span class="badge bg-cyan text-capitalize fw-normal fs-6 mb-2">Sample</span>
              </div->
            </div>
          </div>
        </a-->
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