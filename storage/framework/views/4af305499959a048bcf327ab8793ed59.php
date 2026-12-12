<header class="travel-header">
    <nav class="navbar navbar-expand-lg" aria-label="Main navigation">
        <div class="container">
            <a class="travel-brand" href="<?php echo e(route('home')); ?>" aria-label="Uttarakhand Travels home">
                <span class="travel-brand-emblem" aria-hidden="true"><i class="fa-solid fa-mountain-sun"></i></span>
                <span class="travel-brand-name"><strong>Uttarakhand</strong><small>Travels</small></span>
            </a>
            <button class="navbar-toggler travel-menu-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#travelNav" aria-controls="travelNav" aria-expanded="false" aria-label="Open navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="travelNav">
                <ul class="navbar-nav mx-auto travel-nav-links">
                    <li class="nav-item"><a class="nav-link <?php echo e(request()->routeIs('home') ? 'active' : ''); ?>" href="<?php echo e(route('home')); ?>">Home</a></li>
                    <li class="nav-item"><a class="nav-link <?php echo e(request()->routeIs('hotels*','hotel.*') ? 'active' : ''); ?>" href="<?php echo e(route('hotels')); ?>">Hotels</a></li>
                    <li class="nav-item"><a class="nav-link <?php echo e(request()->routeIs('packages*','package.*') ? 'active' : ''); ?>" href="<?php echo e(route('packages')); ?>">Tour packages</a></li>
                    <li class="nav-item"><a class="nav-link <?php echo e(request()->routeIs('gallery') ? 'active' : ''); ?>" href="<?php echo e(route('gallery')); ?>">Gallery</a></li>
                    <li class="nav-item"><a class="nav-link <?php echo e(request()->routeIs('about') ? 'active' : ''); ?>" href="<?php echo e(route('about')); ?>">About</a></li>
                    <li class="nav-item"><a class="nav-link <?php echo e(request()->routeIs('contact') ? 'active' : ''); ?>" href="<?php echo e(route('contact')); ?>">Contact</a></li>
                </ul>
                <div class="travel-nav-actions">
                    <?php if(auth()->guard()->guest()): ?>
                        <a href="<?php echo e(route('login')); ?>" class="travel-login">Log in</a>
                        <a href="<?php echo e(route('register')); ?>" class="btn travel-cta">Create account</a>
                    <?php endif; ?>
                    <?php if(auth()->guard()->check()): ?>
                        <?php if(auth()->user()->role === 'admin'): ?>
                            <a href="<?php echo e(route('admin.dashboard')); ?>" class="btn travel-cta"><i class="fa-solid fa-gauge me-1"></i> Admin panel</a>
                        <?php else: ?>
                            <a href="<?php echo e(route('my.trips')); ?>" class="travel-login">Namaste, <?php echo e(\Illuminate\Support\Str::before(auth()->user()->name, ' ')); ?></a>
                            <a href="<?php echo e(route('my.trips')); ?>" class="btn travel-cta"><i class="fa-solid fa-suitcase-rolling me-1"></i> My trips</a>
                        <?php endif; ?>
                        <form method="POST" action="<?php echo e(route('logout')); ?>" class="d-inline">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="travel-login border-0 bg-transparent">Log out</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
</header>
<?php /**PATH C:\xampp\htdocs\uttarakhand_tourism\resources\views/frontend/partials/header.blade.php ENDPATH**/ ?>