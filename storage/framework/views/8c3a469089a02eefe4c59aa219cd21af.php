<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Installment Details - Order #<?php echo e($installment->order_id); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'DM Mono', 'Courier New', monospace; font-size: 11px; margin: 0 auto; padding: 10px; color: #000; width: 300px; max-width: 100%; line-height: 1.5; background: #fff; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .bold { font-weight: 500; }
        .header { text-align: center; margin-bottom: 10px; }
        .store-name { font-family: 'DM Sans', sans-serif; font-size: 15px; font-weight: 700; letter-spacing: 0.5px; margin-bottom: 2px; }
        .store-sub { font-size: 9.5px; color: #000; line-height: 1.6; }
        .header h2 { margin: 5px 0 0; font-size: 14px; font-weight: bold; font-family: 'DM Sans', sans-serif; }
        .header p { margin: 3px 0 0; font-size: 11px; }
        .section-title { font-size: 9.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; font-family: 'DM Sans', sans-serif; border-bottom: 1px dashed #999; padding-bottom: 3px; margin: 10px 0 5px 0; }
        .row { display: flex; justify-content: space-between; font-size: 10.5px; padding: 1px 0; }
        .row .label { color: #000; }
        .row .val { font-weight: 500; }
        .divider { border: none; border-top: 1px dashed #999; margin: 6px 0; }
        .footer { text-align: center; font-size: 9.5px; color: #000; margin-top: 4px; line-height: 1.7; }
        .footer-thanks { font-family: 'DM Sans', sans-serif; font-size: 11px; font-weight: 700; color: #000; }
        @media print {
            .no-print { display: none; }
            @page { size: 80mm auto; margin: 4mm 3mm; }
            body { padding: 0; margin: 0; width: 100%; }
        }
    </style>
</head>
<body onload="window.print()">

<div class="no-print" style="text-align: right; margin-bottom: 10px;">
    <button onclick="window.print()" style="padding: 5px 10px; font-size: 14px;">Print</button>
</div>

<div class="header">
    <?php if(isset($printSettings)): ?>
        <?php if($printSettings->logo): ?>
            <div style="text-align: center; margin-bottom: 10px;">
                <img src="<?php echo e(url($printSettings->logo)); ?>" alt="Logo" style="max-width: <?php echo e($printSettings->logo_size ?? 120); ?>px; max-height: 200px; object-fit: contain;">
            </div>
        <?php endif; ?>
        <div class="store-name"><?php echo e($printSettings->store_name ?? 'MobiPOS'); ?></div>
        
        <div class="store-sub">
            <?php if($printSettings->header_text): ?>
                <?php echo nl2br(e($printSettings->header_text)); ?><br>
            <?php endif; ?>
            <?php if($printSettings->address): ?>
                <?php echo nl2br(e($printSettings->address)); ?><br>
            <?php endif; ?>
            <?php if(isset($storeSetting) && $storeSetting->phone): ?>
                <?php echo e($storeSetting->phone); ?>

            <?php endif; ?>
        </div>
        <div class="divider" style="margin: 8px 0;"></div>
    <?php endif; ?>
    <h2>Installment Plan</h2>
    <p>Order #<?php echo e($installment->order_id); ?></p>
    <p><?php echo e($installment->created_at->format('Y-m-d h:i A')); ?></p>
</div>

<div class="section-title">Customer</div>
<div class="row">
    <span>Name:</span>
    <span class="text-right"><?php echo e($installment->customer->name ?? 'N/A'); ?></span>
</div>
<div class="row">
    <span>Phone:</span>
    <span class="text-right"><?php echo e($installment->customer->phone ?? 'N/A'); ?></span>
</div>
<div class="row">
    <span>Status:</span>
    <span class="text-right"><?php echo e($installment->status); ?></span>
</div>

<div class="section-title">Products</div>
<?php $__currentLoopData = $installment->order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div style="margin-bottom: 5px;">
        <div class="bold"><?php echo e($item->product->name ?? 'Product'); ?></div>
        <?php if($item->product && $item->product->sale_price > $item->sell_price): ?>
            <div class="row" style="color: #666; font-size: 9.5px;">
                <span><span style="text-decoration: line-through;"><?php echo e(number_format($item->product->sale_price, 0)); ?></span> (-<?php echo e(number_format($item->product->sale_price - $item->sell_price, 0)); ?>)</span>
            </div>
        <?php endif; ?>
        <div class="row">
            <span><?php echo e($item->qty); ?> x <?php echo e(number_format($item->sell_price, 0)); ?></span>
            <span>PKR <?php echo e(number_format($item->qty * $item->sell_price, 0)); ?></span>
        </div>
    </div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

<div class="section-title">Plan Details</div>
<div class="row">
    <span>Total Amount:</span>
    <span><?php echo e(number_format($installment->total_amount, 0)); ?></span>
</div>
<div class="row">
    <span>Down Payment:</span>
    <span><?php echo e(number_format($installment->down_payment, 0)); ?></span>
</div>
<div class="row">
    <span>Monthly Inst.:</span>
    <span><?php echo e(number_format($installment->agreed_monthly_amount, 0)); ?></span>
</div>
<div class="row">
    <span>Payment Day:</span>
    <span><?php echo e($installment->payment_day ?? 10); ?>th of month</span>
</div>
<div class="divider"></div>
<div class="row">
    <span>Paid So Far:</span>
    <span><?php echo e(number_format($totalPaid, 0)); ?></span>
</div>
<div class="row bold">
    <span>Remaining Due:</span>
    <span><?php echo e(number_format($remaining, 0)); ?></span>
</div>

<div class="section-title">Payment History</div>
<?php if($installment->down_payment > 0): ?>
<div style="margin-bottom: 8px;">
    <div class="row bold">
        <span><?php echo e($installment->created_at->format('d-M-y')); ?></span>
        <span>PKR <?php echo e(number_format($installment->down_payment, 0)); ?></span>
    </div>
    <div class="row">
        <span style="font-size: 11px;">Mthd: <?php echo e(ucfirst($installment->order->payment_method ?? 'cash')); ?></span>
        <span class="text-right" style="font-size: 11px;">Advance Payment</span>
    </div>
</div>
<?php endif; ?>

<?php $__empty_1 = true; $__currentLoopData = $installment->payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
<div style="margin-bottom: 8px;">
    <div class="row bold">
        <span><?php echo e(\Carbon\Carbon::parse($payment->payment_date)->format('d-M-y')); ?></span>
        <span>PKR <?php echo e(number_format($payment->amount, 0)); ?></span>
    </div>
    <div class="row">
        <span style="font-size: 11px;">Mthd: <?php echo e(ucfirst($payment->payment_method)); ?></span>
        <span class="text-right" style="font-size: 11px;"><?php echo e(substr($payment->notes, 0, 20)); ?></span>
    </div>
</div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
<?php if($installment->down_payment <= 0): ?>
<div class="text-center" style="font-size: 11px;">No payments recorded yet.</div>
<?php endif; ?>
<?php endif; ?>

<div class="divider" style="margin-top: 15px;"></div>
<div class="footer">
    <?php if(isset($printSettings) && $printSettings->footer_text): ?>
        <?php echo nl2br(e($printSettings->footer_text)); ?><br>
    <?php endif; ?>
    
    <?php if(!isset($printSettings) || $printSettings->barcode_print): ?>
    <div style="text-align: center; margin: 10px 0;">
        <svg id="barcode"></svg>
    </div>
    <?php endif; ?>
    
    <div class="footer-thanks" style="margin-top: 4px;"></div>
</div>

<?php if(!isset($printSettings) || $printSettings->barcode_print): ?>
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
<script>
    // Generate barcode
    try {
        if (typeof JsBarcode !== 'undefined') {
            JsBarcode("#barcode", "I<?php echo e(str_pad($installment->order_id, 6, '0', STR_PAD_LEFT)); ?>", {
                format: "CODE128",
                displayValue: true,
                fontSize: 16,
                height: 40,
                margin: 0
            });
        }
    } catch (e) {
        console.error("Barcode generation failed", e);
    }
</script>
<?php endif; ?>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\mobipos\resources\views\installments\print.blade.php ENDPATH**/ ?>