@extends('_layouts.deep')

@section('title', 'Create DIP Template')

@section('vendor-styles')
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/dropdown-tree.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/js/vendors/jstree/jstree.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-first-style.css')}}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-second-style.css')}}">
<link rel="stylesheet" href="{{ asset('doi/css/styles/interface/plugins/sweetalert2.min.css')}}">
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset('doi/css/styles/interface/components/tabs.css') }}">
<link rel="stylesheet" href="{{ asset('doi/prime/css/cashflow-categories.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/timeline.css') }}">
<style>
  .dip-vEdit {
    font-size: 0.85rem;
    /*font-weight: 400;*/
    margin-bottom: -1.1rem;
  }
</style>
@endsection

@section('header-actions')
  <div class="col-auto ms-auto">
    <div class="btn-list">
      <a href="#" class="btn btn-alternate">
        <i class="ti ti-edit icon"></i>
        Save as Draft
      </a>
      <button href="#" form="entity-save-form" class="btn btn-primary px-4">
        <i class="ti ti-device-floppy icon"></i>
        Save
      </button>
    </div>
  </div>  
@endsection

@section('content')
  <div class="container-fluid"> 
    <div class="dip-form-creation row">
      <div class="col-sm-9">
        <div class="card">
          <div class="card-body p-3">
            <div class="search-categories border rounded-2 pt-3 px-3 pb-2 mb-3">
              <span class="input-icon">
                <input id="tree-search" type="text" class="form-control" placeholder="Search tree items...">
                <span class="input-icon-addon me-3">
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="10" cy="10" r="7" /><line x1="21" y1="21" x2="15" y2="15" /></svg>
                </span>
              </span>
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
            <button id="add-main" class="btn mb-3">
              <i class="ti ti-plus me-1"></i> Add Main
            </button>

            <!-- ========================================================================
            // == START EMPTY STATE - No DIP added yet
            // ======================================================================== -->

            {{-- <div class="empty">
              <div class="mb-4">
                <img src="{{ asset('assets/illustrations/undraw_quitting_time_dm8t.svg') }}" height="128" alt="">
              </div>
              <p class="empty-title">No entries found</p>
              <p class="empty-subtitle text-muted">
                Click on <strong>Add Main</strong> button to add an entry.
              </p>
            </div> --}}

            <!-- = END EMPTY STATE ==================================================== -->


            <!-- ========================================================================
            // == START TREE
            // ======================================================================== -->

            <div id="tree-cfinflows-categories"></div>

            <!-- = END EMPTY STATE ==================================================== -->
          </div>
        </div>
      </div>

      <div class="col-sm-3">
        <div class="card mb-3">
          <div class="card-body">
            <form id="entity-save-form" action="{{ route('deep.settings.perspectives.store') }}" method="POST">
              @csrf
              <input type="hidden" name="categories" id="selected-categories">
              <div class="mb-3">
                <label class="form-label required">Name</label>
                <input type="text" class="form-control" name="name" placeholder="Enter name">
              </div>
              <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea class="form-control" name="description" rows="4" placeholder="Enter description"></textarea>
              </div>
            </form>
          </div>
        </div>

        <div class="card mb-3">
          <div class="card-body">
            <h4>Show in Module</h4>
              <input type="hidden" id="module_ids" name="modules" form="entity-save-form">
              <input type="text" id="select-modules" placeholder="Select" autocomplete="off"/>
          </div>
        </div>

      </div>

    </div>
  </div>
@endsection



@section('vendor-scripts')
  <script src="{{asset('doi/js/vendors/select2.full.min.js')}}"></script>
  <script src="{{ asset('doi/js/vendors/jstree/jstree.js') }}"></script>
  <script src="{{ asset('doi/js/scripts/forms/dropdown-tree.js') }}"></script>
  <script src="{{ asset('doi/js/vendors/sweet-alert2/sweetalert2.min.js')}}"></script>
@endsection

@section('page-scripts')
  {{-- <script src="{{ asset('doi/js/scripts/interface/plugins/cashflow-categories.js') }}"></script> --}}
  
  <!-- ========================================================================
  // == Includes here are the AJAX functions of categories and populating the hidden input
  // == of the categories
  // ======================================================================== -->
  <script>
    var treeData = {!! json_encode($treeData) !!};
    var selectedCategoriesx = null;
  </script>
  <script src="{{ asset('doi/js/scripts/interface/plugins/categories-jstree.js') }}"></script>

  <script type="text/javascript">
    $(".catselect").select2({
      dropdownAutoWidth: true,
      width: '100%',
      placeholder: "Select Categories.."
    });
  </script>
  <script type="text/javascript">
    var modulesJson = [
      {
        title: 'Inflows',
        subs: [
        @foreach($inflows as $inflow)
          {
            id: '{{ $inflow->id }}',
            title: '{{ $inflow->name }}'
          }@if(!$loop->last),@endif
        @endforeach
        ]
      },
      {
        title: 'Outflows',
        subs: [
        @foreach($outflows as $outflow)
          {
            id: '{{ $outflow->id }}',
            title: '{{ $outflow->name }}'
          }@if(!$loop->last),@endif
        @endforeach
        ]
      }
      @if($others)
      ,
      @foreach($others as $other)
      {
        id: '{{ $other->id }}',
        title: '{{ $other->name }}'
      }@if(!$loop->last),@endif
      @endforeach
      @endif
    ];

    jQuery(document).ready(function($) {
      var moduletree = $('#select-modules').comboTree({
        source : modulesJson,
        isMultiple: true,
        cascadeSelect: true,
        collapse: false
      });

      moduletree.onChange(function(){
        $('#module_ids').val(moduletree.getSelectedIds());
      });
    });
  </script>
@endsection