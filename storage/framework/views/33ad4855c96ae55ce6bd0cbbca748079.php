

<script src="<?php echo e(asset('doi/js/core/jquery.min.js')); ?>"></script>


<!-- Tabler Core -->
<script src="<?php echo e(asset('js/tabler.min.js')); ?>"></script>
<script src="<?php echo e(asset('js/demo.min.js')); ?>"></script>

<!-- Doi templates core -->
<script src="<?php echo e(asset('doi/js/core/config.js')); ?>"></script>


<script src="<?php echo e(asset('doi/js/vendors/screenfull.min.js')); ?>"></script>
<script src="<?php echo e(asset('doi/js/scripts/functions/screenfull.js')); ?>"></script>


<script src="<?php echo e(asset('libs/apexcharts/dist/apexcharts.min.js')); ?>"></script>


<script src="<?php echo e(asset('doi/js/scripts/functions/nav-search.js')); ?>"></script>

<script src="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="<?php echo e(asset('doi/js/vendors/select2.full.min.js')); ?>"></script>

<script src="https://unpkg.com/tko@4.0.0-alpha3/dist/ko.js"
integrity="sha384-W6Un9ta1JSOmCbK7YkdGGfyu+fDGY5e0II5CCyMKKXaYrpiJAt2q5YQH2ICQi4QA"
crossorigin="anonymous"></script>
<script src="<?php echo e(asset('doi/js/vendors/jQuery.print.min.js')); ?>"></script>
<script type="text/javascript">
  toastr.options = {
    positionClass: 'toast-top-center',
};
</script>


<?php if($message = session('success')): ?>
	<script type="text/javascript">
    let alert = document.getElementById("alert-success")
      alert.classList.remove("d-none");
      document.getElementById("success-msg").innerHTML = '<?php echo e($message); ?>'
      setTimeout(function() {
        alert.classList.add('fade-out');
      }, 1100);
	</script>
<?php endif; ?>

 












<?php if(auth()->guard()->check()): ?>
<!--
============================================================================
Lock Screen Feature Backlog June 08, 2023
============================================================================
-->

<?php endif; ?>

<!--
============================================================================
Mark As Read Feature for Notifications April 29, 2024
============================================================================
-->


<script>
  function checkZero(input) {
    if (input.value == 0) {
      input.setCustomValidity('The number must not be zero.');
    } else {
      // input is fine -- reset the error message
      input.setCustomValidity('');
    }
  }

  function flashAlert(msg, type = 'error') {
    if(! ['success', 'warning', 'info', 'danger', 'error'].includes(type)) {
      throw new Error(`Type ${type} does not include on approved toast. WARNING, INFO, DANGER, ERROR, SUCCESS`);
    }

    if(type == 'success') {
      let alert = document.getElementById("alert-success")
        alert.classList.remove("d-none", "fade-out"); // Remove both classes
        document.getElementById("success-msg").innerHTML = msg;
        setTimeout(function() {
          alert.classList.add('fade-out');
        }, 1100);

      return;
    }

    if(type == 'error') {
      var error = `
      <div class="alert alert-important bg-danger-lt alert-dismissible" role="alert" id="alert">
        <div class="d-flex">
          <div class="me-1">
            <i class="ti ti-alert-circle icon"></i>
          </div>
          <div id="error-msg" class="error-msg">
            ${msg}
          </div>
        </div>
        <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
      </div>`;
      $('#alert-con').append(error);
      return
    }

    if(type == 'danger') {
      var danger = `
      <div class="alert alert-important bg-danger-lt alert-dismissible" role="alert" id="alert">
        <div class="d-flex">
          <div class="me-1">
              <i class="ti ti-alert-circle icon"></i>
          </div>
          <div id="error-msg" class="error-msg">
            ${msg}
          </div>
        </div>
        <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
      </div>
      `
      $('#alert-con').append(danger);

      return
    }

    if(type == 'warning') {
      var warning = `
      <div class="alert alert-important bg-warning-lt alert-dismissible" role="alert">
        <div class="d-flex">
          <div class="me-1">
            <i class="ti ti-alert-triangle"></i>
          </div>
          <div>
            ${msg}
          </div>
        </div>
        <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
      </div>
      `
      $('#alert-con').append(warning);
      return
    }

    if(type == 'info') {
      var info = `
      <div class="alert alert-important bg-blue-lt alert-dismissible" role="alert">
        <div class="d-flex">
          <div class="me-1">
            <i class="ti ti-info-circle"></i>
          </div>
          <div>
            ${msg}
          </div>
        </div>
        <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
      </div>`
      $('#alert-con').append(info)
      return;
    }
  }
</script>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_layouts/structure/scripts.blade.php ENDPATH**/ ?>