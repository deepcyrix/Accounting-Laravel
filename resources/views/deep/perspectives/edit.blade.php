@extends('_layouts.deep')

@section('title', 'Edit DIP Template')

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

    <div class="col-lg-9 col-md-8">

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

      <div class="card mb-3">
        <div class="card-body p-3">
          {{-- <a id="add-main" href="" class="btn mb-3">
            <i class="ti ti-plus me-1"></i> Add Main
          </a> --}}
          {{-- <div class="d-flex justify-content-end" style="margin-bottom:-1rem;z-index:999!important">
            <a id="edit-tree" href="" class="btn btn-outline-primary" style="margin-bottom:-1rem;z-index:999!important">
              <i class="ti ti-pencil me-1"></i> Edit
            </a>
          </div> --}}
          <div id="tree-cfinflows-categories" class="clean-tree" style="z-index:5"></div>
          
        </div>
      </div>
    </div>

    <div class="col-lg-3 col-md-4">
      <div class="card mb-3">
        <div class="card-body">
          <a href="#" class="dip-vEdit d-flex justify-content-end">Edit</a>
          <form id="entity-save-form" action="{{ route('deep.settings.perspectives.update',vaultin($perspective->id)) }}" method="POST">
            @csrf
            @method('PATCH')
            <input type="hidden" name="categories" id="selected-categories">
            <div class="mb-3">
              <label class="form-label">Name</label>
              <input type="text" class="form-control" name="name" 
              placeholder="Enter name" value="{{ $perspective->name }}" >
            </div>
            <div class="mb-3">
              <label class="form-label">Description</label>
              <textarea class="form-control" name="description" rows="6" placeholder="Enter description">{{ $perspective->description }}</textarea>
            </div>
            <input type="hidden" id="module_ids" name="modules" form="entity-save-form">
          </form>
        </div>
      </div>

      <div class="card mb-3">
        <div class="card-body">
          <a href="#" class="dip-vEdit d-flex justify-content-end">Edit</a>
          <h4>Applied in Module:</h4>
          {{-- <input type="hidden" id="module_ids" name="modules" form="entity-save-form"> --}}
          <input type="text" id="select-modules" placeholder="Select" autocomplete="off"/>

          <div id="module-tree" class="my-3">
            <ul>
              @foreach($perspective->modules->groupBy('type') as $type => $modules)
                @if($type)
                  <li class="jstree-open">{{$type}}
                @endif
                <ul data-jstree='{"icon" : "ti ti-folder"}'>
                  @foreach($modules as $module)
                    <li data-jstree='{"icon" : "ti ti-folder"}'>{{$module->name}}</li>
                  @endforeach
                </ul>
                @if($type)
                    </li>
                @else
                  @foreach($modules as $module)
                    <li class="jstree-open">
                      {{ $module->name }}
                    </li>
                  @endforeach
                @endif
              @endforeach
          </ul>          
          </div>
        </div>
      </div>

      <div class="card mb-3">
        <div class="card-body">
          <h4>Activity Log</h4>
            <div class="row g-0">
              <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-4">
                <div class="w-100 d-flex sh-1"></div>
                <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
                  <div class="bg-blue sw-1 sh-1 rounded-xl position-relative"></div>
                </div>
                <div class="w-100 d-flex h-100 justify-content-center position-relative">
                  <div class="line-w-1 bg-separator h-100 position-absolute"></div>
                </div>
              </div>
              <div class="col mb-3">
                <div class="h-100">
                  <div class="d-flex flex-column justify-content-start">
                    <div class="d-flex flex-column">
                      {{-- <a href="#" class="heading stretched-link">DIP Created</a> --}}
                      <div class="text-alternate"><strong>Pam Esquivel</strong> created a DIP entry "Cash Inflow"</div>
                      <div class="text-muted mt-1">Nov 24, 2022 - 4:03PM</div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="row g-0">
              <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-4">
                <div class="w-100 d-flex sh-1 position-relative justify-content-center">
                  <div class="line-w-1 bg-separator h-100 position-absolute"></div>
                </div>
                <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
                  <div class="bg-blue sw-1 sh-1 rounded-xl position-relative"></div>
                </div>
                <div class="w-100 d-flex h-100 justify-content-center position-relative">
                  <div class="line-w-1 bg-separator h-100 position-absolute"></div>
                </div>
              </div>
              <div class="col mb-3">
                <div class="h-100">
                  <div class="d-flex flex-column justify-content-start">
                    <div class="d-flex flex-column">
                      {{-- <a href="#" class="heading stretched-link">Donut Biscuit Chocolate Cake</a> --}}
                      <div class="text-alternate"><strong>Rovelyn Magsayo</strong> added "Online sales"</div>
                      <div class="text-muted mt-1">Nov 24, 2022 - 5:55PM</div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="row g-0">
              <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-4">
                <div class="w-100 d-flex sh-1 position-relative justify-content-center">
                  <div class="line-w-1 bg-separator h-100 position-absolute"></div>
                </div>
                <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
                  <div class="bg-blue sw-1 sh-1 rounded-xl position-relative"></div>
                </div>
                <div class="w-100 d-flex h-100 justify-content-center position-relative">
                  <div class="line-w-1 bg-separator h-100 position-absolute"></div>
                </div>
              </div>
              <div class="col mb-3">
                <div class="h-100">
                  <div class="d-flex flex-column justify-content-start">
                    <div class="d-flex flex-column">
                      {{-- <a href="#" class="heading stretched-link">Donut Biscuit Chocolate Cake</a> --}}
                      <div class="text-alternate"><strong>Charity Ann Prudente</strong> added a description</div>
                      <div class="text-muted mt-1">Nov 24, 2022 - 6:01PM</div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="row g-0">
              <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-4">
                <div class="w-100 d-flex sh-1 position-relative justify-content-center">
                  <div class="line-w-1 bg-separator h-100 position-absolute"></div>
                </div>
                <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
                  <div class="bg-blue sw-1 sh-1 rounded-xl position-relative"></div>
                </div>
                <div class="w-100 d-flex h-100 justify-content-center position-relative">
                  <div class="line-w-1 bg-separator h-100 position-absolute"></div>
                </div>
              </div>
              <div class="col mb-3">
                <div class="h-100">
                  <div class="d-flex flex-column justify-content-start">
                    <div class="d-flex flex-column">
                      {{-- <a href="#" class="heading stretched-link">Donut Biscuit Chocolate Cake</a> --}}
                      <div class="text-alternate"><strong>Ricky Dela Cruz</strong> deleted "Mvktab"</div>
                      <div class="text-muted mt-1">Nov 24, 2022 - 6:03PM</div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="row g-0">
              <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-4">
                <div class="w-100 d-flex sh-1 position-relative justify-content-center">
                  <div class="line-w-1 bg-separator h-100 position-absolute"></div>
                </div>
                <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
                  <div class="bg-blue sw-1 sh-1 rounded-xl position-relative"></div>
                </div>
                <div class="w-100 d-flex h-100 justify-content-center position-relative"></div>
              </div>
              <div class="col">
                <div class="h-100">
                  <div class="d-flex flex-column justify-content-start">
                    <div class="d-flex flex-column">
                      {{-- <a href="#" class="heading stretched-link pt-0">Danish Tootsie Roll Dessert</a> --}}
                      <div class="text-alternate"><strong>John Robert Catalan</strong> moved "Bank"</div>
                      <div class="text-muted mt-1">Nov 24, 2022 - 6:14PM</div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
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
    var selectedCategoriesx = {!! json_encode($perspective->categories) !!};
  </script>
  <script src="{{ asset('doi/js/scripts/interface/plugins/categories-jstree.js') }}"></script>

  <script type="text/javascript">
  	$(function () { 
  		$('#module-tree').jstree({
  			core: {
	        themes: {
	        	// 'name': 'proton',
	          'responsive': true,
	          'icons': false
	        }
          // data: {!! json_encode($treeData) !!}
	      },
	      // plugins: [
	      //   'wholerow',
       //  	'checkbox'
	      // ],
  		});
  	});
  
  </script>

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
      // var selectedModuleIds = [
      //   @foreach($perspective->modules as $module)
      //     '{{ $module->id }}',
      //   @endforeach
      // ];
      // console.log(selectedModuleIds);

      var moduletree = $('#select-modules').comboTree({
        source : modulesJson,
        isMultiple: true,
        cascadeSelect: true,
        collapse: false,
      });

      // loop through the options and set the selected property
      // $('.comboTreeDropDownContainer').find('li').each(function() {
      //   console.log('success');
      //   if (selectedModuleIds.includes($(this).val())) {
      //     $(this).prop('selected', true);
      //   }
      // });

      moduletree.onChange(function(){
        $('#module_ids').val(moduletree.getSelectedIds());
      });
    });
  </script>
@endsection