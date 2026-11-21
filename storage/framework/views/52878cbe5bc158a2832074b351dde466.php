<?php $__env->startSection('content'); ?>
<div class="content-header">
  <div class="header-left">
    <h2 class="page-title">Edit Staff</h2>
    <p class="page-subtitle">Update staff member details and privileges</p>
  </div>
  <div class="header-right">
      <a href="<?php echo e(route('shop.staff.index')); ?>" class="btn btn-outline">Back to List</a>
  </div>
</div>

<div class="content-body" style="display: flex; justify-content: center; padding-top: 20px;">
    <div class="card" style="width: 100%; max-width: 800px;">
        <div class="card-header">
            <h3>Staff Details</h3>
        </div>
        
        <form action="<?php echo e(route('shop.staff.update', $staff->id)); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <div class="card-body" style="padding: 24px;">
                <?php if($errors->any()): ?>
                    <div style="padding:12px; margin-bottom:20px; border-radius:8px; background:var(--danger-light); color:var(--danger); font-size:14px;">
                        <ul style="margin:0; padding-left:20px;">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                    <div>
                        <label class="form-label" for="name">Name</label>
                        <input type="text" id="name" name="name" class="form-control" value="<?php echo e(old('name', $staff->name)); ?>" required>
                    </div>
                    <div>
                        <label class="form-label" for="email">Email Address</label>
                        <input type="email" id="email" name="email" class="form-control" value="<?php echo e(old('email', $staff->email)); ?>" required>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                    <div>
                        <label class="form-label" for="staff_type">Staff Type / Role</label>
                        <input type="text" id="staff_type" name="staff_type" class="form-control" value="<?php echo e(old('staff_type', $staff->staff_type)); ?>" required>
                    </div>
                    <div>
                        <label class="form-label" for="status">Account Status</label>
                        <select id="status" name="status" class="form-control" required>
                            <option value="active" <?php echo e(old('status', $staff->status) == 'active' ? 'selected' : ''); ?>>Active</option>
                            <option value="inactive" <?php echo e(old('status', $staff->status) == 'inactive' ? 'selected' : ''); ?>>Inactive</option>
                        </select>
                    </div>
                </div>
                
                <div style="margin-bottom: 20px;">
                    <label class="form-label">Current OTP</label>
                    <input type="text" class="form-control" value="<?php echo e($staff->otp); ?>" disabled style="background: var(--bg-color); cursor: not-allowed;">
                    <small style="color: var(--text-muted); margin-top: 6px; display: block;">This OTP is used by the staff to login.</small>
                </div>

                <hr style="border: 0; border-top: 1px solid var(--border-color); margin: 30px 0;">

                <h4 style="margin-bottom: 16px; font-size: 16px; font-weight: 600;">Assign Privileges</h4>
                <p style="font-size: 14px; color: var(--text-muted); margin-bottom: 20px;">Select the sections this staff member is allowed to access.</p>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <?php $__currentLoopData = $privileges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $privilege): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <label style="display: flex; align-items: center; gap: 10px; padding: 12px; border: 1px solid var(--border-color); border-radius: 8px; cursor: pointer; transition: all 0.2s ease; <?php if(in_array($privilege->id, old('privileges', $staffPrivileges))): ?> background-color: var(--primary-light); border-color: var(--primary); <?php endif; ?>">
                        <input type="checkbox" name="privileges[]" value="<?php echo e($privilege->id); ?>" style="width: 18px; height: 18px;" 
                            <?php echo e(in_array($privilege->id, old('privileges', $staffPrivileges)) ? 'checked' : ''); ?>>
                        <div style="display: flex; flex-direction: column;">
                            <span style="font-weight: 500; font-size: 14px;"><?php echo e($privilege->label); ?></span>
                            <span style="font-size: 12px; color: var(--text-muted);">Route: <?php echo e($privilege->route_name); ?></span>
                        </div>
                    </label>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            <div class="card-footer" style="padding: 20px 24px; text-align: right; background: var(--bg-color); border-bottom-left-radius: 12px; border-bottom-right-radius: 12px;">
                <button type="button" class="btn btn-outline" style="margin-right: 12px;" onclick="window.location.href='<?php echo e(route('shop.staff.index')); ?>'">Cancel</button>
                <button type="submit" class="btn btn-primary" style="padding: 10px 24px;">Save Changes</button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\mobipos\resources\views\shop\staff\edit.blade.php ENDPATH**/ ?>