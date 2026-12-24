<!-- Purchase Order Modal -->
<div class="modal-overlay hidden" id="poModal">
  <div class="modal modal-lg">
    <div class="modal-header">
      <h3 id="poModalTitle">Add to Purchase</h3>
      <button class="modal-close" onclick="closePOModal()">✕</button>
    </div>
    <div class="modal-body">
      <input type="hidden" id="poId"/>
      <div class="form-grid">
        <div class="form-group" style="grid-column: span 2;">
          <label>Supplier Name</label>
          <input type="text" id="poSupplier" class="input" placeholder="e.g. Ali Traders"/>
        </div>
        <div class="form-group" style="grid-column: span 2;">
          <label>Select Product to Add</label>
          <div style="display:flex; gap:10px; position:relative;">
            <div class="custom-searchable-dropdown" style="flex:1; position:relative;">
              <input type="hidden" id="poProductSelect" value="" />
              <input type="text" id="poProductSearch" class="input" placeholder="Search by Code or type custom item name..." oninput="filterPoDropdown(this.value)" onclick="togglePoDropdown(true)" onblur="setTimeout(() => togglePoDropdown(false), 200)" onkeydown="if(event.key === 'Enter') { event.preventDefault(); addProdToPO(); }" autocomplete="off" style="width:100%;" />
              <div id="poProductDropdownList" style="display:none; position:absolute; top:100%; left:0; width:100%; max-height:200px; overflow-y:auto; background:#fff; border:1px solid var(--border); border-top:none; border-radius:0 0 6px 6px; z-index:100; box-shadow:0 4px 6px rgba(0,0,0,0.1);">
                <!-- options populated via JS -->
              </div>
            </div>
            <button class="btn btn-secondary" onclick="addProdToPO()">Add</button>
          </div>
        </div>
      </div>
      
      <div class="table-wrap" style="margin-top:20px;">
        <table class="table">
          <thead>
            <tr>
              <th>Product</th>
              <th width="80">Qty</th>
              <th width="120">Purchase Price</th>
              <th width="120">Sale Price</th>
              @if(isset($storeSetting) && $storeSetting->business_type === 'mobile')
              <th width="100">IMEI Setup</th>
              @endif
              <th width="120">Amount</th>
              <th width="60" class="text-right">✕</th>
            </tr>
          </thead>
          <tbody id="poItemsTbody">
            <!-- Items added here -->
          </tbody>
        </table>
      </div>

      <div class="form-grid" style="margin-top:20px;">
        <div class="form-group">
          <label>Total Amount (PKR)</label>
          <input type="number" id="poTotalAmount" class="input" readonly value="0"/>
        </div>
        <div class="form-group">
          <label>Paid Amount (PKR) *</label>
          <input type="number" id="poPaidAmount" class="input" min="0" value="0" oninput="calcPOTotal()"/>
        </div>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn" onclick="closePOModal()">Cancel</button>
      <button class="btn btn-primary" onclick="savePO()">Save Purchase Order</button>
    </div>
  </div>
</div>

<!-- View Purchase Order Modal -->
<div class="modal-overlay hidden" id="viewPoModal">
  <div class="modal modal-lg">
    <div class="modal-header">
      <h3>Purchase Order Details</h3>
      <button class="modal-close" onclick="closeViewPOModal()">✕</button>
    </div>
    <div class="modal-body">
      <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
        <div>
          <p class="text-sm text-gray">Supplier Name</p>
          <p id="viewPoSupplier" style="font-weight: 500; font-size: 16px;"></p>
        </div>
        <div>
          <p class="text-sm text-gray">Date</p>
          <p id="viewPoDate" style="font-weight: 500; font-size: 16px;"></p>
        </div>
      </div>
      
      <div class="table-wrap">
        <table class="table">
          <thead>
            <tr>
              <th>Product</th>
              <th width="100">Qty</th>
              <th width="150">Price/Unit</th>
              <th width="150">Amount</th>
            </tr>
          </thead>
          <tbody id="viewPoItemsTbody">
            <!-- Items added here -->
          </tbody>
        </table>
      </div>

      <div class="grid" style="grid-template-columns: 1fr 1fr 1fr; gap: 20px; margin-top: 20px; padding-top: 20px; border-top: 1px solid var(--border-color);">
        <div>
          <p class="text-sm text-gray">Total Amount</p>
          <p id="viewPoTotalAmount" style="font-weight: 600; font-size: 18px;"></p>
        </div>
        <div>
          <p class="text-sm text-gray">Paid Amount</p>
          <p id="viewPoPaidAmount" style="font-weight: 600; font-size: 18px; color: var(--success);"></p>
        </div>
        <div>
          <p class="text-sm text-gray">Remaining Amount</p>
          <p id="viewPoRemainingAmount" style="font-weight: 600; font-size: 18px; color: var(--danger);"></p>
        </div>
      </div>
    </div>
    <div class="modal-footer" style="justify-content: space-between;">
      <button class="btn btn-secondary" onclick="printPO()">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right:8px; vertical-align:middle;"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
        Print
      </button>
      <button class="btn" onclick="closeViewPOModal()">Close</button>
    </div>
  </div>
</div>

