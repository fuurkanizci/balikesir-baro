<section class="topbar fixed-top">
    <nav class="navbar">
        <div class="container-fluid justify-content-end py-3 pe-5">
            <div class="dropdown">
                <?php if(auth()->guard()->check()): ?>
                <a class="btn btn-primary dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown" aria-expanded="false">
                    <span><i class="fa-solid fa-user"></i></span> <span class="ms-2"><?php echo e(\Illuminate\Support\Facades\Auth::guard('admin')->user()->name); ?></span>
                </a>

                <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                    <li><form action="<?php echo e(route('admin.logout')); ?>" method="get"><button type="submit" class="btn navbar-btn">Çıkış yap</button></form></li>
                </ul>
                <?php endif; ?>
            </div>
        </div>
    </nav>
</section>
<?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/balikesir-baro/resources/views/admin/layouts/topbar.blade.php ENDPATH**/ ?>