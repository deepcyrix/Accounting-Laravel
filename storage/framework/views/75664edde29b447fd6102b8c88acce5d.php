<!doctype html>
<!--
* Tabler - Premium and Open Source dashboard template with responsive and high quality UI.
* @version 1.0.0-beta10
* @link https://tabler.io
* Copyright 2018-2022 The Tabler Authors
* Copyright 2018-2022 codecalm.net Paweł Kuna
* Licensed under MIT (https://github.com/tabler/tabler/blob/master/LICENSE)
-->
<html lang="en" data-assets-path="<?php echo e(asset('/')); ?>">
  <head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"/>
    <meta http-equiv="X-UA-Compatible" content="ie=edge"/>
    <title><?php echo $__env->yieldContent('title'); ?> | <?php echo e(env('APP_NAME')); ?></title>
    <!-- CSS files -->
    <link rel="icon" type="image/png" href="<?php echo e(asset('doi/assets/branding/maxima.ico')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('doi/css/core/doi.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('doi/css/core/tabler-doi.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/demo.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('doi/css/styles/layouts/combined.css')); ?>">
    <link href="<?php echo e(asset('doi/css/themes/theme-dark-custom.css')); ?>" rel="stylesheet"/>
    <?php echo $__env->make('_layouts.structure.styles', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    
    
    <link rel="stylesheet" href="<?php echo e(asset('assets/icons/tabler-icons-2.45.0/webfont/tabler-icons.min.css')); ?>">
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>

    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>

    <?php echo $__env->yieldContent('vendor-styles'); ?>
    <?php echo $__env->yieldContent('page-styles'); ?>
  </head>
  <body data-framework="laravel">
    <div class="page content-tblr">
      <div class="overlay"></div>
      <div  id="content" class="page-wrapper">
        <?php echo $__env->make('_partials.alert-overlay', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php echo $__env->make('_layouts.sections.menu.portal-menu', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <div class="page-body" style="padding-top:55px">
          
          <?php echo $__env->yieldContent('content'); ?>
        </div>
        
       <?php echo $__env->make('_layouts.sections.footer.footer-fluid', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      </div>
    </div>

    <?php echo $__env->yieldContent('modals'); ?>

    <?php echo $__env->yieldContent('offcanvas'); ?>

    <?php echo app('Tighten\Ziggy\BladeRouteGenerator')->generate(); ?>
    <?php echo $__env->make('_layouts.structure.scripts', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <?php echo $__env->yieldContent('vendor-scripts'); ?>

    <?php echo $__env->yieldContent('page-scripts'); ?>
    <?php echo $__env->yieldPushContent('scripts'); ?>
  </body>
</html>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_layouts/portal-header.blade.php ENDPATH**/ ?>