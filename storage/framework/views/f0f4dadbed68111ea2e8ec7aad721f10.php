<?php $__env->startSection('content'); ?>
<main class="page-content">

    <div class="page" id="page-categories">
      <div class="card">
        <div class="card-header">
          <h3>Category Management</h3>
          <div class="header-actions">
            <input type="text" class="input input-sm" id="catSearch" placeholder="Search categories..."/>
            <button class="btn btn-primary btn-sm" onclick="openCatModal()">+ Add Category</button>
          </div>
        </div>
        <div class="table-wrap">
          <table class="table">
            <thead>
                <tr>
                    <th>Category Name</th>
                    <th>Description</th>
                    <th>Color Code</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="catTbody"></tbody>
          </table>
        </div>
      </div>
    </div>

</main>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script src="<?php echo e(asset('assets/js/categories.js')); ?>?v=<?php echo e(time()); ?>"></script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\mobipos\resources\views\categories\index.blade.php ENDPATH**/ ?>