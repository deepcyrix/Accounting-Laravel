<div class="modal modal-blur fade" id="modal-repeater-delete" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
        <div class="modal-content">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="modal-status bg-danger"></div>
        <div class="modal-body text-center py-4">
            
            <!-- Download SVG icon from http://tabler-icons.io/i/alert-triangle -->
            <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-danger icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 9v2m0 4v.01" /><path d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75" /></svg>
            <h3>Are you sure to delete this item?</h3>
            <?php if(isset($msg)): ?>
            <div class="text-muted"><?php echo e($msg); ?></div>
            <?php else: ?>
            <div class="text-muted">This can never be undone..</div>
            
            <?php endif; ?>
        </div>
        <div class="modal-footer">
            <div class="w-100">
            <div class="row">
                <div class="col"><a href="#" class="btn w-100" data-bs-dismiss="modal">
                    No, cancel!
                </a></div>
                <div class="col"><a href="#" id="repeater-delete" class="btn btn-danger w-100" data-bs-dismiss="modal">
                    Yes!
                </a></div>
            </div>
            </div>
        </div>
        </div>
    </div>
</div><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_partials/modals/repeater-delete.blade.php ENDPATH**/ ?>