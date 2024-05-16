<div class="flex flex-col justify-between p-6 bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-md shadow-sm">

    <div class="font-semibold text-sm text-gray-600 dark:text-gray-400"
         title="<?php echo e(__('Last :days days', ['days' => config('queue-monitor.ui.metrics_time_frame') ?? 14])); ?>">
        <?php echo e(__($metric->title)); ?>

    </div>

    <div>

        <div class="mt-2 text-3xl">
            <?php echo e($metric->format($metric->value)); ?>

        </div>

        <?php if($metric->previousValue !== null): ?>

            <div class="mt-2 text-sm font-semibold <?php echo e($metric->hasChanged() ? ($metric->hasIncreased() ? 'text-green-700 dark:text-green-500' : 'text-red-800 dark:text-red-600') : 'text-gray-800 dark:text-gray-600'); ?>">

                <?php if($metric->hasChanged()): ?>
                    <?php if($metric->hasIncreased()): ?>
                        <?php echo app('translator')->get('Up from'); ?>
                    <?php else: ?>
                        <?php echo app('translator')->get('Down from'); ?>
                    <?php endif; ?>
                <?php else: ?>
                    <?php echo app('translator')->get('No change from'); ?>
                <?php endif; ?>

                <?php echo e($metric->format($metric->previousValue)); ?>

            </div>

        <?php endif; ?>

    </div>

</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/vendor/romanzipp/laravel-queue-monitor/views/partials/metrics-card.blade.php ENDPATH**/ ?>