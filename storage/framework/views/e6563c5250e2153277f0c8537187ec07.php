<p>Hi <?php echo e($details['full_name']); ?>,</p>
<br>
<p>
    A new cash entry awaits your approval.
</p>

<p>
    <a href="<?php echo e(route('portal.cash-advances.show',$details['code'])); ?>">
        Click here to</a> to view the query and response
</p><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/emails/submitted-ca.blade.php ENDPATH**/ ?>