<!-- Expense Modal -->
<div class="modal-overlay hidden" id="expenseModal">
  <div class="modal">
    <div class="modal-header">
      <h3 id="expenseModalTitle">Add Expense</h3>
      <button class="modal-close" onclick="closeExpenseModal()">✕</button>
    </div>
    <div class="modal-body">
      <input type="hidden" id="expenseId"/>
      <div class="form-group"><label>Title *</label><input type="text" id="expenseTitle" class="input" placeholder="e.g. Electricity Bill" required/></div>
      <div class="form-group"><label>Amount (PKR) *</label><input type="number" id="expenseAmount" class="input" min="0" step="0.01" required/></div>
      <div class="form-group"><label>Date *</label><input type="date" id="expenseDate" class="input" required/></div>
      <div class="form-group"><label>Description</label><textarea id="expenseDescription" class="input" rows="3" placeholder="Optional details..."></textarea></div>
    </div>
    <div class="modal-footer">
      <button class="btn" onclick="closeExpenseModal()">Cancel</button>
      <button class="btn btn-primary" onclick="saveExpense()">Save Expense</button>
    </div>
  </div>
</div>

<!-- Product Modal -->
<div class="modal-overlay hidden" id="prodModal">
  <div class="modal modal-lg">
    <div class="modal-header">
      <h3 id="prodModalTitle">Add Product</h3>
      <button class="modal-close" onclick="closeProductModal()">✕</button>
    </div>
    <div class="modal-body">
      <input type="hidden" id="prodId"/>
      <div class="form-grid">
        <div class="form-group"><label>Product Name *</label><input type="text" id="prodName" class="input" placeholder="e.g. Product Name"/></div>
        <div class="form-group">
          <label>Category</label>
          <div style="display: flex; gap: 8px;">
            <select id="prodCategory" class="input" style="flex: 1;" onchange="if(typeof renderFastFoodMatrix === 'function') renderFastFoodMatrix()"><option value="">Select category</option></select>
            <button type="button" class="btn btn-outline" style="padding: 0 12px; font-size: 18px;" onclick="openCatModal()" title="Add Category">+</button>
          </div>
        </div>
        <div class="form-group module-field module-mobile"><label>Type *</label><select id="prodType" class="input"><option value="mobile">Mobile</option><option value="tablet">Tablet</option><option value="laptop">Laptop</option><option value="accessory">Accessory</option></select></div>
        <div class="form-group module-field module-mobile"><label>Condition *</label><select id="prodCondition" class="input"><option value="new">New</option><option value="used">Used</option><option value="refurbished">Refurbished</option></select></div>
        <div class="form-group"><label>Code</label><input type="text" id="prodCode" class="input" placeholder="Product Code (optional)"/></div>
        <div class="form-group">
          <label>Barcode</label>
          <div style="display: flex; gap: 8px;">
            <input type="text" id="prodBarcode" class="input" placeholder="Barcode (optional)" style="flex: 1;" onkeypress="if(event.key === 'Enter') { fetchBarcodeData(); event.preventDefault(); }"/>
            <button type="button" class="btn btn-outline" style="padding: 0 12px; height: 38px; display: flex; align-items: center; justify-content: center;" onclick="fetchBarcodeData()" title="Fetch Details from Barcode">
              <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12h4l3-9 5 18 3-9h5"/></svg>
            </button>
            <button type="button" class="btn btn-outline" style="padding: 0 12px; height: 38px; display: flex; align-items: center; justify-content: center;" onclick="generateRandomBarcode()" title="Auto Generate Barcode">
              <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 4 23 10 17 10"></polyline><polyline points="1 20 1 14 7 14"></polyline><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path></svg>
            </button>
          </div>
        </div>
        <div class="form-group module-field module-mobile" id="groupImei" style="grid-column: span 2;">
          <label>IMEI / Serial Numbers (Available)</label>
          <div id="groupImeiInner" style="max-height: 250px; overflow-y: auto; padding: 12px; border: 1px solid var(--border); border-radius: 6px; background: #fafafa; display: flex; flex-direction: column; gap: 10px;">
             <!-- populated dynamically by JS -->
          </div>
          <small style="color:var(--text-muted); font-size:11px; margin-top: 4px; display: block;">* For Dual-SIM devices, enter both IMEIs separated by a comma (e.g. 3589..., 3589...). Each box represents 1 physical Stock Unit.</small>
          
          <!-- Sold IMEIs Container -->
          <div id="groupImeiSold" style="display: none; margin-top: 15px;">
            <label style="color: var(--danger); font-size: 12px; margin-bottom: 5px; display: block;">Already Sold IMEIs</label>
            <div id="groupImeiSoldInner" style="max-height: 150px; overflow-y: auto; padding: 10px; border: 1px dashed var(--danger); border-radius: 6px; background: #fff5f5; display: flex; flex-direction: column; gap: 6px;">
               <!-- populated dynamically by JS -->
            </div>
          </div>
        </div>
        <div class="form-group"><label id="prodStockLabel">Stock Quantity</label><input type="number" id="prodStock" class="input" min="0" value="1" step="any" oninput="if(typeof renderImeiFields === 'function') renderImeiFields()"/><small id="prodStockHint" class="module-field module-cloth" style="display:none; color:var(--text-muted); font-size:11px; margin-top:4px;">Total meters (auto = Thaan × meters per thaan). Editable.</small></div>
        <div class="form-group module-field module-cosmetics module-garments module-shoes module-retail_grocery module-toys module-fast_food module-cloth"><label>Unit</label><select id="prodUnit" class="input"><option value="pcs">Pieces (pcs)</option><option value="meter">Meters (m)</option><option value="kg">Kilograms (kg)</option><option value="g">Grams (g)</option><option value="liters">Liters (L)</option></select></div>

        <!-- Cloth / Fabric Specific Fields -->
        <div class="form-group module-field module-cloth"><label>No. of Thaan (bolts)</label><input type="number" id="prodThanCount" class="input" min="0" step="any" placeholder="e.g. 10" oninput="if(typeof recalcClothStock==='function') recalcClothStock()"/></div>
        <div class="form-group module-field module-cloth"><label>Meters per Thaan</label><input type="number" id="prodMetersPerThan" class="input" min="0" step="any" placeholder="e.g. 50" oninput="if(typeof recalcClothStock==='function') recalcClothStock()"/></div>
        <div class="form-group module-field module-cloth"><label>Price per Suit (PKR)</label><input type="number" id="prodSuitPrice" class="input" min="0" step="0.01" placeholder="One suit ka rate"/></div>
        <div class="form-group module-field module-cloth"><label>Meters per Suit</label><input type="number" id="prodSuitMeters" class="input" min="0" step="any" value="3.5" placeholder="e.g. 3.5"/></div>

        <!-- Module Specific Fields -->
        <div class="form-group module-field module-cosmetics module-garments module-shoes module-retail_grocery"><label>Brand</label><input type="text" id="prodBrand" class="input" placeholder="e.g. Nike, L'Oreal"/></div>
        
        <div class="form-group module-field module-garments module-shoes"><label>Size</label><input type="text" id="prodSize" class="input" placeholder="e.g. XL, 42"/></div>
        
        <div class="form-group module-field module-cosmetics module-retail_grocery"><label>Weight / Volume</label><input type="text" id="prodWeight" class="input" placeholder="e.g. 500g, 1L"/></div>
        
        <div class="form-group module-field module-cosmetics module-retail_grocery"><label>Expiry Date</label><input type="date" id="prodExpiry" class="input"/></div>

        <div class="form-group module-field module-mobile module-garments module-shoes"><label>Color</label><input type="text" id="prodColor" class="input" placeholder="e.g. Space Black, Red"/></div>
        <div class="form-group module-field module-mobile" id="groupStorage"><label>Storage</label><input type="text" id="prodStorage" class="input" placeholder="e.g. 256GB"/></div>
        <div class="form-group"><label>Purchase Price (PKR)</label><input type="number" id="prodPurchase" class="input" min="0" step="0.01"/></div>
        <div class="form-group"><label id="prodSaleLabel">Sale Price (PKR) *</label><input type="number" id="prodSale" class="input" min="0" step="0.01"/></div>
        <div class="form-group"><label>Discount (PKR)</label><input type="number" id="prodDiscount" class="input" min="0" step="0.01" placeholder="Flat discount amount"/></div>
        
        <!-- Fast Food Specific Fields -->
        <div class="form-group module-field module-fast_food" style="display: none;">
            <label>Prepare Type *</label>
            <select id="prodPrepareType" class="input">
                <option value="made_to_order">Made to Order (No Stock Tracking)</option>
                <option value="readymade">Ready-made (Track Stock)</option>
            </select>
        </div>

        <!-- Fast Food Matrix Container -->
        <div class="form-group module-field module-fast_food" style="grid-column: span 2; display: none;">
            <div id="fastFoodMatrixContainer" style="background: #fafafa; border: 1px solid var(--border); border-radius: 6px; padding: 15px;">
                <!-- Dynamically populated by JS -->
            </div>
        </div>

        <div class="form-group"><label>Status *</label><select id="prodStatus" class="input"><option value="in_stock">In Stock</option><option value="sold">Sold</option><option value="in_repair">In Repair</option></select></div>
        <div class="form-group">
          <label>Sourced From (Buyer)</label>
          <div style="display: flex; gap: 8px;">
            <select id="prodBuyer" class="input" style="flex: 1;"><option value="">Select Customer (Optional)</option></select>
            <button type="button" class="btn btn-outline" style="padding: 0 12px; font-size: 18px;" onclick="openCustModal()" title="Add Customer">+</button>
          </div>
        </div>
        <div class="form-group">
          <label>Product Image</label>
          <div style="display: flex; gap: 8px; align-items: flex-start;">
            <div style="flex: 1;">
              <input type="file" id="prodImage" class="input" accept="image/*" onchange="handleImageSelect(this)"/>
              <div id="photoPreviewContainer" style="display: none; margin-top: 10px; position: relative; width: fit-content;">
                <img id="photoPreview" style="max-height: 120px; border-radius: 6px; border: 1px solid var(--border);" src="" alt="Preview">
                <button type="button" onclick="clearPhoto()" style="position: absolute; top: -8px; right: -8px; background: var(--danger); color: white; border: none; border-radius: 50%; width: 22px; height: 22px; cursor: pointer; font-size: 14px; display: flex; align-items: center; justify-content: center; line-height: 1;">×</button>
              </div>
              <div id="existingImageContainer" style="display: none; margin-top: 10px; position: relative; width: fit-content;">
                <img id="existingImagePreview" style="max-height: 120px; border-radius: 6px; border: 1px solid var(--border);" src="" alt="Current Image">
                <button type="button" onclick="markImageForDeletion()" style="position: absolute; top: -8px; right: -8px; background: var(--danger); color: white; border: none; border-radius: 50%; width: 22px; height: 22px; cursor: pointer; font-size: 14px; display: flex; align-items: center; justify-content: center; line-height: 1;" title="Delete current image">×</button>
              </div>
              <input type="hidden" id="prodImageDeleted" value="0">
            </div>
            <button type="button" class="btn btn-outline" style="padding: 0 12px; height: 38px; display: flex; align-items: center; justify-content: center;" onclick="openCamera()" title="Take Photo">
              <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path><circle cx="12" cy="13" r="4"></circle></svg>
            </button>
          </div>
        </div>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-ghost" onclick="closeProductModal()">Cancel</button>
      <button class="btn btn-primary" onclick="saveProduct()">Save Product</button>
    </div>
  </div>
