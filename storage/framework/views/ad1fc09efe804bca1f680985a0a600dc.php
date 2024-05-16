<footer class="footer footer-transparent d-print-none">
  <div class="container-fluid">
    <div class="row text-center align-items-center flex-row-reverse">
      <div class="col-lg-auto ms-lg-auto">
        <ul class="list-inline list-inline-dots mb-0">
          
          <li class="list-inline-item">
            Crafted with
            <svg xmlns="http://www.w3.org/2000/svg" class="icon text-pink icon-filled icon-inline" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M19.5 13.572l-7.5 7.428l-7.5 -7.428m0 0a5 5 0 1 1 7.5 -6.566a5 5 0 1 1 7.5 6.572" /></svg>
            by DeepOffice Inc.
          </li>
        </ul>
      </div>
      <div class="col-12 col-lg-auto mt-3 mt-lg-0">
        <ul class="list-inline list-inline-dots mb-0">
          <li class="list-inline-item">
            Copyright &copy; <?php echo e(date('Y')); ?>

            <a href="/" class="link-secondary"><?php echo e(env('APP_NAME')); ?>

              <?php if(auth()->guard()->check()): ?>
                <?php if(auser()->type == 'clientend'): ?>
                  <?php echo e(config('version.tag')); ?>

                <?php else: ?>
                <?php echo e(config('version.string')); ?>

                <?php endif; ?>
              <?php endif; ?>
            </a>
            All rights reserved.
          </li>
          
        </ul>
      </div>
    </div>
  </div>
</footer>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_layouts/sections/footer/footer-fluid.blade.php ENDPATH**/ ?>