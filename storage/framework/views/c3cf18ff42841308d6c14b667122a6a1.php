
<div class="container">
  <div class="row">
    <div class="col"></div>
    <div class="col-10">
      <div class="card" style="border:none;">
        <div class="d-flex variants-option">
          <a href="#" class="btn btn-sm-new-variation btn-outline-primary me-2 new-order" wire:click.prevent="addrowDefault">
            <!-- Download SVG icon from http://tabler-icons.io/i/brand-facebook -->
            <i class="ti ti-plus"></i> New Order Item
          </a>
          <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('list product-items')): ?>
            <a class="btn btn-sm-new-variation btn-outline-primary" href="<?php echo e(route(userside(). '.master-lists.product-items')); ?>" target="_blank">Manage Product Items
            </a>
          <?php endif; ?>
        </div>
        <div class="con">
          <table class="table">
            <thead>
              <th style="background: #fff; color: #206bc4;">Item</th>
              <th style="background: #fff; color: #206bc4;">Description</th>
              <th style="background: #fff; color: #206bc4;">Quantity</th>
              <th style="background: #fff; color: #206bc4;">Unit Cost</th>
              <th style="background: #fff; color: #206bc4;">Subtotal</th>
              <th style="background: #fff; color: #206bc4;" width='10%'>Actions</th>
            </thead>
            <tbody wire:sortable="updateOrder" class="repeater">
              <?php $__currentLoopData = $itemArray; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $itemIndex => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr class="default-pos" wire:key="<?php echo e($itemIndex); ?>" valign="top">
                  <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('list product-items')): ?>
                    
                    <td>
                      <div class="grow-wrap">
                        
                        <div wire:ignore>
                        <select name="item" class="productselect form-select form-control mt-1" required
                        data-index="<?php echo e($itemIndex); ?>">
                          <option value="" selected disabled>Select Item</option>
                          <?php $__currentLoopData = $formattedOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($option['id']); ?>"
                              <?php echo e($option['id'] == $item['item_id'] ? 'selected' : ''); ?>

                            >
                              <?php echo e($option['text']); ?>

                            </option>
                          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <?php echo $__env->make('_partials.validation', [
                          'invalid' => 'Select Item'
                        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                        </div>
                        <input type="hidden" name="itemText" class="itemText"
                        wire:model.live="itemArray.<?php echo e($itemIndex); ?>.item">
                        <input type="hidden" name="item_id" class="item_id"
                        wire:model.live="itemArray.<?php echo e($itemIndex); ?>.item_id">
                      </div>
                    </td>
                    
                  <?php endif; ?>
                  <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('list product-items')): ?>
                    <td>
                      <div class="grow-wrap">
                        <input class="description form-control" wire:model.live="itemArray.<?php echo e($itemIndex); ?>.item" value="<?php echo e($item['item']); ?>" placeholder="Enter item.." required>
                        <?php echo $__env->make('_partials.validation', [
                        'invalid' => 'Enter Item',
                      ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                      </div>
                    </td>
                  <?php endif; ?>
                  <td>
                    <div class="grow-wrap">
                      <input class="description form-control" wire:model.live="itemArray.<?php echo e($itemIndex); ?>.description" value="<?php echo e($item['description']); ?>" placeholder="Enter description.." required>
                      <?php echo $__env->make('_partials.validation', [
                        'invalid' => 'Enter Description',
                      ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                      <table>
                        <tbody>
                          <?php $__currentLoopData = $item['breakdowns']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $breakIndex => $break): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                              <td>
                                <input placeholder="description"
                                class="form-control form-control-sm" style="width: 100%"
                                wire:model.live="itemArray.<?php echo e($itemIndex); ?>.breakdowns.<?php echo e($breakIndex); ?>.brk_desc" value="<?php echo e($break['brk_desc']); ?>" required/>
                                <?php echo $__env->make('_partials.validation', [
                                  'invalid' => 'Enter Description',
                                ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                              </td>
                              <td>
                                <input type="text" placeholder="quantity"
                                class="form-control form-control-sm d-inline" style="width: 100%"
                                wire:model.live="itemArray.<?php echo e($itemIndex); ?>.breakdowns.<?php echo e($breakIndex); ?>.brk_qty"
                                value="<?php echo e($break['brk_qty']); ?>" required
                                />
                                <?php echo $__env->make('_partials.validation', [
                                  'invalid' => 'Enter Quantity',
                                ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                              </td>
                              <td class="text-center">
                                <a class="icon" href="#" wire:click.prevent="removeBreakRow(<?php echo e($itemIndex); ?>, <?php echo e($breakIndex); ?>)"><i class="ti ti-trash text-danger"></i></a>
                              </td>
                            </tr>
                          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                      </table>
                      <a href='#' wire:click.prevent="addBreakRow(<?php echo e($itemIndex); ?>)"><small>Add Breakdown</small></a>
                    </div>
                  </td>
                  <td>
                    <input type="number" class="form-control" wire:model.live="itemArray.<?php echo e($itemIndex); ?>.quantity" value="<?php echo e($item['quantity']); ?>" placeholder="Quantity" required min="1">
                    <?php echo $__env->make('_partials.validation', [
                      'invalid' => 'Enter Quantity',
                    ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                  </td>
                  <td>
                    <div class="input-group">
                      <span class="input-group-text" style="height: 36px; background-color: transparent;">
                      <?php echo e(getCurrencySymbol()); ?>

                      </span>
                      <input class="maskedInput form-control input-right-radius"
                      data-hidden-input="unit_cost" placeholder="0.00" required
                      wire:model.live="itemArray.<?php echo e($itemIndex); ?>.unit_cost_display" value="<?php echo e($item['unit_cost']); ?>"
                      id="unit_cost_display<?php echo e($itemIndex); ?>"
                      />
                      <input type="hidden" id="unit_cost" name="unit_cost"
                      wire:model.live="itemArray.<?php echo e($itemIndex); ?>.unit_cost"
                      value="<?php echo e($item['unit_cost']); ?>" />
                      <?php echo $__env->make('_partials.validation', [
                        'invalid' => 'Enter Unit Cost',
                      ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    </div>
                  </td>
                  <td>
                    <input type="hidden" value="<?php echo e($item['subtotal']); ?>">
                    <h4 class="mt-2 text-end"><?php echo e(number_format($item['subtotal'],2,'.',',') ?? 0); ?> </h4>
                  </td>
                  <td>
                    <button data-bs-toggle="modal" data-bs-target="#modal-repeater-delete" class="btn btn-icon btn-ghost-danger delete_modal" type="button"
                    data-item_index="<?php echo e($itemIndex); ?>">
                      <i class="ti ti-trash icon"></i>
                    </button>
                  </td>
                </tr>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              
              <div class="modal modal-blur fade" id="modal-repeater-delete" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
                    <div class="modal-content">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    <div class="modal-status bg-danger"></div>
                    <div class="modal-body text-center py-4">
                        <input type="hidden" class="hidden_index">
                        <!-- Download SVG icon from http://tabler-icons.io/i/alert-triangle -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-danger icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 9v2m0 4v.01" /><path d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75" /></svg>
                        <h3>Are you sure to delete this item?</h3>
                        <?php if(isset($msg)): ?>
                        <div class="text-muted"><?php echo e($msg); ?></div>
                        <?php else: ?>
                        <div class="text-muted">This can never be undone..</div>

                        <?php endif; ?>
                    </div>
                    <div class="modal-footer">
                        <div class="w-100">
                        <div class="row">
                            <div class="col"><a href="#" class="btn w-100" data-bs-dismiss="modal">
                                No, cancel!
                            </a></div>
                            <div class="col"><a
                              href="#" id="repeater-delete" class="btn btn-danger w-100 repeater-delete" data-bs-dismiss="modal">
                                Yes!
                            </a></div>
                        </div>
                        </div>
                    </div>
                    </div>
                </div>
              </div>
            </tbody>
            <tfoot>
              <td colspan="4" class="text-end">Total Amount:</td>
              <td class="text-end">
                <h4 style="border-bottom-style: double;"><?php echo e(number_format($total, 2, '.', ',')); ?></h4>
                <input type="hidden" name="total_amount" id="total_amount" value="<?php echo e($total); ?>">
              </td>
              <td></td>
            </tfoot>
          </table>
        </div>
        <input type="hidden" name="so_lines" value="<?php echo e(json_encode($itemArray)); ?>">
      </div>
    </div>
    <div class="col"></div>
  </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
  $(document).ready(function() {
    $(document).on('click', '.delete_modal', function() {
      var itemIndex = $(this).data('item_index');
      // Show the modal using its unique identifier
      $('#modal-repeater-delete').modal('show');
      // Set data attribute on the "Yes" button
      $('#repeater-delete').attr('data-item_index', itemIndex);
      $('.hidden_index').val(itemIndex);
    });
    $(document).on('click', '#repeater-delete', function() {
      // var itemIndex = $('.repeater-delete').data('item_index');
      var itemIndex = $('.hidden_index').val();
      Livewire.emit('removeItem', itemIndex);
    });
  });

  <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('list product-items')): ?>
    $(document).ready(function () {
      $(document).on('change', '.productselect', function(){
        var item_id = $(this).val();
        var index = $(this).data('index');
        Livewire.emit('productItem', item_id,index);
      })
      $('.productselect').select2({
        dropdownAutoWidth: true,
        width: '100%',
      });
    });
    document.addEventListener('livewire:init', function () {
        Livewire.on('select2Initialized', function () {
            $('.productselect').select2({
                dropdownAutoWidth: true,
                width: '100%',
            });
        });
        //FIRST VARIANT: Manually trigger input event for maskedInput
        Livewire.on('fetch_input', function (index) {
          var inputElement = $('#unit_cost_display' + index);
            if (inputElement) {
              inputElement.trigger('input');
            }
        });
    });
  <?php endif; ?>

</script>
<?php $__env->stopPush(); ?>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/livewire/order-component.blade.php ENDPATH**/ ?>