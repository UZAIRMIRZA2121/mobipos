<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt #<?php echo e(str_pad($order->id, 6, '0', STR_PAD_LEFT)); ?></title>
    <style>
        /* Thermal Printer Optimized CSS */
        @import url('https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&display=swap');
        
        body {
            font-family: 'Space Mono', monospace;
            background: #fff;
            color: #000;
            margin: 0;
            padding: 0;
            font-size: 12px;
        }

        .receipt-container {
            width: 80mm; /* Standard 80mm thermal paper */
            max-width: 100%;
            margin: 0 auto;
            padding: 10px;
            box-sizing: border-box;
        }

        .text-center { text-align: center; }
        .text-left { text-align: left; }
        .text-right { text-align: right; }
        .bold { font-weight: bold; }

        .header h1 {
            font-size: 18px;
            margin: 5px 0;
            text-transform: uppercase;
        }

        .header p {
            margin: 2px 0;
            font-size: 11px;
        }

        .divider {
            border-top: 1px dashed #000;
            margin: 10px 0;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
            font-size: 11px;
        }

        th, td {
            padding: 4px 0;
        }

        th {
            border-bottom: 1px dashed #000;
            text-align: left;
        }

        .item-name {
            font-weight: bold;
            display: block;
        }
        
        .item-meta {
            font-size: 10px;
            color: #333;
        }

        .item-imei {
            font-size: 12px;
            font-weight: bold;
            color: #000;
            background: #f0f0f0;
            padding: 3px 5px;
            border: 1px dashed #000;
            display: inline-block;
            margin-top: 3px;
            margin-bottom: 2px;
            border-radius: 2px;
        }

        .totals {
            margin-top: 10px;
        }

        .totals .info-row {
            font-size: 12px;
        }

        .grand-total {
            font-size: 16px;
            font-weight: bold;
            border-top: 1px solid #000;
            border-bottom: 1px solid #000;
            padding: 5px 0;
            margin-top: 5px;
        }

        .footer {
            margin-top: 20px;
            font-size: 10px;
        }

        .btn-print {
            display: block;
            width: 100%;
            padding: 10px;
            background-color: #000;
            color: #fff;
            text-align: center;
            text-decoration: none;
            font-weight: bold;
            margin-top: 20px;
            cursor: pointer;
            border: none;
            font-family: inherit;
        }

        @media print {
            .btn-print {
                display: none;
            }
            body, .receipt-container {
                width: 100%;
                margin: 0;
                padding: 0;
            }
            @page {
                margin: 0; /* Remove browser margins */
            }
        }
    </style>
</head>
<body>

