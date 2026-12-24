// ============================================================
// MEDICINES (PRODUCTS)
// ============================================================
const PRINT_SVG = `<svg viewBox="0 0 24 24" width="16" height="16" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>`;
const LOSS_SVG = `<svg viewBox="0 0 24 24" width="16" height="16" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>`;
window.prodCurrentPage = 1;
window.prodPerPage = 10;
let lastProdFilters = '';

// ---- Search By (Code / Name / Barcode) ----
function getProdSearchFields() {
  const boxes = document.querySelectorAll('.prod-search-by');
  if (!boxes.length) return ['code', 'name', 'barcode'];
  const fields = Array.from(boxes).filter(b => b.checked).map(b => b.value);
  return fields.length ? fields : ['code', 'name', 'barcode']; // none checked => search all
}

function onProdSearchByChange() {
  const fields = getProdSearchFields();
  const labels = { code: 'Code', name: 'Name', barcode: 'Barcode' };
  const ps = document.getElementById('prodSearch');
  if (ps) ps.placeholder = `Search products (${fields.map(f => labels[f]).join(', ')})...`;
  lastProdFilters = ''; // force re-filter
  renderProducts();
}

function toggleProdSearchBy(e) {
  e.stopPropagation();
  const menu = document.getElementById('prodSearchByMenu');
  if (menu) menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
}

document.addEventListener('click', (e) => {
  const menu = document.getElementById('prodSearchByMenu');
  const btn = document.getElementById('prodSearchByBtn');
  if (menu && !menu.contains(e.target) && !(btn && btn.contains(e.target))) menu.style.display = 'none';
});

function renderProducts() {
  const q = (document.getElementById('prodSearch')?.value || '').toLowerCase();
  const condFilter = document.getElementById('prodConditionFilter')?.value || '';
  const typeFilter = document.getElementById('prodTypeFilter')?.value || '';
  const catFilter = document.getElementById('prodCategoryFilter')?.value || '';

  const currentFilters = `${q}|${condFilter}|${typeFilter}|${catFilter}`;
  if (lastProdFilters !== currentFilters) {
      window.prodCurrentPage = 1;
      lastProdFilters = currentFilters;
  }

  const catSelect = document.getElementById('prodCategoryFilter');
  if (catSelect && catSelect.options.length <= 1) {
    const cats = store.get('categories') || [];
    cats.forEach(c => {
      const opt = document.createElement('option');
      opt.value = c.id;
      opt.textContent = c.name;
      catSelect.appendChild(opt);
    });
  }

  let prods = store.get('products') || [];
  const searchFields = getProdSearchFields();
  if (q) prods = prods.filter(p =>
    searchFields.some(f => String(p[f] ?? '').toLowerCase().includes(q))
  );

  if (condFilter) {
    prods = prods.filter(p => (p.condition || '').toLowerCase() === condFilter.toLowerCase());
  }

  if (typeFilter) {
    prods = prods.filter(p => p.type === typeFilter);
  }

  if (catFilter) {
    prods = prods.filter(p => p.category_id == catFilter);
  }

  const totalItems = prods.length;
  const startIndex = (window.prodCurrentPage - 1) * window.prodPerPage;
  const paginatedProds = prods.slice(startIndex, startIndex + window.prodPerPage);

  const tbody = document.getElementById('prodTbody');
  if (!tbody) return;

  tbody.innerHTML = paginatedProds.length ?
    paginatedProds.map(p => {
      return `<tr>
        <td>
          ${p.image ? `<img src="/storage/${p.image}" alt="Product" style="width:40px; height:40px; border-radius:4px; object-fit:cover;">` : '<div style="width:40px; height:40px; background:#f3f4f6; border-radius:4px; display:flex; align-items:center; justify-content:center; color:#9ca3af; font-size:10px;">No Img</div>'}
        </td>
        <td>
          ${p.code ? `<div style="font-size:11px;color:var(--text-muted);font-family:var(--mono);margin-bottom:2px;">Code: ${p.code}</div>` : ''}
          <div style="font-weight:500">${p.name} ${p.condition || p.color ? `<span style="font-size:12px; font-weight:normal; color:var(--text-muted);">(${[p.condition, p.color].filter(Boolean).join(' - ')})</span>` : ''}</div>
          ${p.imei ? `<div style="font-size:11px;color:var(--text-muted);font-family:var(--mono)">IMEI/SN: ${p.imei}</div>` : ''}
          ${p.barcode ? `<div style="font-size:11px;color:var(--text-muted);font-family:var(--mono)">Barcode: ${p.barcode}</div>` : ''}
        </td>
        ${window.ACTIVE_MODULE === 'mobile' ? `<td style="text-transform:capitalize">${p.type || '-'}</td>` : ''}
        <td style="text-transform:capitalize">${p.condition}</td>
        <td>${p.storage || '-'} / ${p.color || '-'}</td>
        <td style="font-weight:600">${fmtCur(p.sale)}</td>
        <td>
          ${getProdBadge(p)}
        </td>
        <td>
          ${p.category_id ? (store.get('categories').find(c => c.id == p.category_id)?.name || '-') : '-'}
        </td>
        <td>
          ${p.barcode ? `<button class="action-btn" style="color:var(--primary)" onclick="openPrintBarcodeModal('${p.barcode}')" title="Print Barcode">${PRINT_SVG}</button>` : ''}
          <button class="action-btn" style="color:var(--primary)" onclick="openProdSalesModal(${p.id})" title="View Sales">${VIEW_SVG}</button>
          <button class="action-btn edit" onclick="openProductModal(${p.id})" title="Edit">${EDIT_SVG}</button>
          <button class="action-btn del" onclick="deleteProduct(${p.id})" title="Delete">${DEL_SVG}</button>
          <button class="action-btn" style="color:var(--danger)" onclick="openLossModal(${p.id})" title="Report Loss">${LOSS_SVG}</button>
        </td>
      </tr>`;
    }).join('') :
    '<tr><td colspan="9" class="empty-cell">No products found</td></tr>';
    
  renderProdPagination(totalItems);
}

function renderProdPagination(totalItems) {
    const container = document.getElementById('prodPagination');
    if (!container) return;
    
    if (totalItems <= window.prodPerPage) {
        container.innerHTML = '';
        return;
    }
    
    const totalPages = Math.ceil(totalItems / window.prodPerPage);
    let html = '';
    
    html += `<button class="btn btn-outline btn-sm" ${window.prodCurrentPage === 1 ? 'disabled' : ''} onclick="window.prodCurrentPage--; renderProducts()">Prev</button>`;
    
    // Simple pagination logic, show up to 5 pages
    let startPage = Math.max(1, window.prodCurrentPage - 2);
    let endPage = Math.min(totalPages, startPage + 4);
    
    if (endPage - startPage < 4) {
        startPage = Math.max(1, endPage - 4);
    }
    
    for (let i = startPage; i <= endPage; i++) {
        html += `<button class="btn btn-sm ${window.prodCurrentPage === i ? 'btn-primary' : 'btn-outline'}" onclick="window.prodCurrentPage = ${i}; renderProducts()">${i}</button>`;
    }
    
    html += `<button class="btn btn-outline btn-sm" ${window.prodCurrentPage === totalPages ? 'disabled' : ''} onclick="window.prodCurrentPage++; renderProducts()">Next</button>`;
    
    html += `<span style="font-size: 13px; color: var(--text-muted); margin-left: 10px;">Total: ${totalItems} items</span>`;
    
    container.innerHTML = html;
}