</div>

<!-- Loss Modal -->
<div class="modal-overlay hidden" id="lossModal">
  <div class="modal modal-sm">
    <div class="modal-header">
      <h3 id="lossModalTitle">Report Loss</h3>
      <button class="modal-close" onclick="closeLossModal()">✕</button>
    </div>
    <div class="modal-body">
      <input type="hidden" id="lossProdId"/>
      <input type="hidden" id="lossPurchasePrice"/>
      <div class="form-group">
        <label>Quantity Lost *</label>
        <input type="number" id="lossQty" class="input" min="1" value="1" oninput="calcLoss()" required/>
      </div>
      <div class="form-group">
        <label>Total Loss Amount (PKR)</label>
        <input type="number" id="lossTotalAmount" class="input" readonly style="background-color: #f3f4f6; color: var(--danger); font-weight: bold;"/>
      </div>
      <p style="font-size: 12px; color: var(--text-muted); margin-top: 10px;">This will deduct the stock and automatically create an expense entry.</p>
    </div>
    <div class="modal-footer">
      <button class="btn btn-ghost" onclick="closeLossModal()">Cancel</button>
      <button class="btn btn-danger" onclick="submitLoss()">Confirm Loss</button>
    </div>
  </div>
</div>

<!-- Customer Modal -->
<div class="modal-overlay hidden" id="custModal">
  <div class="modal">
    <div class="modal-header">
      <h3 id="custModalTitle">Add Customer</h3>
      <button class="modal-close" onclick="closeCustModal()">✕</button>
    </div>
    <div class="modal-body">
      <input type="hidden" id="custId"/>
      <div class="form-grid">
        <div class="form-group"><label>Customer Name *</label><input type="text" id="custName" class="input"/></div>
        <div class="form-group"><label>Phone *</label><input type="text" id="custPhone" class="input"/></div>
        <div class="form-group"><label>CNIC Number</label><input type="text" id="custCnicNumber" class="input" placeholder="e.g. 12345-1234567-1"/></div>
        <div class="form-group">
          <label>Customer Photo</label>
          <div style="display:flex; gap:6px; align-items:stretch;">
            <input type="file" id="custPhoto" class="input" accept="image/*" style="flex:1; min-width:0;" onchange="renderPendingCustFiles('custPhoto')"/>
            <button type="button" class="btn btn-ghost" onclick="openCameraCapture('custPhoto', false, 'Customer Photo', 'user')" title="Take photo with camera" style="padding:0 12px; flex-shrink:0;"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path><circle cx="12" cy="13" r="4"></circle></svg></button>
          </div>
          <div id="custPhotoList" style="display:flex; gap:10px; flex-wrap:wrap; margin-top:10px;"></div>
          <div id="custPhotoPending" style="display:flex; gap:10px; flex-wrap:wrap; margin-top:10px;"></div>
        </div>
        <div class="form-group">
          <label>CNIC Front</label>
          <div style="display:flex; gap:6px; align-items:stretch;">
            <input type="file" id="custCnicFront" class="input" accept="image/*" style="flex:1; min-width:0;" onchange="renderPendingCustFiles('custCnicFront')"/>
            <button type="button" class="btn btn-ghost" onclick="openCameraCapture('custCnicFront', false, 'CNIC Front')" title="Take photo with camera" style="padding:0 12px; flex-shrink:0;"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path><circle cx="12" cy="13" r="4"></circle></svg></button>
          </div>
          <div id="custCnicFrontPending" style="display:flex; gap:10px; flex-wrap:wrap; margin-top:10px;"></div>
          <div id="custCnicFrontList" style="display:flex; gap:10px; flex-wrap:wrap; margin-top:10px;"></div>
        </div>
        <div class="form-group">
          <label>CNIC Back</label>
          <div style="display:flex; gap:6px; align-items:stretch;">
            <input type="file" id="custCnicBack" class="input" accept="image/*" style="flex:1; min-width:0;" onchange="renderPendingCustFiles('custCnicBack')"/>
            <button type="button" class="btn btn-ghost" onclick="openCameraCapture('custCnicBack', false, 'CNIC Back')" title="Take photo with camera" style="padding:0 12px; flex-shrink:0;"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path><circle cx="12" cy="13" r="4"></circle></svg></button>
          </div>
          <div id="custCnicBackPending" style="display:flex; gap:10px; flex-wrap:wrap; margin-top:10px;"></div>
          <div id="custCnicBackList" style="display:flex; gap:10px; flex-wrap:wrap; margin-top:10px;"></div>
        </div>
        <div class="form-group form-full">
          <label>Agreements Images</label>
          <div style="display:flex; gap:6px; align-items:stretch;">
            <input type="file" id="custAgreementsImages" class="input" accept="image/*" multiple style="flex:1; min-width:0;" onchange="renderPendingCustFiles('custAgreementsImages')"/>
            <button type="button" class="btn btn-ghost" onclick="openCameraCapture('custAgreementsImages', true, 'Agreement Images')" title="Take photo with camera" style="padding:0 12px; flex-shrink:0;"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path><circle cx="12" cy="13" r="4"></circle></svg></button>
          </div>
          <div id="custAgreementsImagesPending" style="display:flex; gap:10px; flex-wrap:wrap; margin-top:10px;"></div>
          <div id="custAgreementsList" style="display:flex; gap:10px; flex-wrap:wrap; margin-top:10px;"></div>
        </div>
        <div class="form-group form-full"><label>Address</label><textarea id="custAddress" class="input" rows="2"></textarea></div>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-ghost" onclick="closeCustModal()">Cancel</button>
      <button class="btn btn-primary" onclick="saveCustomer()">Save Customer</button>
    </div>
  </div>
