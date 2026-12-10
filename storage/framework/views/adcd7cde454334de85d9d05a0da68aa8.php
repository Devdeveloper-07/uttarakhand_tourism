<nav class="navbar navbar-expand-lg admin-navbar">
    <div class="container-fluid">

        <!-- Sidebar Toggle -->
        <button class="btn sidebar-toggle-btn" id="menu-toggle" type="button" aria-controls="adminSidebar" aria-expanded="false" aria-label="Toggle navigation">
            <i class="fa-solid fa-bars"></i>
        </button>

        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="d-none d-md-flex ms-3">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>"><i class="fa-solid fa-home"></i></a></li>
                <li class="breadcrumb-item active" aria-current="page"><?php echo e(str()->headline(request()->segment(2) ?? 'Dashboard')); ?></li>
            </ol>
        </nav>

        <!-- Right Side -->
        <div class="ms-auto d-flex align-items-center gap-3">

            <!-- User Profile -->
            <div class="dropdown user-dropdown">
                <a class="dropdown-toggle d-flex align-items-center gap-2 text-decoration-none" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="user-avatar">
                        <i class="fa-solid fa-user"></i>
                    </div>
                    <div class="user-details d-none d-md-block">
                        <span class="user-name"><?php echo e(auth()->user()->name); ?></span>
                        <span class="user-role d-block">Administrator</span>
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li class="dropdown-header">Account</li>
                    <li>
                        <a class="dropdown-item" href="<?php echo e(route('profile.edit')); ?>">
                            <i class="fa-solid fa-user-gear"></i> Profile Settings
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="<?php echo e(route('logout')); ?>">
                            <?php echo csrf_field(); ?>
                            <button class="dropdown-item text-danger">
                                <i class="fa-solid fa-right-from-bracket"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>

        </div>
    </div>
</nav>
<?php /**PATH C:\xampp\htdocs\uttarakhand_tourism\resources\views/layouts/partials/admin-navbar.blade.php ENDPATH**/ ?>