<?php $__env->startSection('title', 'Account Profile'); ?>

<?php $__env->startSection('page-styles'); ?>
<style>
  .alert-container .alert{
    width: 448px;
    margin-bottom: 0px;
  }
</style>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('header-actions'); ?>
<div class="col-auto ms-auto">
  <div class="alert-container d-flex justify-content-end p-0" id="alert-con">
    <?php echo $__env->make('_partials.error-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('_partials.warning-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('_partials.danger-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('_partials.info-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  </div>
</div>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>

  <div class="container-fluid">
    <div class="card">
      <div class="row g-0">
        <div class="col-3 d-md-block border-end">
          <?php echo $__env->make('account.partials.settings-sidemenu', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
        <div class="col">
          <form id="feedback-form" class="d-flex flex-column" method="POST" action="<?php echo e(route('account.feedback.store')); ?>">
            <?php echo method_field('POST'); ?>
            <?php echo csrf_field(); ?>
            <div class="card-body">
              <h2 class="mt-1" data-cy="title">Give Feedback</h2>
              <div class="d-none" id="feedback-exists">
                <h3 class="text-green font-weight-bold bg">Feedback is on update mode </h3>
                <p class="btn btn-primary" id="feedback-create" data-cy="entity-update-btn">Create New Feedback</p>
              </div>
              <div class="my-3">
                <label class="form-label">Current Platform</label>
                <input type="hidden" name="platform" value="<?php echo e($platform->id); ?>">
                <input type="text" value="<?php echo e($platform->name); ?>" readonly class="form-control">
              </div>
              <label class="form-label required">What do you feel when using our platform?</label>
              <div class="form-selectgroup">
                <label class="form-selectgroup-item">
                  <input type="radio" name="rating" value="<?php echo e(App\Models\Feedback::CRAZY); ?>" data-cy="rating" class="form-selectgroup-input" checked>
                  <span class="form-selectgroup-label">
                    <i class="ti ti-mood-crazy-happy" style="font-size: 2.5rem"></i>
                    <div>Crazy</div>
                  </span>
                </label>
                <label class="form-selectgroup-item">
                  <input type="radio" name="rating" value="<?php echo e(App\Models\Feedback::HAPPY); ?>" data-cy="rating" class="form-selectgroup-input">
                  <span class="form-selectgroup-label">
                    <i class="ti ti-mood-happy" style="font-size: 2.5rem"></i>
                    <div>Happy</div>
                  </span>
                </label>
                <label class="form-selectgroup-item">
                  <input type="radio" name="rating" value="<?php echo e(App\Models\Feedback::EMPTY); ?>" data-cy="rating" class="form-selectgroup-input">
                  <span class="form-selectgroup-label">
                    <i class="ti ti-mood-empty" style="font-size: 2.5rem"></i>
                    <div>Empty</div>
                  </span>
                </label>
                <label class="form-selectgroup-item">
                  <input type="radio" name="rating" value="<?php echo e(App\Models\Feedback::SAD); ?>" data-cy="rating" class="form-selectgroup-input">
                  <span class="form-selectgroup-label">
                    <i class="ti ti-mood-sad" style="font-size: 2.5rem"></i>
                    <div>Sad</div>
                  </span>
                </label>
                <label class="form-selectgroup-item">
                  <input type="radio" name="rating" value="<?php echo e(App\Models\Feedback::ANGRY); ?>" data-cy="rating" class="form-selectgroup-input">
                  <span class="form-selectgroup-label">
                    <i class="ti ti-mood-angry" style="font-size: 2.5rem"></i>
                    <div>Angry</div>
                  </span>
                </label>
              </div>
              <div class="my-3">
                <label class="form-label required">What are the main reason for your rating?</label>
                <textarea class="form-control" name="reason" data-bs-toggle="autosize" placeholder="Type something…" data-cy="reason"></textarea>
              </div>
              <div class="valid-feedback">
                Looks good!
              </div>
              <div class="invalid-feedback" data-cy="reason-error">
                Please enter reason
              </div>
              <div class="btn-list justify-content-end">
                <button type="submit" class="btn btn-primary" data-cy="submit">
                  Submit
                </button>
              </div>
            </div>
          </form>
          <?php if($feedbacks): ?>
          <div class="card-body">
            <h2>Previous Feedbacks</h2>
            <div class="table-responsive">
              <table class="table table-vcenter">
                <thead>
                  <th scope="col">Emotion</th>
                  <th scope="col">Reason</th>
                  <th scope="col">Created At</th>
                  <th scope="col">Actions</th>
                </thead>
                <tbody>
                  <?php $__currentLoopData = $feedbacks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feedback): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <tr>
                    <td>
                      <?php switch($feedback->rating):
                        case (App\Models\Feedback::HAPPY): ?>
                          <i class="ti ti-mood-happy text-muted " style="font-size: 2rem"></i>
                          <?php break; ?>
                        <?php case (App\Models\Feedback::SAD): ?>
                          <i class="ti ti-mood-sad text-muted " style="font-size: 2rem"></i>
                          <?php break; ?>
                        <?php case (App\Models\Feedback::EMPTY): ?>
                          <i class="ti ti-mood-empty text-muted " style="font-size: 2rem"></i>
                          <?php break; ?>
                        <?php case (App\Models\Feedback::CRAZY): ?>
                          <i class="ti ti-mood-crazy-happy text-muted " style="font-size: 2rem"></i>
                          <?php break; ?>
                        <?php case (App\Models\Feedback::ANGRY): ?>
                          <i class="ti ti-mood-angry text-muted " style="font-size: 2rem"></i>
                          <?php break; ?>
                        <?php default: ?>
                      <?php endswitch; ?>
                    </td>
                    <td><?php echo e($feedback->reason); ?></td>
                    <td><?php echo e($feedback->created_at->diffForHumans()); ?></td>
                    <td>
                      <a data-rating="<?php echo e($feedback->rating); ?>" class="feedback-edit cursor-pointer text-decoration-none" data-reason="<?php echo e($feedback->reason); ?>" data-id="<?php echo e($feedback->id); ?>">
                        <i class="ti ti-edit"></i>
                      </a>
                    </td>
                  </tr>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
              </table>
            </div>
          </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>
<?php echo $__env->make('_partials.validation-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<script>
  $('.feedback-edit').on('click', function() {
    var id = $(this).data('id');
    var reason = $(this).data('reason');
    var rating = $(this).data('rating');
    $('#feedback-exists').attr('class', 'd-flex justify-content-between align-items-center')

    $('#feedback-form').attr('action', route('account.feedback.update', id));
    $('input[name=_method]').val('PUT');

    $("[name='reason']")
      .val(reason)
    $(`[name='rating'][value=${rating}]`)
      .prop('checked', true)

    $("button[type='submit']")
      .text('Update')

    let alert = document.getElementById("alert-success")
    alert.classList.remove("d-none");
    document.getElementById("success-msg").innerHTML = "Feedback is now on update mode."
    setTimeout(function() {
      alert.classList.add('fade-out');
    }, 1100);
  })

  $('#feedback-create').on('click', function() {
    $('#feedback-exists').attr('class', 'd-none')
    $('#feedback-form').attr('action', route('account.feedback.store'));
    $('input[name=_method]').val('POST');

    $("[name='reason']")
      .val("")
    $(`[name='rating'][value=1]`).prop('checked', true)

    $("button[type='submit']")
      .attr('disabled', false)
      .text('Submit')

    let alert = document.getElementById("alert-success")
    alert.classList.remove("d-none");
    alert.classList.remove("fade-out");
    document.getElementById("success-msg").innerHTML = "Feedback is now on create mode."
    setTimeout(function() {
      alert.classList.add('fade-out');
    }, 1100);
  })
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.' . userside(), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/account/feedback.blade.php ENDPATH**/ ?>