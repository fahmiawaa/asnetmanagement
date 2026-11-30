<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
        <link rel="icon" type="image/svg+xml" href="<?php echo e(asset('images/icons/asnet-mark.svg')); ?>">
        <title><?php echo e(config('app.name', 'ASNet Billing')); ?></title>
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    </head>
    <body class="guest-body">
        <div class="guest-shell">
            <div class="guest-visual">
                <div class="guest-visual-brand">
                    <img src="<?php echo e(asset('images/icons/asnet-mark.svg')); ?>" alt="ASNet">
                    <strong>ASNet</strong>
                </div>
                <p>Billing Management</p>
                <span class="guest-wave guest-wave-one"></span>
                <span class="guest-wave guest-wave-two"></span>
                <span class="guest-wave guest-wave-three"></span>
            </div>
            <div class="guest-pane">
                <div class="guest-brand">
                    <img src="<?php echo e(asset('images/icons/asnet-mark.svg')); ?>" class="brand-mark-image" alt="ASNet">
                    <div><strong>ASNet Billing</strong><small>Management Console</small></div>
                </div>
                <div class="guest-card"><?php echo e($slot); ?></div>
                <p class="guest-footnote">Secure operations workspace · ASNet</p>
            </div>
        </div>
    </body>
</html>
<?php /**PATH D:\laragon\www\asnetmanagement-main\resources\views/layouts/guest.blade.php ENDPATH**/ ?>