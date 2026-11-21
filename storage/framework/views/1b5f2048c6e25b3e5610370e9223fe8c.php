<?php $__env->startSection('content'); ?>
<main class="page-content">

<!-- PRODUCTS -->
    <div class="page" id="page-products">
      <div class="card">
        <div class="card-header">
          <h3>Product Inventory</h3>
          <div class="header-actions">
            <div class="prod-search-wrap" style="display:flex;align-items:center;gap:4px;position:relative;">
              <input type="text" class="input input-sm" id="prodSearch" placeholder="Search products (Code)..." oninput="renderProducts()"/>
              <button type="button" class="input input-sm" id="prodSearchByBtn" onclick="toggleProdSearchBy(event)" style="cursor:pointer;white-space:nowrap;">Search By &#9662;</button>
              <div id="prodSearchByMenu" style="display:none;position:absolute;top:100%;right:0;margin-top:4px;background:#fff;border:1px solid #e2e8f0;border-radius:8px;box-shadow:0 6px 18px rgba(0,0,0,.1);padding:8px 12px;z-index:50;min-width:140px;">
                <label style="display:flex;align-items:center;gap:6px;padding:4px 0;cursor:pointer;"><input type="checkbox" class="prod-search-by" value="code" checked onchange="onProdSearchByChange()"> Code</label>
                <label style="display:flex;align-items:center;gap:6px;padding:4px 0;cursor:pointer;"><input type="checkbox" class="prod-search-by" value="name" onchange="onProdSearchByChange()"> Name</label>
                <label style="display:flex;align-items:center;gap:6px;padding:4px 0;cursor:pointer;"><input type="checkbox" class="prod-search-by" value="barcode" onchange="onProdSearchByChange()"> Barcode</label>
              </div>
            </div>
            <select class="input input-sm" id="prodConditionFilter" onchange="renderProducts()">
                <option value="">All Conditions</option>
                <option value="new">New</option>
                <option value="used">Used</option>
                <option value="refurbished">Refurbished</option>
            </select>
            <?php if((Auth::user()->storeSetting->business_type ?? 'mobile') === 'mobile'): ?>
            <select class="input input-sm" id="prodTypeFilter" onchange="renderProducts()">
                <option value="">All Types</option>
                <option value="mobile">Mobile</option>
                <option value="tablet">Tablet</option>
                <option value="laptop">Laptop</option>
                <option value="accessory">Accessory</option>
            </select>
            <?php endif; ?>
            <select class="input input-sm" id="prodCategoryFilter" onchange="window.prodCurrentPage = 1; renderProducts()">
                <option value="">All Categories</option>
            </select>
            <button class="btn btn-primary btn-sm" onclick="openProductModal()">+ Add Product</button>
          </div>
        </div>
        <div class="table-wrap">
          <table class="table">
            <thead><tr><th>Image</th><th>Product Name</th><?php if((Auth::user()->storeSetting->business_type ?? 'mobile') === 'mobile'): ?><th>Type</th><?php endif; ?><th>Condition</th><th>Storage/Color</th><th>Sale Price</th><th>Status</th><th>Category</th><th>Actions</th></tr></thead>
            <tbody id="prodTbody"></tbody>
          </table>
        </div>
        <div style="display: flex; justify-content: space-between; align-items: center; padding: 15px; border-top: 1px solid var(--border-color);">
            <div style="display: flex; align-items: center; gap: 10px;">
                <span style="font-size: 13px; color: var(--text-muted);">Rows per page:</span>
                <select class="input input-sm" id="prodPerPage" onchange="window.prodCurrentPage = 1; window.prodPerPage = parseInt(this.value); renderProducts()" style="width: auto; padding-right: 30px;">
                    <option value="10">10</option>
                    <option value="20">20</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
            </div>
            <div id="prodPagination" style="display: flex; gap: 5px; align-items: center;"></div>
        </div>
      </div>
    </div>

</main>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
    window.globalVariations = <?php echo json_encode($variations ?? []); ?>;
    window.globalAddons = <?php echo json_encode($addons ?? []); ?>;
</script>
<script src="<?php echo e(asset('assets/js/products.js')); ?>?v=<?php echo e(time()); ?>"></script>
<script src="<?php echo e(asset('assets/js/categories.js')); ?>?v=<?php echo e(time()); ?>"></script>
<script src="<?php echo e(asset('assets/js/customers.js')); ?>?v=<?php echo e(time()); ?>"></script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\mobipos\resources\views\products\index.blade.php ENDPATH**/ ?>