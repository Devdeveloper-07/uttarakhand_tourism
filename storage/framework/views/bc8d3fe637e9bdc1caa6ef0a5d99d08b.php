<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Uttarakhand Travels — calm, curated hotels and holiday packages across the Himalayas.">
    <meta name="theme-color" content="#173a30">
    <link rel="icon" type="image/png" href="<?php echo e(asset('assets/logo/logo333.png')); ?>">

    <title><?php echo $__env->yieldContent('title', 'Uttarakhand Travels'); ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?php echo e(asset('frontend/css/main.css')); ?>?v=<?php echo e(filemtime(public_path('frontend/css/main.css'))); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('frontend/css/details.css')); ?>?v=<?php echo e(filemtime(public_path('frontend/css/details.css'))); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('frontend/css/home-hero.css')); ?>?v=<?php echo e(filemtime(public_path('frontend/css/home-hero.css'))); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('frontend/css/premium-ui.css')); ?>?v=<?php echo e(filemtime(public_path('frontend/css/premium-ui.css'))); ?>">
    <?php echo $__env->yieldPushContent('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('frontend/css/premium-sober.css')); ?>?v=<?php echo e(filemtime(public_path('frontend/css/premium-sober.css'))); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('frontend/css/tour-design-v2.css')); ?>?v=<?php echo e(filemtime(public_path('frontend/css/tour-design-v2.css'))); ?>">
</head>

<body class="frontend-site <?php echo $__env->yieldContent('body_class'); ?>">

    <?php echo $__env->make('frontend.partials.header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <main>

        <?php echo $__env->yieldContent('content'); ?>

    </main>

    <?php echo $__env->make('frontend.partials.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="<?php echo e(asset('frontend/js/script.js')); ?>?v=<?php echo e(filemtime(public_path('frontend/js/script.js'))); ?>"></script>

    <?php echo $__env->yieldPushContent('scripts'); ?>

</body>

</html>
<?php /**PATH C:\xampp\htdocs\uttarakhand_tourism\resources\views/frontend/layouts/app.blade.php ENDPATH**/ ?>