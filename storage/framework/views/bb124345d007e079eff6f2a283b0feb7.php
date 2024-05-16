<!-- resources/views/artisan/index.blade.php -->



<?php $__env->startSection('title', 'Artisan Commands'); ?>

<?php $__env->startSection('content'); ?>
<div class="container mt-2">

    <!-- Output Display -->
    <div class="mt-0" id="output">
      <?php if(isset($output)): ?>
      <h2>Output:</h2>
      <pre><?php echo e($output); ?></pre>
      <?php endif; ?>
  </div>

    <!-- Grid layout for commands -->
    <div class="row row-cols-1 row-cols-md-3 g-2">
        <?php $__currentLoopData = $commands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $command): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title"><?php echo e($command); ?></h5>
                    <button class="btn btn-primary execute-command" data-command="<?php echo e($command); ?>">Execute</button>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <!-- Confirmation Modal -->
    <div class="modal fade" id="confirmationModal" tabindex="-1" aria-labelledby="confirmationModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmationModalLabel">Confirmation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to execute <strong><span id="modal-command"></span></strong>?
                    <input type="text" class="form-control mt-3" id="parameter" placeholder="Enter parameter">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="confirm">Confirm</button>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>
<script>
    $(document).ready(function() {
        $('.execute-command').click(function() {
            var command = $(this).data('command');
            var hasParameter = command.includes(':');

            if (hasParameter) {
                $('#confirmationModal').modal('show');
                $('#modal-command').text(command);

                $('#confirm').click(function() {
                    var parameter = $('#parameter').val().trim(); // Trim whitespace
                    $('#confirmationModal').modal('hide');
                    executeCommand(command, parameter);
                });
            } else {
                executeCommand(command);
            }
        });

        function executeCommand(command, parameter = null) {
            // Get CSRF token
            var csrfToken = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "<?php echo e(route('core.artisan-commands.execute')); ?>",
                method: 'POST',
                data: {
                    _token: csrfToken,
                    command: command,
                    parameter: parameter
                },
                success: function(response) {
                  let alert = document.getElementById("alert-success");
                  alert.classList.remove("d-none", "fade-out");
                  document.getElementById("success-msg").innerHTML = 'Command executed successfully!'
                  setTimeout(function() {
                    alert.classList.add('fade-out');
                  }, 1100);
                  $('#output').html('<h2>Output:</h2><pre>' + response + '</pre>');
                },
                error: function(xhr, status, error) {
                    flashAlert(xhr.responseText, 'Error');
                }
            });
        }
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.deep', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/system/artisans.blade.php ENDPATH**/ ?>