function editProduct(id = null) {
  document.getElementById('prodId').value = id || '';

  const cats = store.get('categories') || [];
  document.getElementById('prodCategory').innerHTML = '<option value="">Select category</option>' + cats.map(c => `<option value="${c.id}">${c.name}</option>`).join('');

  const custs = store.get('customers') || [];
  document.getElementById('prodBuyer').innerHTML = '<option value="">Select Customer (Optional)</option>' + custs.map(c => `<option value="${c.id}">${c.name} (${c.phone})</option>`).join('');

  if (id) {
    const p = store.get('products').find(x => x.id == id);
    if (!p) return;
    document.getElementById('prodModalTitle').textContent = 'Edit Product';
    document.getElementById('prodName').value = p.name;
    document.getElementById('prodType').value = p.type;
    document.getElementById('prodCondition').value = p.condition;
    document.getElementById('prodCode').value = p.code || '';
    document.getElementById('prodBarcode').value = p.barcode || '';

    document.getElementById('prodColor').value = p.color || '';
    document.getElementById('prodStorage').value = p.storage || '';
    
    // Set Metadata
    if (p.meta_data) {
       const meta = typeof p.meta_data === 'string' ? JSON.parse(p.meta_data) : p.meta_data;
       const prodBrand = document.getElementById('prodBrand');
       if(prodBrand) prodBrand.value = meta.brand || '';
       const prodSize = document.getElementById('prodSize');
       if(prodSize) prodSize.value = meta.size || '';
       const prodWeight = document.getElementById('prodWeight');
       if(prodWeight) prodWeight.value = meta.weight || '';
       const prodExpiry = document.getElementById('prodExpiry');
       if(prodExpiry) prodExpiry.value = meta.expiry_date || '';

       // Cloth / fabric fields
       const cloth = meta.cloth || {};
       const prodThanCount = document.getElementById('prodThanCount');
       if(prodThanCount) prodThanCount.value = cloth.than_count || '';
       const prodMetersPerThan = document.getElementById('prodMetersPerThan');
       if(prodMetersPerThan) prodMetersPerThan.value = cloth.meters_per_than || '';
       const prodSuitPrice = document.getElementById('prodSuitPrice');
       if(prodSuitPrice) prodSuitPrice.value = cloth.suit_price || '';
       const prodSuitMeters = document.getElementById('prodSuitMeters');
       if(prodSuitMeters) prodSuitMeters.value = cloth.suit_meters || 3.5;

       if (meta.fast_food) {
           window.ffState = meta.fast_food;
           const prodPrepareType = document.getElementById('prodPrepareType');
           if(prodPrepareType && meta.fast_food.prepare_type) prodPrepareType.value = meta.fast_food.prepare_type;
       } else {
           window.ffState = { variations: {}, addons: {}, prepare_type: 'made_to_order' };
           const prodPrepareType = document.getElementById('prodPrepareType');
           if(prodPrepareType) prodPrepareType.value = 'made_to_order';
       }
    } else {
       window.ffState = { variations: {}, addons: {}, prepare_type: 'made_to_order' };
       const prodPrepareType = document.getElementById('prodPrepareType');
       if(prodPrepareType) prodPrepareType.value = 'made_to_order';
    }

    document.getElementById('prodPurchase').value = p.purchase;
    document.getElementById('prodSale').value = p.sale;
    document.getElementById('prodDiscount').value = p.discount || '';
    document.getElementById('prodStatus').value = p.status;
    document.getElementById('prodStock').value = p.stock !== undefined ? p.stock : 1;
    if (document.getElementById('prodUnit')) document.getElementById('prodUnit').value = p.unit || 'pcs';
    // Dynamic IMEI Rendering
    if (typeof renderImeiFields === 'function') {
      renderImeiFields(true);
    }

    document.getElementById('prodCategory').value = p.category_id || '';
    document.getElementById('prodBuyer').value = p.buyer_id || '';
    
    if (p.image) {
      document.getElementById('existingImagePreview').src = '/storage/' + p.image;
      document.getElementById('existingImageContainer').style.display = 'block';
    } else {
      document.getElementById('existingImageContainer').style.display = 'none';
    }
    document.getElementById('prodImageDeleted').value = '0';
  } else {
    document.getElementById('prodModalTitle').textContent = 'Add Product';
    document.getElementById('prodId').value = '';
    ['prodName', 'prodCode', 'prodBarcode', 'prodColor', 'prodStorage', 'prodBrand', 'prodSize', 'prodWeight', 'prodExpiry', 'prodPurchase', 'prodSale', 'prodDiscount', 'prodImage', 'prodBuyer', 'prodThanCount', 'prodMetersPerThan', 'prodSuitPrice'].forEach(id => {
      const el = document.getElementById(id);
      if(el) el.value = '';
    });
    const suitMetersEl = document.getElementById('prodSuitMeters');
    if(suitMetersEl) suitMetersEl.value = '3.5';
    if (typeof clearPhoto === 'function') clearPhoto();
    document.getElementById('existingImageContainer').style.display = 'none';
    document.getElementById('prodImageDeleted').value = '0';
    document.getElementById('prodType').value = 'mobile';
    document.getElementById('prodCondition').value = 'new';
    document.getElementById('prodStatus').value = 'in_stock';
    document.getElementById('prodStock').value = (window.ACTIVE_MODULE === 'cloth') ? '' : '1';
    if (document.getElementById('prodUnit')) document.getElementById('prodUnit').value = (window.ACTIVE_MODULE === 'cloth') ? 'meter' : 'pcs';
    document.getElementById('prodCategory').value = '';
    const prodPrepareType = document.getElementById('prodPrepareType');
    if(prodPrepareType) prodPrepareType.value = 'made_to_order';
    window.ffState = { variations: {}, addons: {}, prepare_type: 'made_to_order' };
    
    
    if (document.getElementById('groupImeiSold')) {
       document.getElementById('groupImeiSold').style.display = 'none';
       document.getElementById('groupImeiSoldInner').innerHTML = '';
    }
    
    if (typeof renderImeiFields === 'function') renderImeiFields(true);
  }
  document.getElementById('prodModal').classList.remove('hidden');
  toggleProductFields();
}

