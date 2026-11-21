<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
<title>MobiPOS — Mobile Shop Management</title>
<link rel="preconnect" href="https://fonts.googleapis.com"/>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="<?php echo e(asset('assets/css/style.css')); ?>?v=<?php echo e(time()); ?>">
<link rel="manifest" href="<?php echo e(asset('manifest.json')); ?>">
<meta name="theme-color" content="#4f46e5">
<link rel="apple-touch-icon" href="<?php echo e(asset('assets/logo/main-logo.png')); ?>">
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
</head>
<body>
<script>
    if (localStorage.getItem('sidebarState') === 'collapsed') {
        document.body.classList.add('sidebar-collapsed');
    }
</script>
    <?php echo $__env->make('partials.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    
    <!-- OVERLAY -->
    <div class="overlay" id="overlay"></div>
    
    <!-- MAIN -->
    <div class="main-wrapper">
        <?php echo $__env->make('partials.topbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        
        <?php echo $__env->yieldContent('content'); ?>
        <?php echo e($slot ?? ''); ?>

    </div>
    
    <?php echo $__env->make('partials.modals', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    
<div class="toast-container" id="toastContainer"></div>

<?php
    $printSetting = Auth::check() ? \App\Models\InvoiceSetting::where('user_id', Auth::id())->first() : null;
    $storeSetting = Auth::check() ? \App\Models\StoreSetting::where('user_id', Auth::id())->first() : null;
    $isAdmin = Auth::check() && Auth::user()->type === 'admin';
?>
<script>
    window.ACTIVE_MODULE = <?php echo json_encode($storeSetting->business_type ?? null); ?>;
    window.IS_ADMIN = <?php echo json_encode($isAdmin); ?>;
    window.printSettings = {
        name: <?php echo json_encode($printSetting->store_name ?? 'MobiPOS'); ?>,
        desc: <?php echo json_encode($printSetting->header_text ?? 'Store address here'); ?>,
        address: <?php echo json_encode($printSetting->address ?? 'Address details'); ?>,
        heading: "INVOICE",
        footer: <?php echo json_encode($printSetting->footer_text ?? '*** Thank You! ***'); ?>,
        logo: <?php echo json_encode($printSetting->logo ?? null); ?>,
        logoSize: <?php echo json_encode($printSetting->logo_size ?? 120); ?>,
        barcode_print: <?php echo json_encode($printSetting->barcode_print ?? true); ?>

    };
</script>

<script src="<?php echo e(asset('assets/js/core.js')); ?>?v=<?php echo e(time()); ?>"></script>
<script>
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
            navigator.serviceWorker.register('/sw.js').then(registration => {
                console.log('SW registered:', registration.scope);
            }).catch(error => {
                console.log('SW registration failed:', error);
            });
        });
    }
</script>
<?php echo $__env->yieldContent('scripts'); ?>
<script>
    if (window.ACTIVE_MODULE === null && !window.IS_ADMIN) {
        document.getElementById('selectModuleModal').classList.remove('hidden');
    }

    async function saveOnboardingModule() {
        const business_type = document.getElementById('onboardingBusinessType').value;
        try {
            const res = await fetch('/shop/api/settings', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                },
                body: JSON.stringify({ business_type: business_type })
            });
            if (res.ok) {
                window.location.reload();
            } else {
                alert('Error saving business type');
            }
        } catch (e) {
            console.error(e);
        }
    }
</script>
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
<script>
    // Global Search Function for Barcodes from the Search Modal
    function processGlobalBarcode(code) {
        if (!code || code.trim() === '') return;
        code = code.trim();
        
        if (code.toUpperCase().startsWith('I')) {
            // Installment invoice barcode
            let cleanCode = code.substring(1);
            if (window.location.pathname.includes('/installments')) {
                let searchInput = document.getElementById('instSearch');
                if (searchInput) {
                    searchInput.value = cleanCode;
                    if (typeof filterInstallments === 'function') {
                        filterInstallments();
                        setTimeout(() => {
                            let visibleRows = Array.from(document.querySelectorAll('.installment-row')).filter(r => r.style.display !== 'none');
                            if (visibleRows.length === 1) {
                                let viewBtn = visibleRows[0].querySelector('.action-btn.view');
                                if (viewBtn && viewBtn.href) {
                                    window.location.href = viewBtn.href;
                                }
                            }
                        }, 100);
                    }
                }
            } else {
                window.location.href = '/shop/installments?search=' + encodeURIComponent(cleanCode);
            }
        } else {
            // Regular sale invoice barcode
            if (window.location.pathname.includes('/sales')) {
                let searchInput = document.getElementById('salesSearch');
                if (searchInput) {
                    searchInput.value = code;
                    if (typeof renderSales === 'function') {
                        renderSales(1);
                        setTimeout(() => {
                            let tbody = document.getElementById('salesTbody');
                            if (tbody && tbody.children.length === 1 && tbody.children[0].querySelector('.btn-invoice')) {
                                tbody.children[0].querySelector('.btn-invoice').click();
                            }
                        }, 500); // Wait for API fetch and render
                    }
                }
            } else {
                window.location.href = '/shop/sales?search=' + encodeURIComponent(code);
            }
        }
    }
</script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\mobipos\resources\views\layouts\app.blade.php ENDPATH**/ ?>