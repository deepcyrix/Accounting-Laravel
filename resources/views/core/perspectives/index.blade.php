@extends('_layouts.deep')

@section('title', 'Perspectives')

@section('vendor-styles')
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/dropdown-tree.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-first-style.css')}}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-second-style.css')}}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jstree/3.2.1/themes/default/style.min.css" />
@endsection

@section('page-styles')
  @include('_partials.table-header-dark')
@endsection

@section('header-actions')
  <div class="col-auto ms-auto">
    <div class="btn-list">
      @include('_partials.search-form')
      <a data-bs-toggle="offcanvas" href="#entity-add" role="button" aria-controls="offcanvasEnd" 
        href="#" class="btn btn-primary store-record">
          <i class="ti ti-triangle-square-circle icon"></i>
        Add Perspective
      </a>
      @include('_partials.drop-actions')
    </div>
  </div>     
@endsection

@section('content')
<div class="container-fluid">
  <div id="tag_container">
    @include('core.perspectives.table')
  </div>
</div>
@endsection

@section('offcanvas')
<div class="offcanvas offcanvas-end" tabindex="-1" id="entity-add" aria-labelledby="offcanvasEndLabel">
  <div class="offcanvas-header">
      <h2 class="offcanvas-title" id="offcanvasEndLabel"><i class="ti ti-triangle-square-circle me-1"></i><span id="form-title">Add Perspective</span></h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
    <div class="offcanvas-body">
      <form action="" class="needs-validation" novalidate id="offcanvas-form" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PATCH')
      <div class="row">
        <div class="mb-3">
          <label class="form-label required">Perspective Name</label>
          <input type="text" class="form-control" name="name" placeholder="Enter name" id="validationName" required>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter perspective name
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label required">Description</label>
          <textarea class="form-control" id="description" name="description" placeholder="Write description.." rows="3"></textarea>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter description
          </div>
        </div>
        {{-- <div class="mb-3">
          <label class="form-label required">Categories <i>(can select multiple)</i></label>
          <select id="category-select" class="catselect" name="categories[]" multiple required>
            @foreach($categories as $category)
              <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
          </select>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter category name
          </div>
        </div> --}}
        <div class="mb-3">
          <label class="form-label required">Show in Modules (can select multiple)</label>
          <input type="text" id="select-modules" placeholder="Select.." autocomplete="off"/>
        </div>
        <div class="mb-3">
          <label for="">JS Tree Categories</label>
          <input type="text" id="search-input" placeholder="Search..." class="form-control">
          {{-- Hidden multiple select for the JsTree --}}
          <select id="category-selectx" name="categories[]" multiple required hidden>
            @foreach($categoriesx as $category)
              <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
          </select>
          {{-- <input type="text" name="categories[]" id="selected-categories"> --}}
          <div id="jstree"></div>
        </div>
      </div>
    </div>
    <div class="offcanvas-footer">
      <button id="form-submit-btn" class="btn btn-primary float-end" type="submit">
        SAVE
      </button>
    </div>
  </form>
</div>
@endsection

@section('modals')
@include('_partials.batch-delete-modal', ['url' => route('core.perspectives.batchDelete')])
@include('_partials.delete-modal', ['entity' => 'Perspective'])
@endsection

@section('vendor-scripts')
<script src="{{asset('doi/js/vendors/select2.full.min.js')}}"></script>
<script src="{{ asset('doi/js/scripts/forms/dropdown-tree.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jstree/3.2.1/jstree.min.js"></script>
@endsection

@section('page-scripts')
@include('_partials.validation-js')
@include('_partials.checkbox-js')
@include('_partials.ajax-table-js')
@include('_partials.search-js')
@include('_partials.batch-delete-js')
@include('_partials.delete-js')

<script>
  $(function () {
    $('#jstree').jstree({
        'core': {
            'data': {!! json_encode($treeData) !!}
        },
        'plugins': ['checkbox','search']
    });
    
    $('#search-input').on('keyup', function () {
      var searchString = $(this).val();
      $('#jstree').jstree(true).search(searchString);
    });
    $('#jstree').on('changed.jstree', function(e, data) {
      if(data.selected.length){
        var selectedCategories = [];
        $(data.selected).each(function(idx){
          var node = data.instance.get_node(data.selected[idx]);
          selectedCategories.push(node.id);
        })
        $('#category-selectx').val(selectedCategories).trigger('change');
      }
    });
  });