<div class="receipt-container">
    <div class="header text-center">
        <?php if(isset($invoiceSettings) && $invoiceSettings->logo): ?>
            <img src="<?php echo e(url($invoiceSettings->logo)); ?>" alt="Logo" style="max-width: <?php echo e($invoiceSettings->logo_size ?? 120); ?>px; max-height: 200px; object-fit: contain; margin-bottom: 5px; display: block; margin-left: auto; margin-right: auto;">
        <?php endif; ?>
        <h1><?php echo e($invoiceSettings->store_name ?? 'MobiPOS'); ?></h1>
        <?php if(isset($invoiceSettings) && $invoiceSettings->header_text): ?>
            <p><?php echo nl2br(e($invoiceSettings->header_text)); ?></p>
        <?php elseif(!isset($invoiceSettings) || !$invoiceSettings->header_text): ?>
            <p>Your Trusted Mobile Shop</p>
        <?php endif; ?>
        
        <?php if(isset($invoiceSettings) && $invoiceSettings->address): ?>
            <p><?php echo nl2br(e($invoiceSettings->address)); ?></p>
        <?php elseif(!isset($invoiceSettings) || !$invoiceSettings->address): ?>
            <p>123 Main Street, City</p>
        <?php endif; ?>
        
        <?php if(isset($invoiceSettings) && $invoiceSettings->phone): ?>
            <p>Tel: <?php echo e($invoiceSettings->phone); ?></p>
        <?php elseif(!isset($invoiceSettings) || !$invoiceSettings->phone): ?>
            <p>Tel: +92 300 1234567</p>
        <?php endif; ?>
    </div>

    <div class="divider"></div>

    <div class="info-row">
        <span>Receipt #:</span>
        <span><?php echo e(str_pad($order->id, 6, '0', STR_PAD_LEFT)); ?></span>
    </div>
    <div class="info-row">
        <span>Date:</span>
        <span><?php echo e($order->created_at->format('d/m/Y h:i A')); ?></span>
    </div>
    <div class="info-row">
        <span>Customer:</span>
        <span><?php echo e($order->buyer ? $order->buyer->name : ($order->customer_name ?? 'Walk-in Customer')); ?></span>
    </div>
    <div class="info-row">
        <span>Payment:</span>
        <span><?php echo e(ucfirst($order->payment_method)); ?></span>
    </div>

    <div class="divider"></div>

    <table>
        <thead>
            <tr>
                <th>Item</th>
                <th class="text-center">Qty</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $isItemRefunded = (bool)($item->is_refunded || $order->payment_status === 'refunded'); ?>
            <tr <?php if($isItemRefunded): ?> style="background: #fff5f5;" <?php endif; ?>>
                <td style="width: 60%">
                    <?php if($isItemRefunded): ?>
                        <div style="margin-bottom: 2px;">
                            <span style="display:inline-block; background:#dc2626; color:#ffffff; font-size:9px; font-weight:800; padding:1px 5px; border-radius:3px; letter-spacing:0.5px;">REFUNDED</span>
                        </div>
                    <?php endif; ?>
                    <?php if($item->product && isset($item->product->meta_data['brand']) && !empty($item->product->meta_data['brand'])): ?>
                        <div class="item-meta" style="text-transform: uppercase; font-weight: bold; font-size: 0.85em; margin-bottom: 1px;"><?php echo e($item->product->meta_data['brand']); ?></div>
                    <?php endif; ?>
                    <span class="item-name" <?php if($isItemRefunded): ?> style="text-decoration: line-through; color: #b91c1c;" <?php endif; ?>>
                        <?php echo e($item->product ? $item->product->name : 'Unknown Product'); ?>

                        <?php if($item->product && ($item->product->condition || $item->product->color)): ?>
                            (<?php echo e(collect([$item->product->condition, $item->product->color])->filter()->join(' - ')); ?>)
                        <?php endif; ?>
                    </span>
                    <?php if(isset($item->meta_data['ff_var_name'])): ?>
                        <div class="item-meta" style="margin-top:2px; font-size: 0.9em; color: #333;">
                            (<?php echo e($item->meta_data['ff_var_name']); ?> +PKR <?php echo e(number_format($item->meta_data['ff_var_price'] ?? 0)); ?>

                            <?php if(!empty($item->meta_data['ff_addons'])): ?>
                                <?php $__currentLoopData = $item->meta_data['ff_addons']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $addon): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    , +<?php echo e($addon['name']); ?> +PKR <?php echo e(number_format($addon['price'] ?? 0)); ?>

                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php endif; ?>
                            )
                        </div>
                    <?php endif; ?>
                    <?php if($item->product && ($item->product->code || $item->product->barcode)): ?>
                        <div class="item-meta">Code: <?php echo e($item->product->code ?? $item->product->barcode); ?></div>
                    <?php endif; ?>
                    <?php if($item->imeis): ?>
                        <div class="item-imei" <?php if($isItemRefunded): ?> style="text-decoration: line-through; color: #999;" <?php endif; ?>>IMEI: <?php echo e($item->imeis); ?></div>
                    <?php endif; ?>
                    <?php if($item->product && $item->product->sale_price > $item->sell_price): ?>
                        <div class="item-meta">
                            <span style="text-decoration: line-through;">PKR <?php echo e(number_format($item->product->sale_price)); ?></span>
                            <span style="font-size: 0.9em; margin-left: 2px;">(-PKR <?php echo e(number_format($item->product->sale_price - $item->sell_price)); ?>)</span>
                        </div>
                    <?php endif; ?>
                    <div class="item-meta">@ PKR <?php echo e(number_format($item->sell_price)); ?></div>
                </td>
                <td class="text-center" style="vertical-align: top; <?php if($isItemRefunded): ?> text-decoration: line-through; color: #dc2626; <?php endif; ?>">
                    <?php echo e(floatval($item->qty)); ?>

                    <?php if($item->product && $item->product->unit): ?>
                        <br><span style="font-size: 10px; color: #666;">(<?php echo e($item->product->unit); ?>)</span>
                    <?php endif; ?>
                </td>
                <td class="text-right" style="vertical-align: top;">
                    <?php if($isItemRefunded): ?>
                        <span style="text-decoration: line-through; color: #9ca3af;">PKR <?php echo e(number_format($item->sell_price * $item->qty)); ?></span>
                        <div style="color: #dc2626; font-size: 9px; font-weight: bold; margin-top: 1px;">(REFUNDED)</div>
                    <?php else: ?>
                        PKR <?php echo e(number_format($item->sell_price * $item->qty)); ?>

                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    <div class="divider"></div>

    <div class="totals">
        <div class="info-row">
            <span>Subtotal:</span>
            <span>PKR <?php echo e(number_format($order->subtotal)); ?></span>
        </div>
        <?php if($order->discount > 0): ?>
        <div class="info-row">
            <span>Discount <?php if($order->subtotal > 0): ?>(<?php echo e(round(($order->discount / $order->subtotal) * 100)); ?>%)<?php endif; ?>:</span>
            <span>- PKR <?php echo e(number_format($order->discount)); ?></span>
        </div>
        <?php endif; ?>
        <?php if($order->tax > 0): ?>
        <div class="info-row">
            <span>Tax:</span>
            <span>+ PKR <?php echo e(number_format($order->tax)); ?></span>
        </div>
        <?php endif; ?>
        <?php
            $hasRefundedItems = $order->items->contains(function($i) use ($order) {
                return $i->is_refunded || $order->payment_status === 'refunded';
            });
            $refundedSum = $order->items->where('is_refunded', true)->sum(function($i) {
                return $i->sell_price * $i->qty;
            });
        ?>
        <?php if($hasRefundedItems && $refundedSum > 0 && $order->payment_status !== 'refunded'): ?>
        <div class="info-row" style="color: #dc2626;">
            <span>Refunded Items:</span>
            <span>- PKR <?php echo e(number_format($refundedSum)); ?></span>
        </div>
        <?php endif; ?>
        
        <div class="info-row grand-total">
            <span>TOTAL:</span>
            <span>PKR <?php echo e(number_format($order->total)); ?></span>
        </div>
        
        <div class="info-row" style="margin-top: 5px;">
            <span>Paid:</span>
            <span>PKR <?php echo e(number_format($order->payment_method === 'ledger' ? $order->total : $order->paid_amount)); ?></span>
        </div>
        <div class="info-row">
            <span><?php echo e(($order->payment_method === 'ledger' ? $order->total : $order->paid_amount) > $order->total ? 'Change:' : 'Due:'); ?></span>
            <span>PKR <?php echo e(number_format($order->payment_method === 'ledger' ? 0 : $order->due_amount)); ?></span>
        </div>
        <div class="info-row" style="margin-top: 5px; font-weight: bold;">
            <span>Status:</span>
            <span style="text-transform: uppercase; color: <?php echo e($order->payment_status === 'refunded' ? '#dc2626' : 'inherit'); ?>"><?php echo e($order->payment_status); ?></span>
        </div>
    </div>

    <div class="divider"></div>

    <?php if($order->buyer && $order->buyer->ledgers->count() > 0): ?>
    <div class="customer-ledger" style="margin-top: 10px;">
        <div class="text-center bold" style="margin-bottom: 5px; text-transform: uppercase;">Customer Ledger</div>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Type</th>
                    <th class="text-right">Dr</th>
                    <th class="text-right">Cr</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $order->buyer->ledgers()->orderBy('date', 'desc')->orderBy('id', 'desc')->take(3)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ledger): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e(\Carbon\Carbon::parse($ledger->date)->format('d/m/y h:i A')); ?></td>
                    <td><?php echo e(ucfirst($ledger->type)); ?></td>
                    <td class="text-right"><?php echo e($ledger->debit > 0 ? number_format($ledger->debit) : '-'); ?></td>
                    <td class="text-right"><?php echo e($ledger->credit > 0 ? number_format($ledger->credit) : '-'); ?></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
        <div class="info-row bold" style="margin-top: 5px; border-top: 1px dashed #000; padding-top: 5px;">
            <span>
                <?php if($order->buyer->balance > 0): ?>
                    Customer will pay:
                <?php elseif($order->buyer->balance < 0): ?>
                    Shop will pay:
                <?php else: ?>
                    Balance:
                <?php endif; ?>
            </span>
            <span>PKR <?php echo e(number_format(abs($order->buyer->balance))); ?></span>
        </div>
    </div>

    <div class="divider"></div>
    <?php endif; ?>

    <div class="footer">
        <?php if(isset($invoiceSettings) && $invoiceSettings->footer_text): ?>
            <p class="bold" style="margin-bottom: 10px; text-align: center;"><?php echo nl2br(e($invoiceSettings->footer_text)); ?></p>
        <?php else: ?>
            <p class="bold" style="margin-bottom: 10px; text-align: center;">THANK YOU FOR YOUR SHOPPING!</p>
        <?php endif; ?>
        
        <?php if(!isset($invoiceSettings) || $invoiceSettings->barcode_print): ?>
        <div style="text-align: center; margin: 10px 0;">
            <svg id="barcode"></svg>
        </div>
        <?php endif; ?>

       <p class="mb-0 text-center">
    © <span id="currentYear"></span> All Rights Reserved |
    Developed with <span class="text-danger">❤</span> by
    <strong>MU-Tech Studio</strong> |
    <strong><a href="tel:03086452242" style="color: inherit; text-decoration: none;">0308 6452242</a></strong>
</p>
    </div>
    

    <button class="btn-print" onclick="window.print()">Print Receipt</button>
</div>

<?php if(!isset($invoiceSettings) || $invoiceSettings->barcode_print): ?>
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
<script>
    // Generate barcode
    try {
        if (typeof JsBarcode !== 'undefined') {
            JsBarcode("#barcode", "<?php echo e(str_pad($order->id, 6, '0', STR_PAD_LEFT)); ?>", {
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

<script>
    // Set current year dynamically
    document.getElementById('currentYear').textContent = new Date().getFullYear();

    // Automatically trigger print dialog when the popup loads
    window.onload = function() {
        setTimeout(function() {
            window.print();
        }, 500);
    }
</script>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\mobipos\resources\views\pos\invoice.blade.php ENDPATH**/ ?>