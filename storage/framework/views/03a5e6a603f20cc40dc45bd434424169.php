<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
  'route' => '',
  'listedStatus' => null
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
  'route' => '',
  'listedStatus' => null
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<form action="<?php echo e($route); ?>" method="GET">
  <?php echo csrf_field(); ?>
    <div class="form-floating mb-3">
      <input type="text" name="daterange" class="form-control floating-daterange" id="floating-input" autocomplete="off">
      <label for="floating-input">Date</label>
    </div>
    <?php if($listedStatus ?? null): ?>
      <?php if(is_array($listedStatus)): ?>
      <div class="my-2">
        <label for="statusSort" class="form-label">Status</label>
        <select name="status" class="form-select" id="statusSort">
          <option value="all">All status</option>
          <?php if(Arr::isAssoc($listedStatus)): ?>
          <?php $__currentLoopData = $listedStatus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($key); ?>" <?php if($key == request('status')): echo 'selected'; endif; ?>><?php echo e($value); ?></option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          <?php else: ?>
          <?php $__currentLoopData = $listedStatus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($status); ?>" <?php if($status == request('status')): echo 'selected'; endif; ?>><?php echo e($status); ?></option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          <?php endif; ?>
        </select>
      </div>
      <?php endif; ?>
    <?php endif; ?>
    <div class="mt-3">
      <button class="btn" type="reset" data-bs-dismiss="offcanvas">
          Dismiss
      </button>
      <button class="btn" type="reset">
          Reset
      </button>
      <button class="btn btn-primary" type="submit" data-bs-dismiss="offcanvas">
          Generate
      </button>
    </div>
</form>

<?php $__env->startPush('scripts'); ?>
<script type="text/javascript">
  $(function() {
    <?php if(emptyFlag(request()->daterange)): ?>
      momentStart = moment().subtract(3, 'months').endOf('month');
      momentEnd = moment().endOf('month');
    <?php else: ?>
      momentStart = moment('<?php echo e(session()->get('startdate')); ?>').format('MM/DD/YYYY hh:mm:ss');
      momentEnd = moment('<?php echo e(session()->get('enddate')); ?>').format('MM/DD/YYYY hh:mm:ss');
    <?php endif; ?>
    $('.floating-daterange').daterangepicker({
      ranges: {
        'Today': [moment(), moment()],
        'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
        'Last 7 Days': [moment().subtract(6, 'days'), moment()],
        'Last 30 Days': [moment().subtract(29, 'days'), moment()],
        'This Month': [moment().startOf('month'), moment().endOf('month')],
        'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
      },
      alwaysShowCalendars: true,
      startDate: moment(momentStart, "MM/DD/YYYY hh:mm:ss"),
      endDate: moment(momentEnd, "MM/DD/YYYY hh:mm:ss")
    },
    function(start, end, label) {
      // add functions here to retrieve start and end dates
    });
  });
</script>

<?php $__env->stopPush(); ?>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/components/side-filter.blade.php ENDPATH**/ ?>