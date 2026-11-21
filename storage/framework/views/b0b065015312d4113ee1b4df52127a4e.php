<?php $__env->startSection('content'); ?>
<main class="page-content">

<!-- CUSTOMERS -->
    <div class="page" id="page-customers">
      <div class="card">
        <div class="card-header">
          <h3>Customers</h3>
          <div class="header-actions">
            <input type="text" class="input input-sm" id="custSearch" placeholder="Search customers..."/>
            <button class="btn btn-primary btn-sm" onclick="openCustModal()">+ Add Customer</button>
          </div>
        </div>
        <div class="table-wrap">
          <table class="table">
            <thead><tr><th>Name</th><th>Phone</th><th>CNIC Number</th><th>Address</th><th>CNIC Scans</th><th>Balance</th><th>Actions</th></tr></thead>
            <tbody id="custTbody"></tbody>
          </table>
        </div>
      </div>
    </div>

</main>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script src="<?php echo e(asset('assets/js/customers.js')); ?>?v=<?php echo e(time()); ?>"></script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\mobipos\resources\views\customers\index.blade.php ENDPATH**/ ?>