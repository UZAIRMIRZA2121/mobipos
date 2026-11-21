<?php $__env->startSection('content'); ?>
<main class="page-content">
<div class="page" style="padding: 20px; overflow-y: auto;">
    <div style="display: flex; gap: 20px; flex-wrap: wrap; margin-bottom: 20px;">
        <div class="card" style="flex: 1; min-width: 300px; margin-bottom: 0;">
            <div class="card-header" style="display:flex; justify-content:space-between; align-items:center;">
                <h3 style="margin: 0;">Installment Plan Details - Order #<?php echo e($installment->order_id); ?></h3>
                <div style="display: flex; gap: 10px; align-items: center;">
                    <a href="<?php echo e(route('shop.installments.print', $installment->id)); ?>" target="_blank" class="btn btn-outline" style="border: 1px solid #d1d5db; background:#fff; color:#374151; display:flex; align-items:center; gap:6px; font-weight:500;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
                        Print Plan
                    </a>
                    <a href="<?php echo e(route('shop.installments.index')); ?>" class="btn btn-ghost">Back to List</a>
                </div>
            </div>
            <div class="card-body" style="padding: 20px;">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px;">
                    <div class="form-group">
                        <label>Total Amount</label>
                        <p>
                            <strong>PKR <?php echo e(number_format($installment->total_amount, 2)); ?></strong>
                            <?php if($installment->interest_percentage > 0): ?>
                                <br>
                                <span style="font-size: 12px; color: #6b7280;">Base: PKR <?php echo e(number_format($installment->actual_price, 2)); ?></span>
                                <br>
                                <span style="font-size: 12px; color: #6b7280;">Interest: <?php echo e($installment->interest_percentage); ?>%</span>
                            <?php endif; ?>
                        </p>
                    </div>
                    <div class="form-group">
                        <label>Down Payment (Advance)</label>
                        <p><strong>PKR <?php echo e(number_format($installment->down_payment, 2)); ?></strong></p>
                    </div>
                    <div class="form-group">
                        <label>Agreed Monthly Installment</label>
                        <p><strong>PKR <?php echo e(number_format($installment->agreed_monthly_amount, 2)); ?></strong></p>
                    </div>
                    <div class="form-group">
                        <label>Total Paid So Far</label>
                        <p><strong>PKR <?php echo e(number_format($totalPaid, 2)); ?></strong></p>
                    </div>
                    <div class="form-group">
                        <label>Remaining Balance</label>
                        <p><strong style="color: <?php echo e($remaining > 0 ? 'var(--danger)' : 'var(--success)'); ?>;">PKR <?php echo e(number_format($remaining, 2)); ?></strong></p>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <p>
                            <span class="badge <?php echo e($installment->status === 'Completed' ? 'badge-success' : ($installment->status === 'Refunded' ? 'badge-danger' : 'badge-warning')); ?>">
                                <?php echo e($installment->status); ?>

                            </span>
                        </p>
                    </div>
                    <div class="form-group" style="grid-column: 1 / -1; margin-top: 10px;">
                        <label>Product(s) Detail</label>
                        <div style="margin-top: 5px;">
                            <?php if($installment->order && $installment->order->items): ?>
                                <?php $__currentLoopData = $installment->order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <span style="display: inline-block; background: <?php echo e($item->is_refunded ? '#fee2e2' : '#f3f4f6'); ?>; padding: 6px 10px; border-radius: 4px; font-size: 13px; margin-right: 5px; margin-bottom: 5px;">
                                        <?php if($item->is_refunded): ?>
                                            <span style="color:#dc2626; font-weight:bold; font-size:10px; margin-right:4px;">[REFUNDED]</span>
                                        <?php endif; ?>
                                        <strong <?php if($item->is_refunded): ?> style="text-decoration: line-through;" <?php endif; ?>><?php echo e($item->product->name ?? 'Unknown Product'); ?></strong>
                                        <?php if($item->product && $item->product->code): ?>
                                            - Code: <?php echo e($item->product->code); ?>

                                        <?php elseif($item->product && $item->product->barcode): ?>
                                            - Code: <?php echo e($item->product->barcode); ?>

                                        <?php endif; ?>
                                        <?php if(!empty($item->imeis)): ?>
                                            - IMEI: <?php echo e($item->imeis); ?>

                                        <?php elseif(!empty($item->imei_number)): ?>
                                            - IMEI: <?php echo e($item->imei_number); ?>

                                        <?php elseif($item->product && !empty($item->product->imei_serial)): ?>
                                            - IMEI: <?php echo e($item->product->imei_serial); ?>

                                        <?php endif; ?>
                                    </span>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card" style="flex: 1; min-width: 300px; margin-bottom: 0;">
            <div class="card-header">
                <h3 style="margin: 0;">Customer Details</h3>
            </div>
            <div class="card-body" style="padding: 20px;">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px;">
                    <div class="form-group">
                        <label>Name</label>
                        <p><strong><?php echo e($installment->customer->name ?? 'N/A'); ?></strong></p>
                    </div>
                    <div class="form-group">
                        <label>Phone</label>
                        <p><strong><?php echo e($installment->customer->phone ?? 'N/A'); ?></strong></p>
                    </div>
                    <div class="form-group">
                        <label>CNIC Number</label>
                        <p><strong><?php echo e($installment->customer->cnic_number ?? 'N/A'); ?></strong></p>
                    </div>
                    <div class="form-group" style="grid-column: 1 / -1;">
                        <label>Address</label>
                        <p><strong><?php echo e($installment->customer->address ?? 'N/A'); ?></strong></p>
                    </div>
                    <?php if(!empty($installment->customer->cnic_front) || !empty($installment->customer->cnic_back)): ?>
                    <div class="form-group" style="grid-column: 1 / -1;">
                        <label>CNIC Images</label>
                        <div style="display: flex; gap: 10px; margin-top: 5px;">
                            <?php if(!empty($installment->customer->cnic_front)): ?>
                                <a href="<?php echo e(asset('storage/' . $installment->customer->cnic_front)); ?>" target="_blank">
                                    <img src="<?php echo e(asset('storage/' . $installment->customer->cnic_front)); ?>" style="width: 80px; height: 50px; object-fit: cover; border-radius: 4px; border: 1px solid #ccc;">
                                </a>
                            <?php endif; ?>
                            <?php if(!empty($installment->customer->cnic_back)): ?>
                                <a href="<?php echo e(asset('storage/' . $installment->customer->cnic_back)); ?>" target="_blank">
                                    <img src="<?php echo e(asset('storage/' . $installment->customer->cnic_back)); ?>" style="width: 80px; height: 50px; object-fit: cover; border-radius: 4px; border: 1px solid #ccc;">
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                    <?php if(!empty($installment->customer->agreements_images) && is_array($installment->customer->agreements_images)): ?>
                    <div class="form-group" style="grid-column: 1 / -1;">
                        <label>Agreement Images</label>
                        <div style="display: flex; gap: 10px; margin-top: 5px; flex-wrap: wrap;">
                            <?php $__currentLoopData = $installment->customer->agreements_images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <a href="<?php echo e(asset('storage/' . $img)); ?>" target="_blank">
                                    <img src="<?php echo e(asset('storage/' . $img)); ?>" style="width: 80px; height: 50px; object-fit: cover; border-radius: 4px; border: 1px solid #ccc;">
                                </a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>



    <div class="pos-bottom-row" style="gap: 20px;">
        <!-- Left: Payment History -->
        <div class="card" style="flex: 2;">
            <div class="card-header">
                <h3 style="margin: 0;">Payment History</h3>
            </div>
            <div class="card-body" style="padding: 20px;">
                <div class="table-wrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Amount</th>
                                <th>Method</th>
                                <th>Notes</th>
                                <th style="width: 80px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Down Payment is conceptually the first payment -->
                            <?php if($installment->down_payment > 0): ?>
                            <tr>
                                <td><?php echo e($installment->created_at->format('Y-m-d')); ?></td>
                                <td>PKR <?php echo e(number_format($installment->down_payment, 2)); ?></td>
                                <td><?php echo e(ucfirst($installment->order->payment_method ?? 'cash')); ?></td>
                                <td>Advance / Down Payment</td>
                                <td>
                                    <div style="display:flex; gap:5px;">
                                        <button type="button" class="action-btn print" style="background:#f3f4f6; color:#4b5563; border:none; cursor:pointer;" onclick="printOrderInvoice(<?php echo e($installment->order_id); ?>)" title="Print Invoice">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endif; ?>

                            <!-- Monthly Payments -->
                            <?php $__empty_1 = true; $__currentLoopData = $installment->payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><?php echo e(\Carbon\Carbon::parse($payment->payment_date)->format('Y-m-d')); ?></td>
                                <td>PKR <?php echo e(number_format($payment->amount, 2)); ?></td>
                                <td><?php echo e(ucfirst($payment->payment_method)); ?></td>
                                <td><?php echo e($payment->notes); ?></td>
                                <td>
                                    <div style="display:flex; gap:5px;">
                                        <button type="button" class="action-btn print" style="background:#f3f4f6; color:#4b5563; border:none; cursor:pointer;" onclick="printPayment(<?php echo e($payment->id); ?>)" title="Print Receipt">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
                                        </button>
                                        <button type="button" class="action-btn edit" style="background:#e0f2fe; color:#0284c7; border:none; cursor:pointer;" onclick="openEditPaymentModal(<?php echo e($payment->id); ?>, '<?php echo e(\Carbon\Carbon::parse($payment->payment_date)->format('Y-m-d')); ?>', <?php echo e($payment->amount); ?>, '<?php echo e(addslashes($payment->notes)); ?>')" title="Edit Payment">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                                        </button>
                                        <button type="button" class="action-btn delete" style="background:#fee2e2; color:#dc2626; border:none; cursor:pointer;" onclick="deletePayment(<?php echo e($payment->id); ?>)" title="Delete Payment">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="5" class="text-center" style="color:#6b7280;">No monthly payments received yet.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Right: Receive Payment Form -->
        <div class="card" style="flex: 1;">
            <div class="card-header">
                <h3 style="margin: 0;">Receive Payment</h3>
            </div>
            <div class="card-body" style="padding: 20px;">
                <?php if($installment->status === 'Refunded'): ?>
                    <div style="padding:20px; background:#fee2e2; color:#991b1b; border-radius:8px; text-align:center; font-weight:600;">
                        This installment plan has been refunded. No further payments can be recorded.
                    </div>
                <?php elseif($installment->status === 'Completed' || $remaining <= 0): ?>
                    <div style="padding:20px; background:#d1fae5; color:#065f46; border-radius:8px; text-align:center;">
                        This installment plan is fully paid!
                    </div>
                <?php else: ?>
                    <form action="<?php echo e(route('shop.installments.addPayment', $installment->id)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <div class="row" style="display: flex; flex-wrap: wrap; margin: 0 -10px;">
                            <div class="col-6 form-group" style="width: 50%; padding: 0 10px; margin-bottom: 15px;">
                                <label>Payment Date</label>
                                <input type="date" name="payment_date" class="input" value="<?php echo e(date('Y-m-d')); ?>" required>
                            </div>
                            <div class="col-6 form-group" style="width: 50%; padding: 0 10px; margin-bottom: 15px;">
                                <label>Amount (PKR)</label>
                                <input type="number" name="amount" class="input" value="<?php echo e($installment->agreed_monthly_amount); ?>" max="<?php echo e($remaining); ?>" step="0.01" required>
                                <small style="color:#6b7280;">Max remaining: PKR <?php echo e(number_format($remaining, 2)); ?></small>
                            </div>
                            <div class="col-6 form-group" style="width: 50%; padding: 0 10px; margin-bottom: 15px;">
                                <label>Payment Method</label>
                                <select name="payment_method" class="input" required>
                                    <option value="cash">Cash</option>
                                    <option value="card">Card</option>
                                    <option value="online">Online Transfer</option>
                                </select>
                            </div>
                            <div class="col-6 form-group" style="width: 50%; padding: 0 10px; margin-bottom: 15px;">
                                <label>Notes (Optional)</label>
                                <input type="text" name="notes" class="input" placeholder="e.g. Month 1 Installment">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary" style="width: 100%;">Record Payment</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
