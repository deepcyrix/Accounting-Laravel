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
    <?php echo $__env->make('_layouts.sections.branding.ico', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('_layouts.sections.branding.title', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <!-- CSS files -->
    <link rel="stylesheet" href="<?php echo e(asset('doi/css/core/doi.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('doi/css/core/tabler-doi.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/demo.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('doi/css/styles/layouts/combined.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('doi/css/styles/layouts/prime.css')); ?>">
    <link href="<?php echo e(asset('doi/css/themes/theme-dark-custom.css')); ?>" rel="stylesheet"/>
    <link rel="stylesheet" href="<?php echo e(asset('doi/css/styles/interface/components/modals.css')); ?>">
    <?php echo $__env->make('_layouts.structure.styles', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <link rel="stylesheet" href="<?php echo e(asset('assets/icons/tabler-icons-2.45.0/webfont/tabler-icons.min.css')); ?>">
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>

    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>

    <?php echo $__env->yieldContent('vendor-styles'); ?>
    <?php echo $__env->yieldPushContent('styles'); ?>
    <?php echo $__env->yieldContent('page-styles'); ?>
    <style >
      .input-right-radius{
        border-radius: 0px 4px 4px 0px !important;
      }
      .was-validated .form-select:invalid + .select2-container--default .select2-selection--single{
        border: 1px solid red !important;
      }
      .was-validated .form-select:valid + .select2-container--default .select2-selection--single{
        border: 1px solid #2fb344 !important;
      }
      /* custom toast */
      .alert-container{
        padding: 0px 2em;
        width: 100%;
        display: flex;
        justify-content: end;
        align-items: end;
        flex-direction: column;
      }
      .toast{
        background:
      }
      select{
        height: 36px;
      }
      .select2-container--classic .select2-selection--single,
      .select2-container--default .select2-selection--single{
        min-height: 36px;
      }
      .disabled-tbl-action{
        text-decoration: none !important;
        /* color: #9ea3aa; */
        color: #b4b7ba;
      }
      .disabled-tbl-action:hover{
        text-decoration: none !important;
        /* color: #9ea3aa; */
        color: #b4b7ba;
      }
      .text-hover:hover{
        color: #D53839;
      }
    </style>

  </head>
  <body data-framework="laravel">
    <div class="page content-tblr">
      <div class="overlay"></div>
      <div id="content" class="page-wrapper">
        <?php echo $__env->make('_partials.alert-overlay', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <?php echo $__env->make('_layouts.sections.menu.portal-menu', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <?php if(!empty($breadcrumbs)): ?>
          <?php echo $__env->make('_layouts.sections.breadcrumb.arrow', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php else: ?>
          <?php echo $__env->make('_layouts.sections.page-title.container-fluid-header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endif; ?>
        <div class="page-body">
          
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
    <?php echo $__env->yieldPushContent('scripts'); ?>
    <?php echo $__env->yieldContent('page-scripts'); ?>
    <?php echo $__env->yieldPushContent('scripts'); ?>
  </body>
</html>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_layouts/portal.blade.php ENDPATH**/ ?>