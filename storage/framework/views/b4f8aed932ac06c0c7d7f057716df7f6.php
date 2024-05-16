<?php if($entry->payment_request_id == null): ?>
  <div class="card border-0 mb-3">
    <div class="card-body row m-1">
      <label class="form-label">Create Payment Request</label>
      <form id="create-prf-form" action="<?php echo e(route($side .'.payment-requests.create')); ?>" method="GET">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="caid" value="<?php echo e($cipher); ?>" readonly>
        <input type="hidden" name="model_type" value="<?php echo e(isset($model_type) ? $model_type : ''); ?>" readonly>
        <div class="d-grid gap-2">
          <button type="submit" id="create-prf-btn" class="btn btn-primary mb-1"><i class="ti ti-plus icon"></i>New</button>
        </div>
      </form>
      
    </div>
  </div>
<?php endif; ?>

<?php $__env->startPush('scripts'); ?>
<script>
  $("#prf-select").select2({
    placeholder: "Select Payment Request",
    dropdownAutoWidth: true,
    width: '100%'
  });
</script>
<script>
  $(document).ready(function () {
      $.ajax({
          url: route('portal.payment-requests.fetch'),
          type: 'GET',
          dataType: 'json',
          success: function (data) {
            var select = $('#prf-select');
            select.empty();
            select.append('<option value="" disabled selected>--Select--</option>');
            $.each(data, function (key, prf) {
              select.append('<option value="' + prf.id + '">' + prf.code + ': ' + prf.purpose + '</option>');
            });
          },
          error: function (xhr, status, error) {
              console.error(xhr.responseText);
          }
      });
  });
</script>
<?php $__env->stopPush(); ?>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_partials/forms/prf-create.blade.php ENDPATH**/ ?>