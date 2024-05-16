<table class="w-full rounded-md whitespace-no-wrap rounded-md border dark:border-gray-600 border-separate border-spacing-0">

    <thead class="rounded-t-md">

        <tr>
            <th class="px-4 py-3 font-medium text-left text-xs text-gray-600 dark:text-gray-400 uppercase border-b border-gray-200 dark:border-gray-600"><?php echo app('translator')->get('Status'); ?></th>
            <th class="px-4 py-3 font-medium text-left text-xs text-gray-600 dark:text-gray-400 uppercase border-b border-gray-200 dark:border-gray-600"><?php echo app('translator')->get('Job'); ?></th>
            <th class="px-4 py-3 font-medium text-left text-xs text-gray-600 dark:text-gray-400 uppercase border-b border-gray-200 dark:border-gray-600"><?php echo app('translator')->get('Details'); ?></th>

            <?php if(config('queue-monitor.ui.show_custom_data')): ?>
                <th class="px-4 py-3 font-medium text-left text-xs text-gray-600 dark:text-gray-400 uppercase border-b border-gray-200 dark:border-gray-600"><?php echo app('translator')->get('Custom Data'); ?></th>
            <?php endif; ?>

            <th class="px-4 py-3 font-medium text-left text-xs text-gray-600 dark:text-gray-400 uppercase border-b border-gray-200 dark:border-gray-600"><?php echo app('translator')->get('Progress'); ?></th>
            <th class="px-4 py-3 font-medium text-left text-xs text-gray-600 dark:text-gray-400 uppercase border-b border-gray-200 dark:border-gray-600"><?php echo app('translator')->get('Duration'); ?></th>
            <th class="px-4 py-3 font-medium text-left text-xs text-gray-600 dark:text-gray-400 uppercase border-b border-gray-200 dark:border-gray-600"><?php echo app('translator')->get('Started'); ?></th>
            <th class="px-4 py-3 font-medium text-left text-xs text-gray-600 dark:text-gray-400 uppercase border-b border-gray-200 dark:border-gray-600"><?php echo app('translator')->get('Error'); ?></th>

            <?php if(config('queue-monitor.ui.allow_deletion') || config('queue-monitor.ui.allow_retry')): ?>
                <th class="px-4 py-3 font-medium text-left text-xs text-gray-600 dark:text-gray-400 uppercase border-b border-gray-200 dark:border-gray-600"></th>
            <?php endif; ?>
        </tr>

    </thead>

    <tbody class="bg-gray-50 dark:bg-gray-700">

        <?php $__empty_1 = true; $__currentLoopData = $jobs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $job): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

            <tr class="font-sm leading-relaxed">

                <td class="p-4 text-gray-800 dark:text-gray-300 text-sm leading-5 border-b border-gray-200 dark:border-gray-600">
                    <?php echo $__env->make('queue-monitor::partials.job-status', ['status' => $job->status], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </td>

                <td class="p-4 text-gray-800 dark:text-gray-300 text-sm leading-5 font-medium border-b border-gray-200 dark:border-gray-600">

                    <?php echo e($job->getBaseName()); ?>


                    <span class="ml-1 text-xs text-gray-600 dark:text-gray-400">
                                #<?php echo e($job->job_id); ?>

                            </span>

                </td>

                <td class="p-4 text-gray-800 dark:text-gray-300 text-sm leading-5 border-b border-gray-200 dark:border-gray-600">

                    <div class="text-xs">
                        <span class="text-gray-600 dark:text-gray-400 font-medium"><?php echo app('translator')->get('Queue'); ?>:</span>
                        <span class="font-semibold"><?php echo e($job->queue); ?></span>
                    </div>

                    <div class="text-xs">
                        <span class="text-gray-600 dark:text-gray-400 font-medium"><?php echo app('translator')->get('Attempt'); ?>:</span>
                        <span class="font-semibold"><?php echo e($job->attempt); ?></span>
                    </div>

                    <?php if($job->retried): ?>
                        <div class="text-xs py-2">
                            <span class="bg-gray-300 font-medium p-1 rounded"><?php echo app('translator')->get('Retried'); ?></span>
                        </div>
                    <?php endif; ?>
                </td>

                <?php if(config('queue-monitor.ui.show_custom_data')): ?>

                    <td class="p-4 text-gray-800 dark:text-gray-300 text-sm leading-5 border-b border-gray-200 dark:border-gray-600">
                        <textarea rows="4"
                                  class="w-64 text-xs p-1 border rounded"
                                  readonly><?php echo e(json_encode($job->getData(), JSON_PRETTY_PRINT)); ?>

                        </textarea>
                    </td>

                <?php endif; ?>

                <td class="p-4 text-gray-800 dark:text-gray-300 text-sm leading-5 border-b border-gray-200 dark:border-gray-600">

                    <?php if($job->progress !== null): ?>

                        <div class="w-32">

                            <div class="flex items-stretch h-3 rounded-full bg-gray-300 overflow-hidden">
                                <div class="h-full bg-green-500" style="width: <?php echo e($job->progress); ?>%"></div>
                            </div>

                            <div class="flex justify-center mt-1 text-xs text-gray-800 dark:text-gray-300 font-semibold">
                                <?php echo e($job->progress); ?>%
                            </div>

                        </div>

                    <?php else: ?>
                        -
                    <?php endif; ?>

                </td>

                <td class="p-4 text-gray-800 dark:text-gray-300 text-sm leading-5 border-b border-gray-200 dark:border-gray-600">
                    <?php echo e($job->getElapsedInterval()->format('%H:%I:%S')); ?>

                </td>

                <td class="p-4 text-gray-800 dark:text-gray-300 text-sm leading-5 border-b border-gray-200 dark:border-gray-600">
                    <?php echo e($job->started_at?->diffForHumans()); ?>

                </td>

                <td class="p-4 text-gray-800 dark:text-gray-300 text-sm leading-5 border-b border-gray-200 dark:border-gray-600">

                    <?php if($job->status != \romanzipp\QueueMonitor\Enums\MonitorStatus::SUCCEEDED && $job->exception_message !== null): ?>

                        <textarea rows="4" class="w-64 text-xs p-1 border rounded" readonly><?php echo e($job->exception_message); ?></textarea>

                    <?php else: ?>
                        -
                    <?php endif; ?>

                </td>

                <?php if(config('queue-monitor.ui.allow_deletion') || config('queue-monitor.ui.allow_retry')): ?>

                    <td class="p-4 eading-5 border-b border-gray-200 dark:border-gray-600">
                        <?php if(config('queue-monitor.ui.allow_retry') && $job->canBeRetried()): ?>
                            <form action="<?php echo e(route('queue-monitor::retry', [$job])); ?>" method="post">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('patch'); ?>
                                <button class="px-3 py-2 bg-blue-200 dark:hover:bg-blue-200  text-xs font-medium rounded transition-colors duration-150">
                                    <?php echo app('translator')->get('Retry'); ?>
                                </button>
                            </form>
                        <?php endif; ?>
                        <?php if(config('queue-monitor.ui.allow_deletion')): ?>
                            <form action="<?php echo e(route('queue-monitor::destroy', [$job])); ?>" method="post">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('delete'); ?>
                                <button class="px-3 py-2 bg-transparent hover:bg-red-100 dark:hover:bg-red-800 text-red-800 dark:text-red-500 dark:hover:text-red-200 text-xs font-medium rounded transition-colors duration-150">
                                    <?php echo app('translator')->get('Delete'); ?>
                                </button>
                            </form>
                        <?php endif; ?>
                    </td>

                <?php endif; ?>

            </tr>

        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

            <tr>
                <td colspan="100" class="">
                    <div class="my-6">
                        <div class="text-center">
                            <div class="text-gray-500 text-lg">
                                <?php echo app('translator')->get('No Jobs'); ?>
                            </div>
                        </div>
                    </div>
                </td>
            </tr>

        <?php endif; ?>

    </tbody>

    <tfoot class="bg-white dark:bg-transparent">

        <tr>
            <td colspan="100" class="px-2 py-4">
                <div class="flex justify-between">
                    <div class="pl-2 text-sm text-gray-600 dark:text-gray-400">
                        <?php echo app('translator')->get('Showing'); ?>
                        <?php if($jobs->total() > 0): ?>
                            <span class="font-medium"><?php echo e($jobs->firstItem()); ?></span> <?php echo app('translator')->get('to'); ?>
                            <span class="font-medium"><?php echo e($jobs->lastItem()); ?></span> <?php echo app('translator')->get('of'); ?>
                        <?php endif; ?>
                        <span class="font-medium"><?php echo e($jobs->total()); ?></span> <?php echo app('translator')->choice('result|results', $jobs->total()); ?>
                    </div>

                    <div>
                        <a class="py-2 px-4 mx-1 text-xs font-medium <?php if(!$jobs->onFirstPage()): ?> bg-gray-200 hover:bg-gray-300 cursor-pointer <?php else: ?> text-gray-600 bg-gray-100 cursor-not-allowed <?php endif; ?> rounded"
                           <?php if(!$jobs->onFirstPage()): ?> href="<?php echo e($jobs->previousPageUrl()); ?>" <?php endif; ?>>
                            <?php echo app('translator')->get('Previous'); ?>
                        </a>
                        <a class="py-2 px-4 mx-1 text-xs font-medium <?php if($jobs->hasMorePages()): ?> bg-gray-200 hover:bg-gray-300 cursor-pointer <?php else: ?> text-gray-600 bg-gray-100 cursor-not-allowed <?php endif; ?> rounded"
                           <?php if($jobs->hasMorePages()): ?> href="<?php echo e($jobs->url($jobs->currentPage() + 1)); ?>" <?php endif; ?>>
                            <?php echo app('translator')->get('Next'); ?>
                        </a>
                    </div>
                </div>
            </td>
        </tr>

    </tfoot>

</table>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/vendor/romanzipp/laravel-queue-monitor/views/partials/table.blade.php ENDPATH**/ ?>