function renderImeiFields(forceRefresh = false) {
   const stock = parseInt(document.getElementById('prodStock').value) || 1;
   const container = document.getElementById('groupImeiInner');
   const soldContainer = document.getElementById('groupImeiSold');
   const soldInner = document.getElementById('groupImeiSoldInner');
   
   if (!container) return;
   
   const prodId = document.getElementById('prodId').value;
   let stockUnits = [];
   if (prodId) {
       const p = store.get('products').find(x => x.id == prodId);
       if (p && p.stock_units) {
           stockUnits = p.stock_units;
       }
   }
   
   // Separate units
   const availableUnits = stockUnits.filter(u => u.status === 'available');
   const soldUnits = stockUnits.filter(u => u.status !== 'available');
   
   // Keep existing input values to not wipe user typing if they just change quantity
   let existingInputs = [];
   let existingPtaInputs = [];
   if (!forceRefresh) {
       existingInputs = Array.from(document.querySelectorAll('.unit-imei-input')).map(el => el.value);
       existingPtaInputs = Array.from(document.querySelectorAll('.unit-pta-input')).map(el => el.checked);
   }
   
   let html = '';
   for(let i=0; i<stock; i++) {
      let val = '';
      if (!forceRefresh && existingInputs.length > i) {
         val = existingInputs[i] || '';
      } else if (availableUnits[i]) {
         val = availableUnits[i].imeis || '';
      }
      
      let isPtaChecked = '';
      if (!forceRefresh && existingPtaInputs.length > i) {
         isPtaChecked = existingPtaInputs[i] ? 'checked' : '';
      } else if (availableUnits[i]) {
         isPtaChecked = availableUnits[i].is_pta ? 'checked' : '';
      }
      
      html += `<div style="margin-bottom: 8px; border: 1px solid #e5e7eb; padding: 10px; border-radius: 6px; background: white;">
         <label style="font-size:11px; color: var(--text-muted); display:block; margin-bottom: 5px;">Stock Unit ${i+1}</label>
         <input type="text" class="input unit-imei-input" placeholder="e.g. 3589... , 3589..." value="${val}" style="margin-bottom: 8px;"/>
         <label style="display: flex; align-items: center; gap: 6px; font-size: 12px; cursor: pointer; user-select: none;">
            <input type="checkbox" class="unit-pta-input" ${isPtaChecked} /> Is PTA Approved
         </label>
      </div>`;
   }
   container.innerHTML = html;
   
   // Handle sold units display
   if (soldUnits.length > 0 && soldContainer && soldInner) {
      soldContainer.style.display = 'block';
      let soldHtml = '';
      soldUnits.forEach((u, i) => {
         soldHtml += `<div style="font-family: var(--mono); font-size: 11px; padding: 6px 8px; border-bottom: 1px solid #ffcccc; display: flex; justify-content: space-between; align-items: center; background: #fff; margin-bottom: 4px; border-radius: 4px;">
            <span style="font-weight: 500;">${u.imeis || 'Unknown IMEI'}</span>
            <div style="display: flex; align-items: center; gap: 8px;">
               <button type="button" class="btn btn-xs" style="background:#fee2e2; color:#dc2626; border:1px solid #f87171; padding:2px 8px; font-size:11px; font-weight:600; border-radius:4px; cursor:pointer;" onclick="refundStockUnitAction(${u.id}, ${prodId})" title="Refund this IMEI/Unit">Refund</button>
               <span style="font-weight: bold; font-size: 10px; color: #cc0000; text-transform: uppercase;">${u.status}</span>
            </div>
         </div>`;
      });
      soldInner.innerHTML = soldHtml;
   } else if (soldContainer) {
      soldContainer.style.display = 'none';
      soldInner.innerHTML = '';
   }
}

function refundStockUnitAction(unitId, prodId) {
   confirmDelete('Are you sure you want to refund this IMEI? It will return to available stock and be refunded from its invoice.', async () => {
      try {
         const res = await api(`/shop/api/stock-units/${unitId}/refund`, 'POST');
         toast(res.message || 'IMEI refunded successfully', 'success');

         // Update the product in store
         if (res.product) {
            let products = store.get('products') || [];
            const idx = products.findIndex(p => p.id == prodId);
            if (idx !== -1) {
               products[idx] = res.product;
               store.set('products', products);
            }
            // Update prodStock input if open
            const stockEl = document.getElementById('prodStock');
            if (stockEl) stockEl.value = res.product.stock;
         }

         // Refresh IMEI fields in the modal
         renderImeiFields(true);
         if (typeof renderProducts === 'function') renderProducts();
      } catch (err) {
         toast(err.message || 'Error refunding IMEI', 'danger');
         console.error(err);
      }
   });
}

function toggleProductFields() {
  const type = document.getElementById('prodType').value;
  const activeModule = window.ACTIVE_MODULE || 'mobile';

  // Hide all module specific fields
  document.querySelectorAll('.module-field').forEach(el => el.style.display = 'none');
  
  // Show fields for active module
  document.querySelectorAll('.module-' + activeModule).forEach(el => el.style.display = 'block');
  
  // Additional type checks for mobile module
  if (activeModule === 'mobile' && type === 'accessory') {
      const groupImei = document.getElementById('groupImei');
      const groupStorage = document.getElementById('groupStorage');
      if (groupImei) groupImei.style.display = 'none';
      if (groupStorage) groupStorage.style.display = 'none';
  }
  
  if (activeModule === 'fast_food') {
      renderFastFoodMatrix();
      
      const prepareType = document.getElementById('prodPrepareType')?.value || 'made_to_order';
      
      // Hide irrelevant fields for fast food
      const stockField = document.getElementById('prodStock')?.closest('.form-group');
      const purchaseField = document.getElementById('prodPurchase')?.closest('.form-group');
      const unitField = document.getElementById('prodUnit')?.closest('.form-group');
      const barcodeField = document.getElementById('prodBarcode')?.closest('.form-group');
      const codeField = document.getElementById('prodCode')?.closest('.form-group');
      
      // Show stock if readymade
      if (stockField) stockField.style.display = prepareType === 'readymade' ? 'block' : 'none';
      if (purchaseField) purchaseField.style.display = prepareType === 'readymade' ? 'block' : 'none';
      
      if (unitField) unitField.style.display = 'none';
      if (barcodeField) barcodeField.style.display = 'none';
      if (codeField) codeField.style.display = 'none';
  } else {
      // Show fields for other modules
      const stockField = document.getElementById('prodStock')?.closest('.form-group');
      const purchaseField = document.getElementById('prodPurchase')?.closest('.form-group');
      const unitField = document.getElementById('prodUnit')?.closest('.form-group');
      const barcodeField = document.getElementById('prodBarcode')?.closest('.form-group');
      const codeField = document.getElementById('prodCode')?.closest('.form-group');

      if (stockField) stockField.style.display = 'block';
      if (purchaseField) purchaseField.style.display = 'block';
      if (unitField) unitField.style.display = (activeModule === 'mobile') ? 'none' : 'block';
      if (barcodeField) barcodeField.style.display = 'block';
      if (codeField) codeField.style.display = 'block';
  }

  // Cloth / fabric: sold in meters. Relabel price & stock, default unit to meters.
  const saleLabel = document.getElementById('prodSaleLabel');
  const stockLabel = document.getElementById('prodStockLabel');
  const stockHint = document.getElementById('prodStockHint');
  if (activeModule === 'cloth') {
      const unitEl = document.getElementById('prodUnit');
      if (unitEl && !unitEl.value) unitEl.value = 'meter';
      if (saleLabel) saleLabel.textContent = 'Price per Meter (PKR) *';
      if (stockLabel) stockLabel.textContent = 'Stock (Total Meters)';
      if (stockHint) stockHint.style.display = 'block';
  } else {
      if (saleLabel) saleLabel.textContent = 'Sale Price (PKR) *';
      if (stockLabel) stockLabel.textContent = 'Stock Quantity';
      if (stockHint) stockHint.style.display = 'none';
  }
}