</div>

<!-- Camera Capture Modal (used by Customer modal for CNIC / agreement photos) -->
<div class="modal-overlay hidden" id="cameraModal" style="z-index: 600;">
  <div class="modal" style="max-width: 640px;">
    <div class="modal-header">
      <h3 id="cameraModalTitle">Take Photo</h3>
      <button type="button" class="modal-close" onclick="closeCameraCapture()">✕</button>
    </div>
    <div class="modal-body">
      <div style="position:relative; background:#000; border-radius:8px; overflow:hidden; aspect-ratio: 4 / 3;">
        <video id="cameraVideo" autoplay playsinline muted style="width:100%; height:100%; object-fit:contain; display:block;"></video>
      </div>
      <canvas id="cameraCanvas" style="display:none;"></canvas>
      <div id="cameraShots" style="display:flex; gap:8px; flex-wrap:wrap; margin-top:10px;"></div>
      <small id="cameraHint" style="color:#6b7280; display:block; margin-top:6px;"></small>
    </div>
    <div class="modal-footer" style="justify-content:space-between;">
      <button type="button" class="btn btn-ghost" id="cameraSwitchBtn" onclick="switchCamera()">Switch Camera</button>
      <div style="display:flex; gap:8px;">
        <button type="button" class="btn btn-ghost" id="cameraDoneBtn" onclick="closeCameraCapture()">Cancel</button>
        <button type="button" class="btn btn-primary" id="cameraCaptureBtn" onclick="captureCameraPhoto()">Capture</button>
      </div>
    </div>
  </div>
