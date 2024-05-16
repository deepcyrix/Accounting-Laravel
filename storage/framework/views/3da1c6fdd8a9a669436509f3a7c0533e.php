<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php if(config('queue-monitor.ui.refresh_interval')): ?>
        <meta http-equiv="refresh" content="<?php echo e(config('queue-monitor.ui.refresh_interval')); ?>">
    <?php endif; ?>
    <title><?php echo app('translator')->get('Queue Monitor'); ?></title>
    <link href="<?php echo e(asset('vendor/queue-monitor/app.css')); ?>" rel="stylesheet">
</head>

<body class="font-sans pb-64 bg-white dark:bg-gray-800 dark:text-white">

    <nav class="flex items-center py-4 border-b border-gray-100 dark:border-gray-600">
        <h1 class="px-4 w-full font-semibold text-lg">
            <?php echo app('translator')->get('Queue Monitor'); ?>
        </h1>
        <div class="w-[24rem] px-4 text-sm text-gray-700 font-light">
            Statistics
        </div>
    </nav>

    <main class="flex">

        <article class="w-full p-4">
            <h2 class="mb-4 text-gray-800 text-sm font-medium">
                <?php echo app('translator')->get('Filter'); ?>
            </h2>

            <?php echo $__env->make('queue-monitor::partials.filter', [
                'filters' => $filters,
            ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

            <h2 class="mb-4 text-gray-800 text-sm font-medium">
                <?php echo app('translator')->get('Jobs'); ?>
            </h2>

            <?php echo $__env->make('queue-monitor::partials.table', [
                'jobs' => $jobs,
            ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

            <?php if(config('queue-monitor.ui.allow_purge')): ?>
                <div class="mt-12">
                    <form action="<?php echo e(route('queue-monitor::purge')); ?>" method="post">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('delete'); ?>
                        <button class="py-2 px-4 bg-red-50 dark:bg-red-200 hover:dark:bg-red-300 hover:bg-red-100 text-red-800 text-xs font-medium rounded-md transition-colors duration-150">
                            <?php echo app('translator')->get('Delete all entries'); ?>
                        </button>
                    </form>
                </div>
            <?php endif; ?>
        </article>

        <aside class="flex flex-col gap-4 w-[24rem] p-4">
            <?php $__currentLoopData = $metrics->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $metric): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php echo $__env->make('queue-monitor::partials.metrics-card', [
                    'metric' => $metric,
                ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </aside>

    </main>

</body>

</html>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/vendor/romanzipp/laravel-queue-monitor/views/jobs.blade.php ENDPATH**/ ?>