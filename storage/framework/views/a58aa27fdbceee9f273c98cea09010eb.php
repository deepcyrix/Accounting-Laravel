<?php
  $allowedQueryParams = $allowedQueryParams ?? [];
  $includesListedStatus = $includesListedStatus ?? false;
  $allowListedStatus = false;
  // [
  //   [
  //     'display' => 'Status',
  //     'paramName' => 'Sent to Client'
  //   ]
  // ]
  $filteredQuery = collect($allowedQueryParams)->map(function($data) {
    $paramData = request()->get($data['paramName']);
    if($paramData === null) {
      return false;
    }

    return ['display' => $data['display'], 'data' => $paramData];
  })->reject(fn($data) => $data === false);

  if($includesListedStatus == true && Arr::isAssoc($listedStatus ?? [])) {
    $allowListedStatus = true;
  }
?>

<?php if($filteredQuery?->isNotEmpty() ?? false): ?>
<div class="col-4 alert alert-important bg-info-lt alert-dismissible" role="alert" id="alert">
  <div class="">
    <div class="me-1">
      <i class="ti ti-alert-circle icon"></i>
      <b>Active Filter:</b>
      <?php $__currentLoopData = $filteredQuery; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $requestData): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if($allowListedStatus): ?>
          <?php echo e($requestData['display']); ?> - <?php echo e($listedStatus[$requestData['data']] ?? ucwords($requestData['data'])); ?> <br>
        <?php else: ?>
          <?php echo e($requestData['display']); ?> - <?php echo e(ucwords($requestData['data'])); ?> <br>
        <?php endif; ?>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <div id="error-msg">

    </div>
  </div>
  <a href="<?php echo e(request()->url()); ?>" >
    <button class="btn-close btn-close-gray" data-bs-alert="dismiss" aria-label="close"></button>
  </a>
  

</div>
<?php endif; ?>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_partials/alert-filter.blade.php ENDPATH**/ ?>