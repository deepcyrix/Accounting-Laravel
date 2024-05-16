<table>
  <thead>
  <tr>
      <th>Code</th>
      <th>Company</th>
      <th>First Name</th>
      <th>Middle Name</th>
      <th>Last Name</th>
      <th>Email</th>
      <th>Contact Num</th>
      <th>TIN</th>
      <th>Address ID</th>
      <th>Address Type</th>
      <th>Line 1</th>
      <th>Line 2</th>
      <th>City</th>
      <th>Region</th>
      <th>Country</th>
      <th>Zip</th>
      <th>Set As Default Address(yes or no)</th>
      <th>Organization</th>
  </tr>
  </thead>
  <tbody>
  <?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php if($row->addresses()->count() !== 0): ?>
      <?php $__currentLoopData = $row->addresses()->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $address): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
        <tr>
          <td><?php echo e(obfuscate($row->code) ?? null); ?></td>
          <td><?php echo e($row->company_name ?? null); ?></td>
          <td><?php echo e($row->first_name ?? null); ?></td>
          <td><?php echo e($row->middle_name ?? null); ?></td>
          <td><?php echo e($row->last_name); ?></td>
          <td><?php echo e($row->email ?? null); ?></td>
          <td><?php echo e($row->contact_num ?? null); ?></td>
          <td><?php echo e($row->tin); ?></td>
          <td><?php echo e(obfuscate($address->id) ?? null); ?></td>
          <td><?php echo e($address->type ?? null); ?></td>
          <td><?php echo e($address->line ?? null); ?></td>
          <td><?php echo e($address->line2 ?? null); ?></td>
          <td><?php echo e($address->city ?? null); ?></td>
          <td><?php echo e($address->region ?? null); ?></td>
          <td><?php echo e($address->country ?? null); ?></td>
          <td><?php echo e($address->zip ?? null); ?></td>
          <td><?php echo e($address->is_active == 1 ? 'yes' : 'no'); ?></td>
          <td><?php echo e($row->organization->name ?? null); ?></td>
        </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php else: ?>
      <tr>
        <td><?php echo e(obfuscate($row->code) ?? null); ?></td>
        <td><?php echo e($row->company_name ?? null); ?></td>
        <td><?php echo e($row->first_name ?? null); ?></td>
        <td><?php echo e($row->middle_name ?? null); ?></td>
        <td><?php echo e($row->last_name); ?></td>
        <td><?php echo e($row->email ?? null); ?></td>
        <td><?php echo e($row->contact_num ?? null); ?></td>
        <td><?php echo e($row->tin); ?></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td><?php echo e($row->organization->name ?? null); ?></td>
      </tr>
    <?php endif; ?>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </tbody>
</table><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/exports/masterlist/customers.blade.php ENDPATH**/ ?>