// Cloth: auto-calculate total meters stock from Thaan count x meters-per-thaan.
function recalcClothStock() {
  const thanEl = document.getElementById('prodThanCount');
  const mptEl = document.getElementById('prodMetersPerThan');
  const stockEl = document.getElementById('prodStock');
  if (!thanEl || !mptEl || !stockEl) return;
  const than = parseFloat(thanEl.value);
  const mpt = parseFloat(mptEl.value);
  if (!isNaN(than) && !isNaN(mpt) && than > 0 && mpt > 0) {
    stockEl.value = +(than * mpt).toFixed(2);
  }
}

function generateRandomBarcode() {
    const barcodeInput = document.getElementById('prodBarcode');
    if (barcodeInput) {
        let barcode = '';
        for (let i = 0; i < 12; i++) {
            barcode += Math.floor(Math.random() * 10);
        }
        barcodeInput.value = barcode;
    }
}

function openProductModal(id) {
  editProduct(id);
}
function closeProductModal() {
  document.getElementById('prodModal').classList.add('hidden');
  if (typeof clearPhoto === 'function') clearPhoto();
}

async function saveProduct() {
  const name = document.getElementById('prodName').value.trim();
  const activeModule = window.ACTIVE_MODULE || 'mobile';
  let type = '';
  if (activeModule === 'mobile') {
      type = document.getElementById('prodType').value;
  }
  const condition = document.getElementById('prodCondition').value;
  let sale = document.getElementById('prodSale').value;
  
  if (activeModule === 'fast_food') {
      sale = sale || 0; // Sale price can be 0 if handled entirely by variations
  }

  if (!name || !condition || sale === '' || (activeModule === 'mobile' && !type)) { toast('Name, Condition, Sale Price and Type (for mobile) are required!', 'warning'); return; }

  const editId = document.getElementById('prodId').value;
  const formData = new FormData();
  formData.append('name', name);
  formData.append('type', type);
  formData.append('condition', condition);
  formData.append('code', document.getElementById('prodCode').value.trim());
  formData.append('barcode', document.getElementById('prodBarcode').value.trim());

  const unitImeis = Array.from(document.querySelectorAll('.unit-imei-input')).map(el => el.value.trim());
  unitImeis.forEach(u => formData.append('units_imeis[]', u));

  const unitPtas = Array.from(document.querySelectorAll('.unit-pta-input')).map(el => el.checked);
  unitPtas.forEach(u => formData.append('units_is_pta[]', u ? '1' : '0'));

  formData.append('color', document.getElementById('prodColor') ? document.getElementById('prodColor').value.trim() : '');
  formData.append('storage', document.getElementById('prodStorage') ? document.getElementById('prodStorage').value.trim() : '');
  formData.append('purchase_price', document.getElementById('prodPurchase').value || 0);
  formData.append('sale_price', sale);
  if(document.getElementById('prodDiscount').value) formData.append('discount', document.getElementById('prodDiscount').value);
  formData.append('status', document.getElementById('prodStatus').value);
  formData.append('stock', document.getElementById('prodStock').value || 1);
  if (document.getElementById('prodUnit')) formData.append('unit', document.getElementById('prodUnit').value);
  formData.append('delete_image', document.getElementById('prodImageDeleted').value);

  const meta_data = {
    brand: document.getElementById('prodBrand') ? document.getElementById('prodBrand').value.trim() : '',
    size: document.getElementById('prodSize') ? document.getElementById('prodSize').value.trim() : '',
    weight: document.getElementById('prodWeight') ? document.getElementById('prodWeight').value.trim() : '',
    expiry_date: document.getElementById('prodExpiry') ? document.getElementById('prodExpiry').value.trim() : '',
  };
  
  if (activeModule === 'fast_food') {
      window.ffState.prepare_type = document.getElementById('prodPrepareType') ? document.getElementById('prodPrepareType').value : 'made_to_order';
      meta_data.fast_food = window.ffState;
  }

  if (activeModule === 'cloth') {
      const num = (id) => { const el = document.getElementById(id); const v = el ? parseFloat(el.value) : NaN; return isNaN(v) ? null : v; };
      meta_data.cloth = {
          than_count: num('prodThanCount'),
          meters_per_than: num('prodMetersPerThan'),
          suit_price: num('prodSuitPrice'),
          suit_meters: num('prodSuitMeters') || 3.5,
      };
  }

  formData.append('meta_data', JSON.stringify(meta_data));

  const catId = parseInt(document.getElementById('prodCategory').value);
  if (catId) formData.append('category_id', catId);

  const buyerId = parseInt(document.getElementById('prodBuyer').value);
  if (buyerId) formData.append('buyer_id', buyerId);

  const imgInput = document.getElementById('prodImage');
  if (imgInput.files.length > 0) {
    formData.append('image', imgInput.files[0]);
  }

  try {
    let res;
    if (editId) {
      formData.append('_method', 'PUT');
      res = await api('/shop/api/products/' + editId, 'POST', formData);
      toast('Product updated!', 'success');
    } else {
      res = await api('/shop/api/products', 'POST', formData);
      toast('Product added!', 'success');
    }
    closeProductModal();
    await syncData();
    document.dispatchEvent(new CustomEvent('productSaved', { detail: res }));
  } catch (e) { toast(e.message || 'Error saving product', 'danger'); }
}

function deleteProduct(id) {
  if(!confirm('Are you sure you want to delete this product?')) return;
  api(`/shop/api/products/${id}`, 'DELETE').then(() => {
    toast('Product deleted', 'success');
    syncData();
  }).catch(e => {
    toast(e.message || 'Error deleting product', 'danger');
  });
}