</div>

<!-- Invoice Preview Modal -->
<div class="modal-overlay hidden" id="invoiceModal">
  <div class="modal modal-lg">
    <div class="modal-header">
      <h3>Invoice Preview</h3>
      <button class="modal-close" onclick="closeInvoiceModal()">✕</button>
    </div>
    <div class="modal-body" id="invoicePreview" style="background:#f0f0f0;padding:24px"></div>
    <div class="modal-footer">
      <button class="btn btn-ghost" onclick="closeInvoiceModal()">Close</button>
      <button class="btn btn-primary" onclick="printInvoice()">Print Invoice</button>
    </div>
  </div>
</div>

<!-- Confirm Modal -->
<div class="modal-overlay hidden" id="confirmModal" style="z-index: 99999;">
  <div class="modal modal-sm">
    <div class="modal-header">
      <h3>Confirm Delete</h3>
      <button class="modal-close" onclick="closeConfirmModal()">✕</button>
    </div>
    <div class="modal-body">
      <p id="confirmMsg">Are you sure you want to delete this item? This action cannot be undone.</p>
    </div>
    <div class="modal-footer">
      <button class="btn btn-ghost" onclick="closeConfirmModal()">Cancel</button>
      <button class="btn btn-danger" id="confirmOkBtn">Delete</button>
    </div>
  </div>
</div>
<!-- Category Modal -->
<div class="modal-overlay hidden" id="catModal">
  <div class="modal">
    <div class="modal-header">
      <h3 id="catModalTitle">Add Category</h3>
      <button class="modal-close" onclick="closeCatModal()">×</button>
    </div>
    <div class="modal-body">
      <input type="hidden" id="catId"/>
      <div class="form-grid">
        <div class="form-group"><label>Category Name *</label><input type="text" id="catName" class="input"/></div>
        <div class="form-group"><label>Color Code</label><input type="color" id="catColor" class="input" style="height: 40px; padding: 2px;" value="#3b82f6"/></div>
        <div class="form-group form-full"><label>Description</label><textarea id="catDesc" class="input" rows="2"></textarea></div>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-ghost" onclick="closeCatModal()">Cancel</button>
      <button class="btn btn-primary" onclick="saveCategory()">Save Category</button>
    </div>
  </div>
</div>

<!-- Variation Modal -->
<div class="modal-overlay hidden" id="varModal">
  <div class="modal">
    <div class="modal-header">
      <h3 id="varModalTitle">Add Variation</h3>
      <button class="modal-close" onclick="closeVarModal()">×</button>
    </div>
    <form action="{{ route('shop.variations.store') }}" method="POST">
      @csrf
      <div class="modal-body">
        <div class="form-grid">
          <div class="form-group form-full"><label>Variation Name *</label><input type="text" name="name" class="input" placeholder="e.g. Small, Medium..." required/></div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" onclick="closeVarModal()">Cancel</button>
        <button type="submit" class="btn btn-primary">Save Variation</button>
      </div>
    </form>
  </div>
</div>

