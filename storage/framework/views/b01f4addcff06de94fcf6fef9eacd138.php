<!doctype html>
<!--
* Tabler - Premium and Open Source dashboard template with responsive and high quality UI.
* @version 1.0.0-beta9
* @link https://tabler.io
* Copyright 2018-2022 The Tabler Authors
* Copyright 2018-2022 codecalm.net Paweł Kuna
* Licensed under MIT (https://github.com/tabler/tabler/blob/master/LICENSE)
-->
<html lang="en">
  <head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"/>
  <meta http-equiv="X-UA-Compatible" content="ie=edge"/>
  <?php echo $__env->make('_layouts.sections.branding.ico', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <?php echo $__env->make('_layouts.sections.branding.title', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <!-- CSS files -->
  <link href="<?php echo e(asset('css/tabler.min.css')); ?>" rel="stylesheet"/>
  <link href="<?php echo e(asset('css/demo.min.css')); ?>" rel="stylesheet"/>
  <link rel="stylesheet" href="<?php echo e(asset('assets/icons/tabler-icons-2.20.0/webfont/tabler-icons.min.css')); ?>">
  </head>
  <body  class=" border-top-wide border-primary d-flex flex-column">
    <div class="page page-center">
        <?php echo $__env->make('_layouts.structure.styles', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php echo $__env->yieldContent('page-styles'); ?>
        <?php echo $__env->yieldContent('content'); ?>
        <?php echo $__env->yieldContent('modals'); ?>
        <?php echo app('Tighten\Ziggy\BladeRouteGenerator')->generate(); ?>
        <?php echo $__env->make('_layouts.structure.scripts', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php echo $__env->yieldContent('page-scripts'); ?>

    </div>
    <!-- Libs JS -->
    <!-- Tabler Core -->
    <script src="<?php echo e(asset('js/tabler.min.js')); ?>"></script>
    <script src="<?php echo e(asset('js/demo.min.js')); ?>"></script>
  </body>
</html>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_layouts/auth.blade.php ENDPATH**/ ?>