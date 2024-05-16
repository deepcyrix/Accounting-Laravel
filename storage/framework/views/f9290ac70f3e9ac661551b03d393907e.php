<?php $__env->startSection('title','Product Item'); ?>

<?php $__env->startSection('page-styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset('doi/css/styles/forms/repeater.css')); ?>">
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/interface/components/buttons.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/interface/components/modals.css')); ?>">
<link href="<?php echo e(asset('doi/css/styles/forms/form-elements.css')); ?>" rel="stylesheet"/>
<style type="text/css">
  .dtheader {
    background: #fff !important; color: #1ea1f1 !important; /*206bc4*/
  }
  .alert-container .alert{
    width: 448px;
    margin-bottom:0px;
  }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('header-actions'); ?>
<div class="col-auto ms-auto">
  <div class="alert-container d-flex justify-content-end p-0" id="alert-con">
    <?php echo $__env->make('_partials.error-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('_partials.warning-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('_partials.danger-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('_partials.info-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
  <div class="card">
    <div class="row g-0">
      <div class="col-2 d-md-block border-end">
        <?php echo $__env->make('portal.organization._partials.masterlist-sidemenu', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      </div>
      <div class="col d-flex flex-column mb-4">
        <div class="card-body">
          
          <div class="row mb-3">
            <div class="col-4">
              <?php echo $__env->make('_partials.forms.search', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
            <div class="col-auto ms-auto">
              <div class="d-flex align-items-center">
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create product-items')): ?>
                  <a class="store-product-item btn btn-primary store-product me-2" id="product-item-create" data-bs-toggle="modal" data-bs-target="#modal-edit-product">
                    <i class="ti ti-plus icon"></i>
                    New
                  </a>
                <?php endif; ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['export product-items', 'batch-delete product-items'])): ?>
                  <?php echo $__env->make('_partials.drop-actions', [
                    // 'xlxs' => route('portal.master-lists.customers-xlsx')
                  ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <?php endif; ?>
              </div>
            </div>
          </div>
          <div id="tag_container">
            <?php echo $__env->make('portal.organization.master-lists.product-items.table', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('modals'); ?>
<?php echo $__env->make('_partials.modals.repeater-delete', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.modals.batch-delete', ['url' => route('portal.product-items.batchDelete')], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.modals.delete', ['entity' => 'Product Item'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<div class="modal modal-right large fade" id="modal-edit-product" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="form-title"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="" class="needs-validation" novalidate id="product-form" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PATCH'); ?>
        <div class="modal-body">
          <div class="mb-3">
            <div class="d-flex py-1 align-items-center">
              <div class="flex-fill">
                <div class="form-label required">Name</div>
                <input type="text" id="product-name" name="name" placeholder="enter name.." class="form-control" required/>
              </div>
            </div>
          </div>
          <div class="mb-3">
            <div class="d-flex py-1 align-items-center">
              <div class="flex-fill">
                <div class="form-label required">Description</div>
                <textarea id="product-desc" class="form-control" name="description" rows="1" placeholder="Write description.." required></textarea>
              </div>
            </div>
          </div>
          <div class="mb-3">
            <div class="row">
              <div class="col-7">
                <div class="d-flex py-1 align-items-center">
                  <div class="flex-fill">
                    <div class="form-label">Unit</div>
                    <input type="text" id="product-unit" name="unit" placeholder="enter unit.." class="form-control"/>
                  </div>
                </div>
              </div>
              <div class="col">
                <div class="d-flex py-1 align-items-center">
                  <div class="flex-fill">
                    <div class="form-label">Quantity</div>
                    <input type="text" id="product-duration" name="duration" placeholder="enter duration.." class="form-control" />
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="mb-3">
            <div class="d-flex py-1 align-items-center">
              <div class="flex-fill">
                <div class="form-label required">Amount</div>
                <input class="maskedInput form-control" id="product-amount" data-hidden-input="product-amountx" max="100" min="0" placeholder="Amount" required />
                <input type="hidden" id="product-amountx" name="amount" />
              </div>
            </div>
          </div>
          <div class="mb-3">
            <div class="d-flex py-1 align-items-center">
              <div class="flex-fill">
                <label class="form-label required">Kind</label>
                <select class="form-select" id="product-kind" name="kind" required>
                  <option value="" disabled selected>Select</option>
                  <option value="exvat">Ex VAT</option>
                  <option value="incvat">Inc VAT</option>
                </select>
              </div>
            </div>
          </div>
          <div class="mb-3">
            <div class="d-flex py-1 align-items-center">
              <div class="flex-fill">
                <label class="form-label required">VAT Type</label>
                <select class="form-select" id="product-vat-type" name="vat_type" required>
                  <option value="" disabled selected>Select</option>
                  <option value="VATable">VAT Sales</option>
                  <option value="VAT Exempt">VAT Exempt</option>
                  <option value="VAT Zero_Rated">VAT Zero Rated</option>
                  <option value="Non-VAT">Non VAT</option>
                </select>
              </div>
            </div>
          </div>
          <div class="productitem-repeater">
            <button class="btn btn-sm-new-variation btn-outline-primary mb-1" type="button" data-repeater-create><i class="ti ti-plus"></i>Add Item</button>
            <div data-repeater-list="product_breakdown_group">
              <div class="row mb-1" data-repeater-item>
                <div class="col-7 mb-2">
                  <textarea type="text" id="description_field" class="form-control" name="breakdown_description" rows="1" placeholder="Write description.."></textarea>
                </div>
                <div class="col-4 mb-2">
                  <input type="text" class="regexInput form-control" name="qty" placeholder="enter quantity.." id="term_field">
                </div>
                <div class="col-1 mb-2 pr-item-delete">
                  
                  <button class="btn btn-icon btn-ghost-danger pr-item-delete" type="button" data-repeater-delete>
                    <i class="ti ti-trash icon"></i>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn flex-grow-1" data-bs-dismiss="modal">Close</button>
          <button type="submit" id="form-submit-btn" class="btn btn-primary flex-grow-1">Save</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('vendor-scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?php echo e(asset('doi/js/vendors/jquery.repeater.min.js')); ?>"></script>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>
<?php echo $__env->make('_partials.validation-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.checkbox-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.tables.ajax-table-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.forms.search-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.modals.batch-delete-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.modals.delete-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.amount-masking-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<script type="text/javascript">
  if ($(".productitem-repeater").length) {
    $(".productitem-repeater").repeater({
      isFirstItemUndeletable: false,
      show: function () {
        $(this).slideDown();
      },
      hide: function(deleteElement) {
        $(this).slideUp(deleteElement);
        // document.getElementById('repeater-delete').addEventListener('click', function(){
        //   deleteElement();
        // })
      }
    });
  }
</script>
<script type="text/javascript">
  var currencyMask = IMask(document.getElementById('product-amount'),
    {
      mask: [
        {
          lazy: false,
          mask: Number,
          scale: 2,
          thousandsSeparator: ',',
          padFractionalZeros: true,
          radix: '.',
          mapToRadix: ['.'],
        }
      ]
    }
  );
  // $(document).on('click', '#form-submit-btn', function () {
  //   var amount = currencyMask.unmaskedValue;
  //   $('#product-amount').val(amount);
  // });
</script>

<script type="text/javascript">
  $('.projectselect').select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Project",
    dropdownParent: $('#product-item-create-modal')
  });
</script>

<script>
  $(document).on('click', '.store-record', function () {
    var url = route('portal.product-items.store');
    var modal = $('#modal-form');

    $('#form-title').text('Add Product Item');

    modal.attr('action', url);
    modal.find('input[name=_method]').val('POST');``

    //Clears out the whole inputs in the form
    $(':input', '#modal-form')
      .not(':button, :submit, :reset, :hidden')
      .val('')
      .prop('checked', false)
      .prop('selected', false);
  });
</script>

<script>
  $(document).on('click', '.store-product', function () {
    var url = route('portal.product-items.store');
    var modal = $('#product-form');

    $('#form-title').text('Add Product Item');

    var repeaterList = modal.find('[data-repeater-list="product_breakdown_group"]');
    repeaterList.find('[data-repeater-item]').remove();
    var existingItems = repeaterList.find('[data-repeater-item]').length;


    modal.attr('action', url);
    modal.find('input[name=_method]').val('POST');
    $('#product-form')[0].reset();
  });
</script>
<script>
  $(document).on('click', '.update-product', function () {
    var mod_id = $(this).data('id');
    var modal = $('#product-form');
    var url = route('portal.product-items.update', mod_id);

    $('#form-title').text("Edit Product Item");
    modal.attr('action', url);
    modal.find('input[name=_method]').val('PATCH');

    $.get(route('portal.product-items.edit', mod_id), function (data) {
      modal.find('#product-name').val(data.product_item.name);
      modal.find('#product-desc').val(data.product_item.description);
      modal.find('#product-unit').val(data.product_item.unit);
      modal.find('#product-duration').val(data.product_item.duration);
      modal.find('#product-amount').val(data.product_item.amount).trigger('input');
      modal.find('#product-amountx').val(data.product_item.amount);
      modal.find('#product-kind').val(data.product_item.kind);
      modal.find('#product-vat-type').val(data.product_item.vat_type);
      modal.find('#form-submit-btn').text('Update');

      var repeaterItems = data.product_breakdown;

      var repeaterList = modal.find('[data-repeater-list="product_breakdown_group"]');
      repeaterList.empty(); // Clear existing repeater items

      repeaterItems.forEach(function (item, index) {
        var newItem = `
          <div class="row mb-1" data-repeater-item>
            <div class="col-7 mb-2">
              <textarea type="text" class="form-control" name="product_breakdown_group[${index}][breakdown_description]" rows="1" placeholder="Write description..">${item.description}</textarea>
            </div>
            <div class="col-4 mb-2">
              <input type="text" class="form-control" name="product_breakdown_group[${index}][qty]" placeholder="enter quantity.." value="${item.qty}">
            </div>
            <div class="col-1 mb-2">
              <button class="btn btn-icon btn-ghost-danger pr-item-delete" type="button" data-repeater-delete>
                <i class="ti ti-trash icon"></i>
              </button>
            </div>
          </div>
        `;
        repeaterList.append(newItem);
      });

      var existingItems = repeaterList.find('[data-repeater-item]').length;
      // If no existing items, add an empty item
      if (existingItems === 0) {
        repeaterList.empty()
      }
    });
  });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.portal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/portal/organization/master-lists/product-items/index.blade.php ENDPATH**/ ?>