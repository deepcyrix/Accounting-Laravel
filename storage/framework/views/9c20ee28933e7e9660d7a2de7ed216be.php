<div class="alert alert-important bg-<?php echo e($type); ?>-lt alert-dismissible" role="alert">
    
  <div class="d-flex">
      <?php if($type == 'success'): ?>
      <div class="text-success me-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-check" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
          <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
          <path d="M5 12l5 5l10 -10"></path>
        </svg>
      </div>
      <?php elseif($type == 'info'): ?>
      <div class="text-info me-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-info-circle" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
          <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
          <circle cx="12" cy="12" r="9"></circle>
          <line x1="12" y1="8" x2="12.01" y2="8"></line>
          <polyline points="11 12 12 12 12 16 13 16"></polyline>
        </svg>
      </div>
      <?php elseif($type == 'warning'): ?>
      <div class="text-warning me-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-alert-triangle" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
          <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
          <path d="M12 9v2m0 4v.01"></path>
          <path d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75"></path>
        </svg>
      </div>
      <?php elseif($type == 'danger'): ?>
      <div class="text-danger me-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-alert-circle" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
          <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
          <circle cx="12" cy="12" r="9"></circle>
          <line x1="12" y1="8" x2="12" y2="12"></line>
          <line x1="12" y1="16" x2="12.01" y2="16"></line>
        </svg>
      </div>
      <?php endif; ?>
      
    <div class="div-alert">
      <?php if($type == 'success'): ?>
        <h4 class="alert-title">Successfull!</h4>
      <?php elseif($type == 'info'): ?>
        <h4 class="alert-title">Information:</h4>
      <?php elseif($type == 'warning'): ?>
        <h4 class="alert-title">Warning</h4>
      <?php elseif($type == 'danger'): ?>
       <h4 class="alert-title">Something Went Wrong</h4>
      <?php endif; ?>
      <div class="text-muted"><?php echo e($message); ?></div>
      <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
    </div>
  </div>
</div>

<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/components/alert.blade.php ENDPATH**/ ?>