<?php $__env->startSection('title', 'Access Apps'); ?>

<?php $__env->startSection('vendor-styles'); ?>
  <link href="<?php echo e(asset('css/tabler-flags.min.css')); ?>" rel="stylesheet"/>
  <link href="<?php echo e(asset('css/tabler-payments.min.css')); ?>" rel="stylesheet"/>
  <link href="<?php echo e(asset('css/tabler-vendors.min.css')); ?>" rel="stylesheet"/>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-styles'); ?>
  <link rel="stylesheet" href="<?php echo e(asset('doi/css/styles/interface/contents/avatar.css')); ?>">
  <link rel="stylesheet" type="text/css" href="<?php echo e(asset('doi/css/styles/forms/select2/select2-first-style.css')); ?>">
  <link rel="stylesheet" type="text/css" href="<?php echo e(asset('doi/css/styles/forms/select2/select2-second-style.css')); ?>">
<style>
  .cc-widget {
    position: relative;
  }
  .cc-widget > i {
    font-size: 4rem;
    position: absolute;
    bottom: 0px;
    right: 0px;
  }
  a.app-item:hover {
    border: 1px solid var(--tblr-primary);
  }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  <div class="container-fluid">
    <div class="px-5">
      <div id="platforms" class="border rounded-2 row p-4 mt-4">

        <h2 class="text-center mb-3">Platform Access</h2>

        <?php $__currentLoopData = $platforms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $platform): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="app-link col-lg-4 col-md-6 mb-3 d-flex align-items-stretch">
          <a href="<?php echo e($platform->url); ?>" target="_blank" class="card app-item w-100">
            <div class="card-body d-flex flex-column">
              <div class="text-center">
                <img src="<?php echo e(route('deep.platforms.retrieve', $platform->uuid)); ?>" height="50px">
                <div class="card-title text-primary mt-3"><?php echo e($platform->name); ?></div>
              </div>
            </div>
          </a>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

      </div>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('vendor-scripts'); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>


  <script type="text/javascript">
    $("#industry-type").select2({
      placeholder: "Select Industry Type",
      dropdownAutoWidth: true,
      allowClear: true,
      width: '100%',
      dropdownParent: $('#addOrg')
    });
    $("#system-role").select2({
      placeholder: "Select System Role",
      dropdownAutoWidth: true,
      allowClear: true,
      width: '100%',
      dropdownParent: $('#addOrg')
    });

    $("#select-org").select2({
      placeholder: "Select Organization",
      templateResult: formatResult,
      templateSelection: formatSelect,
      dropdownAutoWidth: true,
      allowClear: true,
      width: '100%',
      dropdownParent: $('#inviteUser')
    });

    $("#select-role").select2({
      placeholder: "Select System Role",
      templateResult: formatResult,
      templateSelection: formatSelect,
      dropdownAutoWidth: true,
      allowClear: true,
      width: '100%',
      dropdownParent: $('#inviteUser')
    });

    function formatSelect (avatar) {
      if (!avatar.id) {
      return avatar.text;
    }
      var baseUrl = avatar.element.value.toLowerCase()
      var $avatar = $(`<span class="d-flex align-items-center"><img src="/static/avatars/`+baseUrl+`.jpg" class="avatar avatar-xs avatar-rounded me-2" /> `+avatar.text+` </span>`);
      return $avatar;
    };
    function formatResult (avatar) {
      if (!avatar.id) {
      return avatar.text;
    }
      var baseUrl = avatar.element.value.toLowerCase()
      var $avatar = $(`<span class="d-flex align-items-center"><img src="/static/avatars/`+baseUrl+`.jpg" class="avatar avatar-xs avatar-rounded me-2" /> `+avatar.text+` </span>`);
      return $avatar;
    };
  </script>

  <script type="text/javascript">
    $(window).on('load',function(){
      $('#inviteUser').modal('show');
    });
  </script>
<?php $__env->stopSection(); ?>




<?php echo $__env->make('_layouts.deep', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/deep/access-apps.blade.php ENDPATH**/ ?>