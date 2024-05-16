<h3>Collection History</h3>
<div class="card mb-3">
  <div class="card-body">
    <?php if($histories->count() < 1): ?>
      No histories found..
    <?php endif; ?>
    
    <?php $__currentLoopData = $histories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $history): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <?php
        $ptd = $invoice->histories->where('id','!=',$history->id)->sum('pivot.amount');
      ?>
      <?php if($loop->first): ?>
        <div class="row g-0">
          <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-3">
            <div class="w-100 d-flex sh-1"></div>
            <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
              <div class="bg-blue sw-1 sh-1 rounded-xl position-relative"></div>
            </div>
            <div class="w-100 d-flex h-100 justify-content-center position-relative">
              <div class="line-w-1 bg-separator h-100 position-absolute"></div>
            </div>
          </div>
          <div class="col mb-1">
            <div class="h-100">
              <div class="d-flex flex-column justify-content-start">
                <div class="d-flex flex-column">
                  <a data-bs-toggle="offcanvas" href="#history-add" role="button" aria-controls="offcanvasEnd" data-id="<?php echo e(encrypt($history->id)); ?>"
                  href="#" class="heading edit-record" id="collection-edit"
                  data-ptd="<?php echo e($ptd); ?>">
                    <?php echo e($history->reference); ?> <?php echo e($history->type ? '(' . $history->type .')' : ''); ?>

                  </a>
                  <div class="text-alternate"><?php echo e(date('M j, Y', strtotime($history->date))); ?></div>
                  <div class="text-muted mt-1">
                    <small>Recorded <?php echo e($history->created_at?->diffForHumans()); ?></small>
                    <p class="text-muted mt-1">
                      <?php echo e(monefy($history->pivot?->amount, getDocSymbol($history->pivot))); ?> : <?php echo e($history->remarks ?? 'No remarks..'); ?>

                    </p>
                    <?php if($history->credit != 0): ?>
                      <p class="text-muted">
                        <b>Overpayment:</b>
                        <?php echo e(monefy($history->credit, getDocSymbol($history))); ?>

                      </p>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      <?php elseif($loop->last): ?>
        <div class="row g-0">
          <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-3">
            <div class="w-100 d-flex sh-1 position-relative justify-content-center">
              <div class="line-w-1 bg-separator h-100 position-absolute"></div>
            </div>
            <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
              <div class="bg-green sw-1 sh-1 rounded-xl position-relative"></div>
            </div>
            <div class="w-100 d-flex h-100 justify-content-center position-relative"></div>
          </div>
          <div class="col">
            <div class="h-100">
              <div class="d-flex flex-column justify-content-start">
                <div class="d-flex flex-column">
                  
                  <a data-bs-toggle="offcanvas" href="#history-add" role="button" aria-controls="offcanvasEnd" data-id="<?php echo e(encrypt($history->id)); ?>"
                    href="#" class="heading edit-record" id="collection-edit"
                    data-ptd="<?php echo e($ptd); ?>">
                      <?php echo e($history->reference); ?> <?php echo e($history->type ? '(' . $history->type .')' : ''); ?>

                  </a>
                  <div class="text-alternate"><?php echo e(date('M j, Y', strtotime($history->date))); ?></div>
                  <div class="text-muted mt-1">
                    <small>Recorded <?php echo e($history->created_at?->diffForHumans()); ?></small>
                    <p class="text-muted mt-1">
                      <?php echo e(monefy($history->pivot?->amount, getDocSymbol($history->pivot))); ?> : <?php echo e($history->remarks ?? 'No remarks..'); ?>

                    </p>
                    <?php if($history->credit != 0): ?>
                      <p class="text-muted">
                        <b>Overpayment:</b>
                        <?php echo e(monefy($history->credit, getDocSymbol($history))); ?>

                      </p>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      <?php else: ?>
        <div class="row g-0">
          <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-3">
            <div class="w-100 d-flex sh-1 position-relative justify-content-center">
              <div class="line-w-1 bg-separator h-100 position-absolute"></div>
            </div>
            <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
              <div class="bg-red sw-1 sh-1 rounded-xl position-relative"></div>
            </div>
            <div class="w-100 d-flex h-100 justify-content-center position-relative">
              <div class="line-w-1 bg-separator h-100 position-absolute"></div>
            </div>
          </div>
          <div class="col">
            <div class="h-100">
              <div class="d-flex flex-column justify-content-start">
                <div class="d-flex flex-column">
                  
                  <a data-bs-toggle="offcanvas" href="#history-add" role="button" aria-controls="offcanvasEnd" data-id="<?php echo e(encrypt($history->id)); ?>"
                    href="#" class="heading edit-record" id="collection-edit"
                    data-ptd="<?php echo e($ptd); ?>">
                      <?php echo e($history->reference); ?> <?php echo e($history->type ? '(' . $history->type .')' : ''); ?>

                  </a>
                  <div class="text-alternate"><?php echo e(date('M j, Y', strtotime($history->date))); ?></div>
                  <div class="text-muted mt-1">
                    <small>Recorded <?php echo e($history->created_at?->diffForHumans()); ?></small>
                    <p class="text-muted mt-1">
                      <?php echo e(monefy($history->pivot?->amount, getDocSymbol($history->pivot))); ?> : <?php echo e($history->remarks ?? 'No remarks..'); ?>

                    </p>
                    <?php if($history->credit != 0): ?>
                      <p class="text-muted">
                        <b>Overpayment:</b>
                        <?php echo e(monefy($history->credit, getDocSymbol($history))); ?>

                      </p>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      <?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
  $(document).on('click', '.edit-record', function () {
    var id = $(this).data('id');
    var url = route('portal.collection-histories.update',id);
    var offcanvas = $('#offcanvas-form');

    $('#form-title').text('Edit Collection History');

    offcanvas.attr('action', url);
    offcanvas.find('input[id=ptd]').val($(this).data('ptd'));
    offcanvas.find('input[name=_method]').val('PATCH');

    $.get(route('portal.collection-histories.edit', id), function (data) {
      $('input[name="date"]').val(data.date);
      $('.maskedInput').val(data.amount).trigger('input');
      $('select[name="type"]').val(data.type);
      $('input[name="reference"]').val(data.reference);
      $('textarea[name="remarks"]').val(data.remarks);
    });
  });
</script>
<?php $__env->stopPush(); ?>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_partials/displays/collection-log.blade.php ENDPATH**/ ?>