<!-- Addon Modal -->
<div class="modal-overlay hidden" id="addonModal">
  <div class="modal">
    <div class="modal-header">
      <h3 id="addonModalTitle">Add Add-on</h3>
      <button class="modal-close" onclick="closeAddonModal()">×</button>
    </div>
    <form action="{{ route('shop.addons.store') }}" method="POST">
      @csrf
      <div class="modal-body">
        <div class="form-grid">
          <div class="form-group form-full"><label>Add-on Name *</label><input type="text" name="name" class="input" placeholder="e.g. Extra Cheese..." required/></div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" onclick="closeAddonModal()">Cancel</button>
        <button type="submit" class="btn btn-primary">Save Add-on</button>
      </div>
    </form>
  </div>
</div>

<!-- Ledger Modal -->
<div class="modal-overlay hidden" id="ledgerModal">
  <div class="modal modal-lg">
    <div class="modal-header" style="display: flex; justify-content: space-between; align-items: center;">
      <div style="display: flex; align-items: center; gap: 15px;">
          <h3 id="ledgerModalTitle" style="margin: 0;">Customer Ledger</h3>
          <span id="ledgerModalStatus" style="font-size: 14px; font-weight: 600; padding: 4px 10px; border-radius: 4px;"></span>
      </div>
      <div style="display: flex; align-items: center; gap: 10px;">
        <button class="btn btn-secondary btn-sm" onclick="printCustomerLedger()">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right:5px; vertical-align:middle;"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
          Print Ledger
        </button>
        <button class="modal-close" onclick="closeLedgerModal()" style="position: static;">×</button>
      </div>
    </div>
    <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
      
      <!-- Add Entry Form -->
      <style>
        .ledger-form-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; align-items: end; }
        @media (max-width: 768px) { .ledger-form-grid { grid-template-columns: 1fr; } }
      </style>
      <div class="card" style="margin-bottom: 20px; padding: 15px; background: #f9fafb; border: 1px solid #e5e7eb;">
        <h4 style="margin-bottom: 10px; font-size: 14px; font-weight: 600;">Add New Entry</h4>
        <form onsubmit="addLedgerEntry(event)" class="ledger-form-grid">
            <div class="form-group mb-0">
                <label>Date & Time</label>
                <input type="datetime-local" id="ledgerDate" class="input input-sm" required>
            </div>
            <div class="form-group mb-0">
                <label>Type</label>
                <select id="ledgerType" class="input input-sm" required>
                    <option value="Payment">Payment</option>
                    <option value="Sale">Sale</option>
                    <option value="Refund">Refund</option>
                    <option value="Opening Balance">Opening Balance</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <div class="form-group mb-0">
                <label>Debit (They Owe)</label>
                <input type="number" id="ledgerDebit" class="input input-sm" step="0.01" min="0">
            </div>
            <div class="form-group mb-0">
                <label>Credit (They Paid)</label>
                <input type="number" id="ledgerCredit" class="input input-sm" step="0.01" min="0">
            </div>
            <div class="form-group mb-0">
                <label>Note</label>
                <input type="text" id="ledgerNote" class="input input-sm" placeholder="Optional notes">
            </div>
            <div class="form-group mb-0">
                <label>Payment Proof</label>
                <input type="file" id="ledgerProof" class="input input-sm" accept="image/*">
            </div>
            <div class="form-group mb-0" style="grid-column: 1 / -1; display: flex; justify-content: flex-end;">
                <button type="submit" id="ledgerSubmitBtn" class="btn btn-primary btn-sm" style="width: 200px;">Add Entry</button>
            </div>
        </form>
      </div>

      <!-- Ledger Table -->
      <div class="table-wrap">
        <table class="table">
          <thead>
            <tr>
              <th>Date</th>
              <th>Proof</th>
              <th>Type</th>
              <th>Debit</th>
              <th>Credit</th>
              <th>Balance</th>
              <th>Note</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody id="ledgerTbody">
            <!-- Entries loaded via JS -->
          </tbody>
        </table>
      </div>

    </div>
    <div class="modal-footer">
      <button class="btn btn-ghost" onclick="closeLedgerModal()">Close</button>
    </div>
  </div>
</div>

<!-- Product Sales Modal -->
<div class="modal-overlay hidden" id="prodSalesModal">
  <div class="modal modal-lg">
    <div class="modal-header">
      <h3 id="prodSalesModalTitle">Product Sales History</h3>
      <button class="modal-close" onclick="closeProdSalesModal()">×</button>
    </div>
    <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
      <div class="table-wrap">
        <table class="table">
          <thead>
            <tr>
              <th>Date</th>
              <th>Order #</th>
              <th>Type</th>
              <th>Customer</th>
              <th>Qty</th>
              <th class="text-right">Price</th>
              <th class="text-right">Total</th>
              <th class="text-center">Action</th>
            </tr>
          </thead>
          <tbody id="prodSalesTbody">
            <!-- Entries loaded via JS -->
          </tbody>
          <tfoot id="prodSalesTfoot" style="font-weight: bold; background: #f9fafb;">
            <!-- Totals loaded via JS -->
          </tfoot>
        </table>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-ghost" onclick="closeProdSalesModal()">Close</button>
    </div>
  </div>
</div>

