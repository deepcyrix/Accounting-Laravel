<div class="col-12 col-md-4 col-lg mb-3" id="card-widget">
  <a href="<?php echo e($item['url'] ?? $url ?? '#'); ?>" class="card-link card card-sm border-0 p-0">
    <div class="card-body p-2">
      <div class="row align-items-center">
        <div class="col-auto">
          <span class="<?php echo \Illuminate\Support\Arr::toCssClasses(['avatar avatar-xs fs-3', $item['iconbg']]); ?>"><i class="<?php echo \Illuminate\Support\Arr::toCssClasses(['ti', $item['icon']]); ?>"></i></span>
        </div>
        <div class="col ps-1">
          <div class="subheader"><?php echo e($item['header']); ?></div>
          <div class="fw-bold fs-3"><?php echo e($item['content']); ?></div>
          <div class="text-muted fs-5"><?php echo e($item['subheader']); ?></div>
        </div>
      </div>
    </div>
  </a>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/widgets/abstract_widget.blade.php ENDPATH**/ ?>