</script>

<script type="text/javascript">
  $(".catselect").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Categories..",
    dropdownParent: $('#offcanvas-form')
  });
  $(".catselectx").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Categories..",
    dropdownParent: $('#offcanvas-form')
  });
  $('.catselectx').attr("readonly", "readonly");
</script>

<script>
  $(document).on('click', '.store-record', function () {
    var url = route('core.perspectives.store');
    var offcanvas = $('#offcanvas-form');

    $('#form-title').text('Add Perspective');

    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('POST');
    var jstreeInstance = $('#jstree').jstree(true);
    jstreeInstance.deselect_all();

    //Clears out the whole inputs in the form
    $(':input','#offcanvas-form')
      .not(':button, :submit, :reset, :hidden')
      .val('')
      .prop('checked', false)
      .prop('selected', false);
  });
</script>

<script>
  $(document).on('click', '.update-record', function () {
    var mod_id = $(this).data('id');
    var offcanvas = $('#offcanvas-form');
    var url = route('core.perspectives.update', mod_id);

    $('#form-title').text('Edit Perspective');
    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('PATCH');

    $.get(route('core.perspectives.edit', mod_id), function (data) {
      offcanvas.find('input[name="name"]').val(data.name);
      offcanvas.find('#description').val(data.description);
      offcanvas.find('#form-submit-btn').text('UPDATE');
      
      var selectedCategories = data.categories;

      // iterate over the selected categories and check the corresponding nodes in the JsTree
      var jstreeInstance = $('#jstree').jstree(true);
      jstreeInstance.deselect_all();
      selectedCategories.forEach(function (categoryId) {
        var node = jstreeInstance.get_node(categoryId);
        if (node) {
          jstreeInstance.check_node(node);
        }
      });
    });
  });
</script>

<script type="text/javascript">

    var SampleJSONData = [
        {
            id: 0,
            title: 'Horse'
        }, {
            id: 1,
            title: 'Birds',
            isSelectable: false,
            subs: [
                {
                    id: 10,
                    title: 'Pigeon',
                    isSelectable: false
                }, {
                    id: 11,
                    title: 'Parrot'
                }, {
                    id: 12,
                    title: 'Owl'
                }, {
                    id: 13,
                    title: 'Falcon'
                }
            ]
        }, {
            id: 2,
            title: 'Rabbit'
        }, {
            id: 3,
            title: 'Fox'
        }, {
            id: 5,
            title: 'Cats',
            subs: [
                {
                    id: 50,
                    title: 'Kitty'
                }, {
                    id: 51,
                    title: 'Bigs',
                    subs: [
                        {
                            id: 510,
                            title: 'Cheetah'
                        }, {
                            id: 511,
                            title: 'Jaguar'
                        }, {
                            id: 512,
                            title: 'Leopard'
                        }
                    ]
                }
            ]
        }, {
            id: 6,
            title: 'Fish'
        }
    ];
    var SampleJSONData2 = [
        {
            id: 1,
            title: 'Inflows',
        subs: [
          {
            id: 10,
            title: 'Sales Order'
          }, {
            id: 11,
            title: 'Invoices'
          }, {
            id: 12,
            title: 'Acknowledgement Receipts'
          }
        ]
        }, {
            id: 2,
            title: 'Outflows',
            subs: [
                {
                    id: 20,
                    title: 'Payment Requests'
                }, {
                    id: 21,
                    title: 'Cash Advances'
                }, {
                    id: 22,
                    title: 'Project Cash Advances'
                }
            ]
        }, {
            id: 2,
            title: 'Banking'
        }, {
            id: 3,
            title: 'Reports'
        }, {
            id: 4,
            title: 'Settings'
        }
    ];


    var comboTree1, comboTree2;

    jQuery(document).ready(function($) {

        comboTree1 = $('#justAnInputBox').comboTree({
          source : SampleJSONData,
          isMultiple: true,
          cascadeSelect: false,
          collapse: true,
          selectableLastNode: true,
          withSelectAll: true
        });
        
        comboTree3 = $('#select-modules').comboTree({
          source : SampleJSONData,
          isMultiple: true,
          cascadeSelect: true,
          collapse: false
        });

        comboTree3.setSource(SampleJSONData2);


        comboTree2 = $('#justAnotherInputBox').comboTree({
          source : SampleJSONData,
          isMultiple: false
        });
    });

  </script>
@endsection