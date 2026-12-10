<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="<?php echo e(asset('assets/logo/logo333.png')); ?>">
    <title><?php echo $__env->yieldContent('title', 'Dashboard'); ?> | Uttarakhand Travels</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?php echo e(asset('admin/css/main.css')); ?>?v=<?php echo e(filemtime(public_path('admin/css/main.css'))); ?>">
    <?php if(request()->routeIs('admin.dashboard')): ?>
        <link rel="stylesheet" href="<?php echo e(asset('admin/css/dashboard-redesign.css')); ?>?v=<?php echo e(filemtime(public_path('admin/css/dashboard-redesign.css'))); ?>">
    <?php endif; ?>
    <?php echo $__env->yieldPushContent('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('admin/css/premium-ui.css')); ?>?v=<?php echo e(filemtime(public_path('admin/css/premium-ui.css'))); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('admin/css/dashboard-sober.css')); ?>?v=<?php echo e(filemtime(public_path('admin/css/dashboard-sober.css'))); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('admin/css/dashboard-v2.css')); ?>?v=<?php echo e(filemtime(public_path('admin/css/dashboard-v2.css'))); ?>">
</head>
<body class="admin-dashboard">

<div class="wrapper">
    <?php echo $__env->make('layouts.partials.admin-sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="main">
        <?php echo $__env->make('layouts.partials.admin-navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <div class="content">
            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo e(asset('admin/js/admin.js')); ?>?v=<?php echo e(filemtime(public_path('admin/js/admin.js'))); ?>"></script>
<?php echo $__env->yieldContent('scripts'); ?>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\uttarakhand_tourism\resources\views/layouts/admin.blade.php ENDPATH**/ ?>