function openPrintBarcodeModal(barcode) {
  document.getElementById('printBarcodeValue').value = barcode;
  document.getElementById('printBarcodeText').textContent = barcode;
  document.getElementById('printBarcodeCopies').value = 1;
  document.getElementById('printBarcodeModal').classList.remove('hidden');
  
  const generate = () => {
      if (typeof JsBarcode === 'function') {
          JsBarcode("#printBarcodePreview", barcode, {
              format: "CODE128",
              width: 2,
              height: 60,
              displayValue: false
          });
      }
  };
  
  if (typeof JsBarcode === 'function') generate();
  else setTimeout(generate, 500);
}

function closePrintBarcodeModal() {
  document.getElementById('printBarcodeModal').classList.add('hidden');
}

function confirmPrintBarcode() {
  const barcode = document.getElementById('printBarcodeValue').value;
  const copies = parseInt(document.getElementById('printBarcodeCopies').value) || 1;
  
  const printWindow = window.open('', '_blank');
  
  let html = `
    <html>
    <head>
      <title>Print Barcode</title>
      <style>
        body { font-family: monospace; text-align: center; margin: 0; padding: 10px; }
        .barcode-container { display: inline-block; text-align: center; margin: 10px; padding: 10px; border: 1px dashed #ccc; page-break-inside: avoid; }
        svg { max-width: 100%; height: auto; }
      </style>
      <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"><\/script>
    </head>
    <body>
  `;
  
  for (let i = 0; i < copies; i++) {
      html += `
        <div class="barcode-container">
          <svg class="barcode-svg" data-value="${barcode}"></svg>
          <div style="font-size: 14px; font-weight: bold; letter-spacing: 2px;">${barcode}</div>
        </div>
      `;
  }
  
  html += `
      <script>
        window.onload = function() {
            const svgs = document.querySelectorAll('.barcode-svg');
            svgs.forEach(svg => {
                const val = svg.getAttribute('data-value');
                JsBarcode(svg, val, {
                    format: "CODE128",
                    width: 2,
                    height: 50,
                    displayValue: false,
                    margin: 0
                });
            });
            setTimeout(() => {
                window.print();
            }, 500);
        };
      <\/script>
    </body>
    </html>
  `;
  
  printWindow.document.open();
  printWindow.document.write(html);
  printWindow.document.close();
  
  closePrintBarcodeModal();
}

function escapeHtml(str) {
  if (!str) return '';
  return String(str)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#039;');
}

window.currentProdSales = [];
window.currentProdSalesProductId = null;

async function openProdSalesModal(id) {
  const p = store.get('products').find(x => x.id == id);
  if (!p) return;
  
  window.currentProdSalesProductId = id;
  document.getElementById('prodSalesModalTitle').textContent = `Sales History: ${p.name}`;
  document.getElementById('prodSalesTbody').innerHTML = '<tr><td colspan="8" class="text-center" style="padding: 20px;">Loading...</td></tr>';
  document.getElementById('prodSalesModal').classList.remove('hidden');
  document.getElementById('prodSalesTfoot').innerHTML = '';

  try {
    const sales = await api('/shop/api/products/' + id + '/sales');
    window.currentProdSales = sales || [];

    if (!sales || sales.length === 0) {
      document.getElementById('prodSalesTbody').innerHTML = '<tr><td colspan="8" class="empty-cell">No sales found for this product.</td></tr>';
      return;
    }

    let totalQty = 0;
    let totalRevenue = 0;

    document.getElementById('prodSalesTbody').innerHTML = sales.map(s => {
      const isRef = !!s.is_refunded;
      if (!isRef) {
        totalQty += Number(s.qty);
        totalRevenue += Number(s.total);
      }

      let imeiDisplay = '';
      if (s.imeis) {
        const imeiList = s.imeis.split('|').map(x => x.trim()).filter(Boolean);
        imeiDisplay = `<div style="margin-top: 4px; display: flex; flex-wrap: wrap; gap: 4px;">` +
          imeiList.map(im => `<span style="font-family: monospace; font-size: 10px; background: ${isRef ? '#fee2e2' : '#f3f4f6'}; color: ${isRef ? '#b91c1c' : '#374151'}; padding: 1px 6px; border-radius: 4px; border: 1px solid ${isRef ? '#fca5a5' : '#e5e7eb'};">${escapeHtml(im)}</span>`).join('') +
          `</div>`;
      }

      return `
      <tr style="${isRef ? 'background: #fff5f5; opacity: 0.85;' : ''}">
        <td>${fmtDateTime(s.date)}</td>
        <td><a href="/shop/orders/${s.order_id}/invoice" target="_blank" style="color:var(--primary);text-decoration:underline; font-weight:600;">#${s.order_id}</a></td>
        <td><span class="badge ${s.is_installment ? 'badge-warning' : 'badge-primary'}" style="font-size:11px;">${s.order_type || (s.is_installment ? 'Installment' : 'Billing')}</span></td>
        <td>${s.customer}</td>
        <td style="${isRef ? 'text-decoration: line-through; color: #dc2626;' : 'font-weight: 600;'}">
          ${s.qty}
          ${imeiDisplay}
        </td>
        <td class="text-right">${fmtCur(s.price)}</td>
        <td class="text-right" style="${isRef ? 'text-decoration: line-through; color: #9ca3af;' : 'font-weight:bold'}">${fmtCur(s.total)}</td>
        <td class="text-center">
          ${isRef ? '<span class="badge badge-danger" style="font-size:10px; padding:3px 8px;">Refunded</span>' : `<button type="button" class="btn btn-sm btn-outline" style="color:var(--danger); border-color:var(--danger); padding:2px 8px; font-size:11px; font-weight:600; border-radius:4px;" onclick="refundOrderItemAction(${s.id})">Refund</button>`}
        </td>
      </tr>
      `;
    }).join('');

    document.getElementById('prodSalesTfoot').innerHTML = `
      <tr>
        <td colspan="4" class="text-right"><strong>Total:</strong></td>
        <td><strong>${totalQty}</strong></td>
        <td></td>
        <td class="text-right" style="color: var(--primary);"><strong>${fmtCur(totalRevenue)}</strong></td>
        <td></td>
      </tr>
    `;
  } catch (err) {
    document.getElementById('prodSalesTbody').innerHTML = '<tr><td colspan="8" style="color:red" class="text-center">Error loading sales data</td></tr>';
  }
}