<!-- Refund Item Modal (for partial / IMEI / multi-qty refund) -->
<div class="modal-overlay hidden" id="refundItemModal" style="z-index: 1050;">
  <div class="modal modal-md">
    <div class="modal-header" style="border-bottom: 1px solid var(--border); padding: 14px 20px;">
      <div>
        <h3 id="refundModalTitle" style="margin: 0; font-size: 16px; font-weight: 700; color: #111827;">Refund Item</h3>
        <p id="refundModalSubtitle" style="margin: 2px 0 0; font-size: 12px; color: #6b7280;">Select quantity or IMEI to refund</p>
      </div>
      <button class="modal-close" onclick="closeRefundItemModal()">×</button>
    </div>
    <div class="modal-body" style="padding: 20px;">
      <!-- Hidden inputs -->
      <input type="hidden" id="refundItemId" value="" />
      <input type="hidden" id="refundOrderId" value="" />
      <input type="hidden" id="refundProdId" value="" />
      <input type="hidden" id="refundMaxQty" value="1" />
      <input type="hidden" id="refundUnitPrice" value="0" />

      <!-- Section A: If product has IMEIs -->
      <div id="refundImeiSection" style="display: none;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
          <label style="font-weight: 600; font-size: 13px; color: #374151; margin: 0;">Select Sold IMEIs to Refund:</label>
          <button type="button" class="btn btn-xs btn-outline" onclick="toggleSelectAllRefundImeis()" id="btnSelectAllRefundImeis" style="padding: 2px 8px; font-size: 11px;">Select All</button>
        </div>
        <div id="refundImeiList" style="max-height: 200px; overflow-y: auto; padding: 10px; border: 1px solid var(--border); border-radius: 6px; background: #fafafa; display: flex; flex-direction: column; gap: 8px;">
          <!-- Dynamically populated checkboxes -->
        </div>
        <small style="color: #6b7280; font-size: 11px; margin-top: 6px; display: block;">* Each checked IMEI will be returned to stock and refunded from this invoice.</small>
      </div>

      <!-- Section B: If product does NOT have IMEIs (Quantity input) -->
      <div id="refundQtySection" style="display: none;">
        <label style="font-weight: 600; font-size: 13px; color: #374151; margin-bottom: 6px; display: block;">Enter Quantity to Refund:</label>
        <div style="display: flex; gap: 10px; align-items: center;">
          <input type="number" id="refundQtyInput" class="input" min="1" step="1" value="1" style="font-size: 15px; font-weight: 600; width: 140px;" oninput="updateRefundSummary()" />
          <button type="button" class="btn btn-outline btn-sm" onclick="setRefundAllQty()">Refund All</button>
        </div>
        <small id="refundQtyHelp" style="color: #6b7280; font-size: 11px; margin-top: 6px; display: block;">Max available to refund: 2</small>
      </div>

      <!-- Summary banner -->
      <div style="margin-top: 20px; background: #fff5f5; border: 1px solid #fecaca; border-radius: 8px; padding: 12px 16px; display: flex; justify-content: space-between; align-items: center;">
        <div>
          <span style="font-size: 12px; color: #991b1b; font-weight: 600; display: block;">Selected for Refund</span>
          <span id="refundSummaryQty" style="font-size: 14px; font-weight: 700; color: #dc2626;">0 item(s)</span>
        </div>
        <div style="text-align: right;">
          <span style="font-size: 12px; color: #991b1b; font-weight: 600; display: block;">Refund Amount</span>
          <span id="refundSummaryAmount" style="font-size: 16px; font-weight: 700; color: #dc2626;">PKR 0.00</span>
        </div>
      </div>
    </div>
    <div class="modal-footer" style="border-top: 1px solid var(--border); padding: 12px 20px; display: flex; justify-content: flex-end; gap: 10px;">
      <button type="button" class="btn btn-ghost" onclick="closeRefundItemModal()">Cancel</button>
      <button type="button" class="btn btn-danger" id="btnConfirmRefund" onclick="submitRefundItem()" style="padding: 8px 18px; font-weight: 600;">Confirm Refund</button>
    </div>
  </div>
</div>

<!-- Installment Setup Modal -->
<div class="modal-overlay hidden" id="installmentModal">
  <div class="modal modal-md">
    <div class="modal-header">
      <h3>Installment Setup</h3>
      <button class="modal-close" onclick="closeInstallmentModal()">×</button>
    </div>
    <div class="modal-body" style="display: flex; flex-wrap: wrap; margin: 0 -10px;">
      <div class="form-group" style="width: 50%; padding: 0 10px; margin-bottom: 15px;">
        <label>Total Amount</label>
        <input type="number" id="instTotal" class="input" oninput="calcInstallment()">
      </div>
      <div class="form-group" style="width: 50%; padding: 0 10px; margin-bottom: 15px;">
        <label>Interest (%)</label>
        <input type="number" id="instPercentage" class="input" value="0" min="0" oninput="applyInstallmentPercentage()">
      </div>
      <div class="form-group" style="width: 50%; padding: 0 10px; margin-bottom: 15px;">
        <label>Advance Payment (Down Payment)</label>
        <input type="number" id="instAdvance" class="input" oninput="calcInstallment()">
      </div>
      <div class="form-group" style="width: 50%; padding: 0 10px; margin-bottom: 15px;">
        <label>Remaining Amount</label>
        <input type="number" id="instRemaining" class="input" readonly>
      </div>
      <div class="form-group" style="width: 50%; padding: 0 10px; margin-bottom: 15px;">
        <label>Number of Months</label>
        <input type="number" id="instMonths" class="input" value="1" min="1" oninput="calcInstallment()">
      </div>
      <div class="form-group" style="width: 50%; padding: 0 10px; margin-bottom: 15px;">
        <label>Monthly Installment</label>
        <input type="number" id="instMonthlyAmount" class="input" readonly>
      </div>
      <div class="form-group" style="width: 50%; padding: 0 10px; margin-bottom: 15px;">
        <label>Payment Day (1-30)</label>
        <input type="number" id="instPaymentDay" class="input" value="10" min="1" max="30" required oninput="fillInstallmentStartSelect('instStartAfter', null, this.value, 'auto')">
      </div>
      <div class="form-group" style="width: 50%; padding: 0 10px; margin-bottom: 15px;">
        <label>Installment Start</label>
        <select id="instStartAfter" class="input"></select>
        <small style="color:#6b7280;">First monthly installment date</small>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-ghost" onclick="closeInstallmentModal()">Cancel</button>
      <button class="btn btn-primary" onclick="confirmInstallment()">Confirm & Checkout</button>
    </div>
  </div>
