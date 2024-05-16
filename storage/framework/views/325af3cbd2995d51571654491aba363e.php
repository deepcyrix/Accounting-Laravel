<div class="invoice-to px-4">
  <p id="customer-name" class="fw-bold mb-1"><?php echo e($customer?->entry); ?></p>
  <div class="mb-1">
    <?php if($customer?->billingAddress()): ?>
      <span class="me-1">Address:</span>
      <span id="customer-address1" class="fw-semibold">
        <?php echo e($customer?->billingAddress()->line); ?>

      </span>
      <div id="customer-address2" class="fw-semibold" style="">
        <?php echo e($customer?->billingAddress()->city . ', ' . $customer?->billingAddress()->region . ', ' . $customer?->billingAddress()->zip . ' ' . $customer?->billingAddress()->country); ?>

      </div>
    <?php elseif($customer?->primaryAddress()): ?>
    <span class="me-1">Address:</span>
    <span id="customer-address1" class="fw-semibold">
      <?php echo e($customer?->primaryAddress()->line); ?>

    </span>
    <div id="customer-address2" class="fw-semibold" style="">
      <?php echo e($customer?->primaryAddress()->city . ', ' . $customer?->primaryAddress()->region . ', ' . $customer?->primaryAddress()->zip . ' ' . $customer?->primaryAddress()->country); ?>

    </div>
    <?php else: ?>
    <span id="customer-address1" class="fw-semibold">
      
    </span>
    <?php endif; ?>
  </div>
  <?php if($customer?->tin): ?>
  <div class="mb-1">
      <span class="me-1">TIN:</span>
      <span id="customer-tin"><?php echo e($customer?->tin); ?></span>
  </div>
  <?php endif; ?>
  <?php if($customer?->email): ?>
  <div class="mb-1">
      <span class="me-1">Email:</span>
      <span id="customer-email"><?php echo e($customer?->email); ?></span>
  </div>
  <?php endif; ?>
  <?php if($customer?->contact_num): ?>
  <div class="mb-1">
      <span class="me-1">Contact:</span>
      <span id="customer-contact"><?php echo e($customer?->contact_num); ?></span>
  </div>
  <?php endif; ?>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_partials/displays/customer-info.blade.php ENDPATH**/ ?>