function refundOrderItemAction(itemId) {
  const item = (window.currentProdSales || []).find(x => x.id == itemId);
  if (!item) return;

  const hasMultipleImeis = item.imei_units && item.imei_units.length > 1;
  const hasImeis = (item.imei_units && item.imei_units.length > 0) || (item.imeis && item.imeis.includes('|'));
  const isMultiQty = Number(item.qty) > 1;

  // If quantity > 1 OR there are multiple IMEIs, open the selection/partial refund modal:
  if (isMultiQty || hasMultipleImeis) {
    openRefundItemModal(item);
    return;
  }

  // If single quantity with a single IMEI or no IMEI:
  const imeiText = (item.imei_units && item.imei_units[0] && item.imei_units[0].imeis) 
    ? ` (IMEI: ${item.imei_units[0].imeis})` 
    : (item.imeis ? ` (IMEI: ${item.imeis})` : '');

  confirmDelete(`Are you sure you want to refund this product${imeiText} from Order #${item.order_id}? This will return it to stock.`, async () => {
    try {
      const payload = { qty: 1 };
      if (item.imei_units && item.imei_units[0]) {
        if (item.imei_units[0].id) {
          payload.stock_unit_ids = [item.imei_units[0].id];
        }
        if (item.imei_units[0].imeis) {
          payload.refund_imeis = [item.imei_units[0].imeis];
        }
      } else if (item.imeis) {
        payload.refund_imeis = [item.imeis.trim()];
      }

      const res = await api(`/shop/api/order-items/${item.id}/refund`, 'POST', payload);
      toast(res.message || 'Product refunded successfully', 'success');

      // Refresh products from backend so stock numbers are accurate
      try {
        const freshProds = await api('/shop/api/products');
        store.set('products', freshProds);
        if (typeof renderProducts === 'function') renderProducts();
      } catch (e) {}

      // Refresh this sales modal
      if (window.currentProdSalesProductId) {
        openProdSalesModal(window.currentProdSalesProductId);
      }
    } catch (err) {
      toast(err.message || 'Error refunding product', 'danger');
      console.error(err);
    }
  });
}

function openRefundItemModal(item) {
  document.getElementById('refundItemId').value = item.id;
  document.getElementById('refundOrderId').value = item.order_id;
  document.getElementById('refundProdId').value = window.currentProdSalesProductId || '';
  document.getElementById('refundMaxQty').value = item.qty;
  document.getElementById('refundUnitPrice').value = item.price;

  document.getElementById('refundModalTitle').textContent = `Refund Item - Order #${item.order_id}`;
  document.getElementById('refundModalSubtitle').textContent = `Sold Qty: ${item.qty} | Price: ${fmtCur(item.price)} each`;

  const imeiUnits = item.imei_units || [];
  const hasImeis = imeiUnits.length > 0;
  const imeiSection = document.getElementById('refundImeiSection');
  const qtySection = document.getElementById('refundQtySection');
  const imeiList = document.getElementById('refundImeiList');

  if (hasImeis) {
    imeiSection.style.display = 'block';
    qtySection.style.display = 'none';

    imeiList.innerHTML = imeiUnits.map((unit, index) => `
      <label style="display: flex; align-items: center; justify-content: space-between; padding: 10px 14px; background: #fff; border: 1px solid #e5e7eb; border-radius: 6px; cursor: pointer; transition: all 0.15s ease;">
        <div style="display: flex; align-items: center; gap: 12px;">
          <input type="checkbox" class="refund-imei-chk" 
                 data-unit-id="${unit.id || ''}" 
                 data-imei="${escapeHtml(unit.imeis || '')}" 
                 onchange="updateRefundSummary()" 
                 style="width: 17px; height: 17px; accent-color: #dc2626; cursor: pointer;">
          <div>
            <div style="font-family: monospace; font-size: 13px; font-weight: 700; color: #111827;">${escapeHtml(unit.imeis || 'N/A')}</div>
            <div style="font-size: 11px; color: #6b7280;">Unit #${index + 1}</div>
          </div>
        </div>
        <span class="badge ${unit.is_pta ? 'badge-success' : 'badge-danger'}" style="font-size: 10px; padding: 3px 8px;">
          ${unit.is_pta ? 'PTA Approved' : 'Non-PTA'}
        </span>
      </label>
    `).join('');

    const btnSelectAll = document.getElementById('btnSelectAllRefundImeis');
    if (btnSelectAll) btnSelectAll.textContent = 'Select All';
  } else {
    imeiSection.style.display = 'none';
    qtySection.style.display = 'block';

    const qtyInput = document.getElementById('refundQtyInput');
    qtyInput.min = '1';
    qtyInput.max = String(item.qty);
    qtyInput.value = '1';
    document.getElementById('refundQtyHelp').textContent = `Max available to refund: ${item.qty}`;
  }

  updateRefundSummary();
  document.getElementById('refundItemModal').classList.remove('hidden');
}

function closeRefundItemModal() {
  document.getElementById('refundItemModal').classList.add('hidden');
}

function toggleSelectAllRefundImeis() {
  const checkboxes = document.querySelectorAll('.refund-imei-chk');
  const allChecked = Array.from(checkboxes).length > 0 && Array.from(checkboxes).every(cb => cb.checked);
  checkboxes.forEach(cb => cb.checked = !allChecked);

  const btn = document.getElementById('btnSelectAllRefundImeis');
  if (btn) btn.textContent = allChecked ? 'Select All' : 'Deselect All';

  updateRefundSummary();
}

function setRefundAllQty() {
  const max = document.getElementById('refundMaxQty').value;
  const input = document.getElementById('refundQtyInput');
  if (input) input.value = max;
  updateRefundSummary();
}

function updateRefundSummary() {
  const unitPrice = parseFloat(document.getElementById('refundUnitPrice').value) || 0;
  const imeiSection = document.getElementById('refundImeiSection');
  let selectedQty = 0;

  if (imeiSection && imeiSection.style.display !== 'none') {
    const checked = document.querySelectorAll('.refund-imei-chk:checked');
    selectedQty = checked.length;

    const allCheckboxes = document.querySelectorAll('.refund-imei-chk');
    const btn = document.getElementById('btnSelectAllRefundImeis');
    if (btn && allCheckboxes.length > 0) {
      btn.textContent = (checked.length === allCheckboxes.length) ? 'Deselect All' : 'Select All';
    }
  } else {
    const qtyInput = document.getElementById('refundQtyInput');
    const max = parseFloat(document.getElementById('refundMaxQty').value) || 1;
    selectedQty = parseFloat(qtyInput ? qtyInput.value : 1) || 0;
    if (selectedQty > max) {
      selectedQty = max;
      if (qtyInput) qtyInput.value = max;
    }
    if (selectedQty < 0) {
      selectedQty = 0;
      if (qtyInput) qtyInput.value = 0;
    }
  }

  const refundAmount = selectedQty * unitPrice;
  document.getElementById('refundSummaryQty').textContent = `${selectedQty} unit(s)`;
  document.getElementById('refundSummaryAmount').textContent = fmtCur(refundAmount);

  const btnConfirm = document.getElementById('btnConfirmRefund');
  if (btnConfirm) {
    btnConfirm.disabled = (selectedQty <= 0);
    btnConfirm.style.opacity = (selectedQty <= 0) ? '0.5' : '1';
    btnConfirm.style.cursor = (selectedQty <= 0) ? 'not-allowed' : 'pointer';
  }
}