</div>

<!-- Print Barcode Modal -->
<div class="modal-overlay hidden" id="printBarcodeModal" style="z-index: 10000;">
  <div class="modal modal-sm">
    <div class="modal-header">
      <h3>Print Barcode</h3>
      <button class="modal-close" onclick="closePrintBarcodeModal()">×</button>
    </div>
    <div class="modal-body">
      <div style="text-align: center; margin-bottom: 20px; background: #fff; padding: 10px; border-radius: 8px; border: 1px solid var(--border);">
        <svg id="printBarcodePreview"></svg>
        <div id="printBarcodeText" style="font-family: var(--mono); font-size: 14px; margin-top: 5px; font-weight: bold;"></div>
      </div>
      <div class="form-group">
        <label>Number of Copies</label>
        <input type="number" id="printBarcodeCopies" class="input" value="1" min="1">
      </div>
      <input type="hidden" id="printBarcodeValue">
    </div>
    <div class="modal-footer">
      <button class="btn btn-ghost" onclick="closePrintBarcodeModal()">Cancel</button>
      <button class="btn btn-primary" onclick="confirmPrintBarcode()">Print</button>
    </div>
  </div>
</div>

<!-- Camera Modal -->
<div class="modal-overlay hidden" id="cameraModal" style="z-index: 9999;">
  <div class="modal" style="max-width: 500px; padding: 0; overflow: hidden; background: #000;">
    <div style="position: absolute; top: 10px; right: 10px; z-index: 10;">
      <button class="modal-close" onclick="closeCamera()" style="background: rgba(255,255,255,0.2); color: white; border-radius: 50%; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; font-size: 20px;">×</button>
    </div>
    <video id="cameraVideo" style="width: 100%; max-height: 70vh; background: #000; display: block; object-fit: contain;" autoplay playsinline></video>
    <canvas id="cameraCanvas" style="display: none;"></canvas>
    <div style="padding: 15px; display: flex; justify-content: center; gap: 15px; background: #111;">
      <button type="button" class="btn btn-primary" onclick="takePhoto()" style="padding: 10px 24px; font-size: 15px;">Capture</button>
      <button type="button" class="btn btn-outline" onclick="closeCamera()" style="padding: 10px 24px; font-size: 15px; background: white; color: var(--text);">Cancel</button>
    </div>
  </div>
</div>
<!-- Load JsBarcode for generating previews and print -->
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>

<!-- Onboarding Module Modal -->
<div class="modal-overlay hidden" id="selectModuleModal" style="z-index: 99999; backdrop-filter: blur(5px);">
  <div class="modal">
    <div class="modal-header">
      <h3>Select Your Business Type</h3>
    </div>
    <div class="modal-body">
      <p style="margin-bottom: 15px; color: var(--text-dark);">Welcome! Please select your business type to configure the system.</p>
      <div class="form-group">
        <select id="onboardingBusinessType" class="input">
            <option value="mobile">Mobile & Electronics (IMEIs, Serial Numbers)</option>
            <option value="cosmetics">Cosmetics (Brands, Weights)</option>
            <option value="garments">Garments (Sizes, Materials)</option>
            <option value="shoes">Shoes (Sizes, Brands)</option>
            <option value="retail_grocery">Retail & Groceries</option>
            <option value="toys">Toy Store</option>
            <option value="fast_food">Fast Food</option>
        </select>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-primary" onclick="saveOnboardingModule()" style="width: 100%;">Continue</button>
    </div>
  </div>
</div>

<!-- Global Search Modal -->
<div class="modal-overlay hidden" id="globalSearchModal" style="z-index: 10000;">
  <div class="modal">
    <div class="modal-header">
      <h3>Search Invoice or Code</h3>
      <button class="modal-close" onclick="document.getElementById('globalSearchModal').classList.add('hidden')">×</button>
    </div>
    <div class="modal-body">
      <div class="form-group">
        <label>Enter your invoice number or code number</label>
        <input type="text" id="globalSearchInput" class="input" placeholder="Scan barcode or type code..." onkeydown="if(event.key === 'Enter') { processGlobalBarcode(this.value); document.getElementById('globalSearchModal').classList.add('hidden'); this.value = ''; }">
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-ghost" onclick="document.getElementById('globalSearchModal').classList.add('hidden')">Cancel</button>
      <button class="btn btn-primary" onclick="processGlobalBarcode(document.getElementById('globalSearchInput').value); document.getElementById('globalSearchModal').classList.add('hidden'); document.getElementById('globalSearchInput').value = '';">Search</button>
    </div>
  </div>
</div>