</main>

<!-- Edit Payment Modal -->
<div class="modal-overlay hidden" id="editPaymentModal">
  <div class="modal modal-sm">
    <div class="modal-header">
      <h3>Edit Payment</h3>
      <button class="modal-close" onclick="closeEditPaymentModal()">×</button>
    </div>
    <div class="modal-body">
      <input type="hidden" id="editPaymentId">
      
      <div class="form-group" style="margin-bottom: 15px;">
        <label>Payment Date</label>
        <input type="date" id="editPaymentDate" class="input" required>
      </div>
      
      <div class="form-group" style="margin-bottom: 15px;">
        <label>Amount (PKR)</label>
        <input type="number" id="editPaymentAmount" class="input" min="1" step="0.01" required>
      </div>
      
      <div class="form-group" style="margin-bottom: 15px;">
        <label>Notes</label>
        <input type="text" id="editPaymentNotes" class="input">
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-ghost" onclick="closeEditPaymentModal()">Cancel</button>
      <button class="btn btn-primary" id="btnSubmitEditPayment" onclick="submitEditPayment()">Save Changes</button>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
    function openEditPaymentModal(id, date, amount, notes) {
        document.getElementById('editPaymentId').value = id;
        document.getElementById('editPaymentDate').value = date;
        document.getElementById('editPaymentAmount').value = amount;
        document.getElementById('editPaymentNotes').value = notes;
        document.getElementById('editPaymentModal').classList.remove('hidden');
    }

    function closeEditPaymentModal() {
        document.getElementById('editPaymentModal').classList.add('hidden');
    }

    async function submitEditPayment() {
        const id = document.getElementById('editPaymentId').value;
        const date = document.getElementById('editPaymentDate').value;
        const amount = document.getElementById('editPaymentAmount').value;
        const notes = document.getElementById('editPaymentNotes').value;
        
        const payload = {
            payment_date: date,
            amount: amount,
            notes: notes
        };

        const btn = document.getElementById('btnSubmitEditPayment');
        btn.disabled = true;
        btn.innerHTML = 'Saving...';

        try {
            await api(`/shop/installments/payment/${id}`, 'PUT', payload);
            toast('Payment updated successfully!', 'success');
            setTimeout(() => window.location.reload(), 1000);
        } catch (e) {
            toast(e.message || 'Error updating payment', 'danger');
            btn.disabled = false;
            btn.innerHTML = 'Save Changes';
        }
    }

    function deletePayment(id) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Are you sure?',
                text: "This payment will be reversed from your ledger/sales!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, delete it!'
            }).then(async (result) => {
                if (result.isConfirmed) {
                    processDelete(id);
                }
            });
        } else {
            if (confirm("Are you sure? This payment will be reversed from your ledger/sales!")) {
                processDelete(id);
            }
        }
    }

    async function processDelete(id) {
        try {
            await api(`/shop/installments/payment/${id}`, 'DELETE');
            toast('Payment reversed successfully!', 'success');
            setTimeout(() => window.location.reload(), 1000);
        } catch(e) {
            toast(e.message || 'Error deleting payment', 'danger');
        }
    }

    function printPayment(id) {
        window.open(`/shop/installments/payment/${id}/print`, 'PrintPayment', 'width=400,height=600');
    }

    function printOrderInvoice(orderId) {
        window.open(`/shop/orders/${orderId}/invoice`, 'InvoicePopup', 'width=400,height=600');
    }

    <?php if(session('print_payment_id')): ?>
    document.addEventListener('DOMContentLoaded', function() {
        printPayment(<?php echo e(session('print_payment_id')); ?>);
    });
    <?php endif; ?>
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\mobipos\resources\views\installments\show.blade.php ENDPATH**/ ?>