async function submitRefundItem() {
  const itemId = document.getElementById('refundItemId').value;
  const prodId = document.getElementById('refundProdId').value;
  const imeiSection = document.getElementById('refundImeiSection');

  let qty = 0;
  let stockUnitIds = [];
  let refundImeis = [];

  if (imeiSection && imeiSection.style.display !== 'none') {
    const checked = document.querySelectorAll('.refund-imei-chk:checked');
    qty = checked.length;
    if (qty <= 0) {
      toast('Please select at least 1 IMEI to refund', 'warning');
      return;
    }
    checked.forEach(cb => {
      const uId = cb.dataset.unitId;
      const imei = cb.dataset.imei;
      if (uId) stockUnitIds.push(uId);
      if (imei) refundImeis.push(imei);
    });
  } else {
    qty = parseFloat(document.getElementById('refundQtyInput').value) || 0;
    if (qty <= 0) {
      toast('Please enter a quantity greater than 0', 'warning');
      return;
    }
  }

  const btnConfirm = document.getElementById('btnConfirmRefund');
  const originalText = btnConfirm.innerHTML;
  btnConfirm.disabled = true;
  btnConfirm.innerHTML = 'Processing...';

  try {
    const payload = {
      qty: qty,
      stock_unit_ids: stockUnitIds,
      refund_imeis: refundImeis
    };

    const res = await api(`/shop/api/order-items/${itemId}/refund`, 'POST', payload);
    toast(res.message || 'Refund processed successfully', 'success');
    closeRefundItemModal();

    // Refresh products in memory
    try {
      const freshProds = await api('/shop/api/products');
      store.set('products', freshProds);
      if (typeof renderProducts === 'function') renderProducts();
    } catch (e) {}

    // Reload sales history modal
    if (prodId) {
      openProdSalesModal(prodId);
    }
  } catch (err) {
    toast(err.message || 'Error processing refund', 'danger');
    console.error(err);
  } finally {
    btnConfirm.disabled = false;
    btnConfirm.innerHTML = originalText;
  }
}

function closeProdSalesModal() {
  document.getElementById('prodSalesModal').classList.add('hidden');
}

document.addEventListener('DOMContentLoaded', () => {
  const ps = document.getElementById('prodSearch');
  if (ps) ps.addEventListener('input', renderProducts);

  const pt = document.getElementById('prodType');
  if (pt) pt.addEventListener('change', toggleProductFields);

  const prepareTypeSelect = document.getElementById('prodPrepareType');
  if (prepareTypeSelect) prepareTypeSelect.addEventListener('change', toggleProductFields);
});

// ============================================================
// CAMERA FUNCTIONALITY
// ============================================================
let cameraStream = null;

function openCamera() {
  const modal = document.getElementById('cameraModal');
  const video = document.getElementById('cameraVideo');
  const previewContainer = document.getElementById('photoPreviewContainer');
  
  if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
    navigator.mediaDevices.getUserMedia({ video: { facingMode: "environment" } })
      .then(function(stream) {
        cameraStream = stream;
        video.srcObject = stream;
        modal.classList.remove('hidden');
        previewContainer.style.display = 'none';
      })
      .catch(function(err) {
        console.error("Camera error:", err);
        alert("Could not access the camera. Please ensure you have granted permissions.");
      });
  } else {
    alert("Camera API is not supported in your browser.");
  }
}

function closeCamera() {
  if (cameraStream) {
    cameraStream.getTracks().forEach(track => track.stop());
    cameraStream = null;
  }
  document.getElementById('cameraModal').classList.add('hidden');
}

function takePhoto() {
  const video = document.getElementById('cameraVideo');
  const canvas = document.getElementById('cameraCanvas');
  const preview = document.getElementById('photoPreview');
  const previewContainer = document.getElementById('photoPreviewContainer');
  const fileInput = document.getElementById('prodImage');
  
  if (!cameraStream) return;

  canvas.width = video.videoWidth;
  canvas.height = video.videoHeight;
  
  const context = canvas.getContext('2d');
  context.drawImage(video, 0, 0, canvas.width, canvas.height);
  
  canvas.toBlob(function(blob) {
    const file = new File([blob], "camera_capture_" + Date.now() + ".jpg", { type: "image/jpeg" });
    const dataTransfer = new DataTransfer();
    dataTransfer.items.add(file);
    fileInput.files = dataTransfer.files;
    
    preview.src = URL.createObjectURL(blob);
    previewContainer.style.display = 'block';
    
    closeCamera();
  }, 'image/jpeg', 0.9);
}

function clearPhoto() {
  document.getElementById('photoPreviewContainer').style.display = 'none';
  document.getElementById('photoPreview').src = '';
  document.getElementById('prodImage').value = '';
}

function markImageForDeletion() {
  document.getElementById('existingImageContainer').style.display = 'none';
  document.getElementById('prodImageDeleted').value = '1';
}

function handleImageSelect(input) {
  const preview = document.getElementById('photoPreview');
  const previewContainer = document.getElementById('photoPreviewContainer');
  
  if (input.files && input.files[0]) {
    preview.src = URL.createObjectURL(input.files[0]);
    previewContainer.style.display = 'block';
    closeCamera();
  } else {
    clearPhoto();
  }
}

async function fetchBarcodeData() {
  const barcode = document.getElementById('prodBarcode').value.trim();
  if (!barcode) {
    alert('Please enter or scan a barcode first.');
    return;
  }

  // Show a toast or loading state
  showToast('Fetching product info...', 'info');

  try {
    const res = await fetch(`/shop/api/barcode-lookup/${barcode}`);
    if (res.ok) {
      const data = await res.json();
      if (data.found) {
        if (data.name) document.getElementById('prodName').value = data.name;
        if (data.brand) document.getElementById('prodBrand').value = data.brand;
        if (data.weight) document.getElementById('prodWeight').value = data.weight;
        showToast('Product data fetched successfully!', 'success');
      } else {
        showToast('Product not found in global databases.', 'error');
      }
    } else {
      showToast('Error looking up barcode.', 'error');
    }
  } catch (error) {
    console.error(error);
    showToast('Network error looking up barcode.', 'error');
  }
}

// ============================================================
// LOSS REPORTING
// ============================================================
function openLossModal(id) {
  const p = store.get('products').find(x => x.id == id);
  if (!p) return;
  document.getElementById('lossProdId').value = p.id;
  document.getElementById('lossPurchasePrice').value = p.purchase || 0;
  document.getElementById('lossQty').value = 1;
  document.getElementById('lossQty').max = p.stock || 0;
  calcLoss();
  document.getElementById('lossModal').classList.remove('hidden');
}

