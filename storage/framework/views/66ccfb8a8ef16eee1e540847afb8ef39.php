<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    <div class="col-12">
      <div class="d-grid gap-2">
        <div class="mt-1">
          <div class="form-label">Print Options</div>
        </div>
        <?php if(isset($tgi)): ?>
        <button id="btn-toggle-images" class="btn btn-outline-primary">
          <span id="button-text">
              <i class="ti ti-eye icon"></i> Toggle Images
          </span>
        </button>
        <?php endif; ?>
        <button id="btn-print" class="btn btn-outline-primary">
          <span id="button-text">
            <i class="ti ti-printer icon"></i>
            Print Document
          </span>
          <div id="spinner" class="spinner-border text-white text-center" role="status" style="display: none;"></div>
        </button>
      </div>
    </div>
  </div>
</div>

<?php $__env->startPush('scripts'); ?>
<?php if(isset($tgi)): ?>
<script>
  document.getElementById('btn-toggle-images').addEventListener('click', function () {
      var items = document.querySelectorAll('.item');

      if (items) {
          items.forEach(function(item) {
              var imageLink = item.querySelector('.imageLink');
              var image = item.querySelector('.image');

              if (imageLink && image) {
                  if (image.style.display === 'none') {
                      image.style.display = 'inline';
                      imageLink.style.display = 'none';
                      document.getElementById('button-text').innerHTML = '<i class="ti ti-eye-off icon"></i> Hide Images';
                  } else {
                      image.style.display = 'none';
                      imageLink.style.display = 'inline';
                      document.getElementById('button-text').innerHTML = '<i class="ti ti-eye icon"></i> Show Images';
                  }
              }
          });
      }
  });
</script>
<?php endif; ?>
<?php $__env->stopPush(); ?>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_particles/print-doc.blade.php ENDPATH**/ ?>