function closeLossModal() {
  document.getElementById('lossModal').classList.add('hidden');
}

function calcLoss() {
  const qty = parseFloat(document.getElementById('lossQty').value) || 0;
  const price = parseFloat(document.getElementById('lossPurchasePrice').value) || 0;
  document.getElementById('lossTotalAmount').value = (qty * price).toFixed(2);
}

async function submitLoss() {
  const id = document.getElementById('lossProdId').value;
  const qty = document.getElementById('lossQty').value;
  
  if (!id || !qty || qty <= 0) {
      toast('Please enter a valid quantity.', 'warning');
      return;
  }
  
  const p = store.get('products').find(x => x.id == id);
  if (p && qty > p.stock) {
      toast(`Maximum available stock is ${p.stock}`, 'warning');
      return;
  }

  const btn = event.target;
  const originalText = btn.innerHTML;
  btn.innerHTML = 'Processing...';
  btn.disabled = true;

  try {
      const formData = new FormData();
      formData.append('qty', qty);
      await api(`/shop/api/products/${id}/loss`, 'POST', formData);
      toast('Loss reported successfully and expense added.', 'success');
      closeLossModal();
      syncData(); // Refresh inventory data
  } catch (e) {
      toast(e.message || 'Error reporting loss', 'danger');
  } finally {
      btn.innerHTML = originalText;
      btn.disabled = false;
  }
}

// ============================================================
// FAST FOOD MATRIX
// ============================================================
window.ffState = {
  variations: {},
  addons: {}
};

function renderFastFoodMatrix() {
    const container = document.getElementById('fastFoodMatrixContainer');
    if (!container) return;

    // Get selected category ID from prodCategory dropdown
    const selectedCatId = parseInt(document.getElementById('prodCategory')?.value) || null;

    // Filter: show variation if cat_id is null (all categories) OR matches selected category
    const filteredVariations = (window.globalVariations || []).filter(v =>
        !v.cat_id || !selectedCatId || v.cat_id == selectedCatId
    );

    // Filter addons the same way
    const filteredAddons = (window.globalAddons || []).filter(a =>
        !a.cat_id || !selectedCatId || a.cat_id == selectedCatId
    );

    let html = `<h4 style="margin-bottom:10px; font-size:14px;">1. Product Variations (Compulsory)</h4>`;

    if (filteredVariations.length === 0) {
        html += `<p style="font-size:12px; color:var(--text-muted); margin-bottom:16px;">
            No variations found for this category. 
            <a href="/shop/variations" style="color:var(--primary);">Add variations →</a>
        </p>`;
    } else {
        // Variations
        html += `<div style="display:flex; flex-wrap:wrap; gap:15px; margin-bottom: 20px;">`;
        filteredVariations.forEach(v => {
            const isChecked = window.ffState.variations.hasOwnProperty(v.id);
            const price = isChecked ? window.ffState.variations[v.id] : '';
            html += `<div style="border: 1px solid var(--border); padding: 10px; border-radius: 6px; flex: 1; min-width: 150px; background: white;">
                <label style="display: flex; align-items: center; gap: 8px; font-weight: 500; margin-bottom: 8px; cursor: pointer;">
                    <input type="checkbox" onchange="toggleFFVar(${v.id}, this.checked)" ${isChecked ? 'checked' : ''}> ${v.name}
                </label>
                ${isChecked ? `<input type="number" class="input input-sm ff-var-price" placeholder="Base Price (PKR)" value="${price}" oninput="updateFFVarPrice(${v.id}, this.value)">` : ''}
            </div>`;
        });
        html += `</div>`;
    }

    // Addons
    html += `<h4 style="margin-bottom:10px; font-size:14px;">2. Add-ons (Optional)</h4>`;

    const selectedVarIds = Object.keys(window.ffState.variations);
    if (selectedVarIds.length === 0) {
        html += `<p style="font-size: 12px; color: var(--text-muted);">Please select at least one variation above to set add-on prices.</p>`;
    } else if (filteredAddons.length === 0) {
        html += `<p style="font-size:12px; color:var(--text-muted);">
            No add-ons found for this category.
            <a href="/shop/addons" style="color:var(--primary);">Add add-ons →</a>
        </p>`;
    } else {
        html += `<div style="display:flex; flex-direction:column; gap:10px;">`;
        filteredAddons.forEach(a => {
            const isChecked = window.ffState.addons.hasOwnProperty(a.id);
            html += `<div style="border: 1px solid var(--border); padding: 10px; border-radius: 6px; background: white;">
                <label style="display: flex; align-items: center; gap: 8px; font-weight: 500; margin-bottom: ${isChecked ? '10px' : '0'}; cursor: pointer;">
                    <input type="checkbox" onchange="toggleFFAddon(${a.id}, this.checked)" ${isChecked ? 'checked' : ''}> ${a.name}
                </label>`;

            if (isChecked) {
                html += `<div style="display:flex; flex-wrap:wrap; gap:10px; margin-left: 24px; padding-left: 10px; border-left: 2px solid var(--border-color);">`;
                selectedVarIds.forEach(vid => {
                    const varName = window.globalVariations.find(x => x.id == vid)?.name || 'Unknown';
                    const price = (window.ffState.addons[a.id] && window.ffState.addons[a.id][vid]) || '';
                    html += `<div style="flex:1; min-width:120px;">
                        <label style="font-size: 11px; color: var(--text-muted); display: block; margin-bottom: 4px;">Price for ${varName}</label>
                        <input type="number" class="input input-sm" placeholder="Price (PKR)" value="${price}" oninput="updateFFAddonPrice(${a.id}, ${vid}, this.value)">
                    </div>`;
                });
                html += `</div>`;
            }
            html += `</div>`;
        });
        html += `</div>`;
    }

    container.innerHTML = html;
}

window.toggleFFVar = function(id, checked) {
    if (checked) {
        window.ffState.variations[id] = '';
    } else {
        delete window.ffState.variations[id];
        Object.keys(window.ffState.addons).forEach(aid => {
            if(window.ffState.addons[aid]) delete window.ffState.addons[aid][id];
        });
    }
    renderFastFoodMatrix();
};

window.updateFFVarPrice = function(id, val) {
    window.ffState.variations[id] = val;
};

window.toggleFFAddon = function(id, checked) {
    if (checked) {
        window.ffState.addons[id] = {};
    } else {
        delete window.ffState.addons[id];
    }
    renderFastFoodMatrix();
};

window.updateFFAddonPrice = function(addonId, varId, val) {
    if (!window.ffState.addons[addonId]) window.ffState.addons[addonId] = {};
    window.ffState.addons[addonId][varId] = val;
};
