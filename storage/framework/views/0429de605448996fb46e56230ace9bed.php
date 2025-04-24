<!--  HEADER   -->
<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="_token" content="<?php echo e(csrf_token()); ?>">
    <title>
        BALIKESİR BARO RESTORANT
    </title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/js/app.js']); ?>

</head>

<body>
    <div id="page-loader" class="page-loader">
        <div class="spinner"></div>
    </div>


    <i id="scrollToTopBtn"
        class="fa-solid fa-arrow-up d-flex justify-content-center align-items-center back-to-top"></i>

    <nav class="navbar navbar-expand-lg fixed-top navbar-dark text-uppercase background-settings">
        <div class="container">
            <a class="navbar-brand logo-stngs" href="<?php echo e(route('admin.dashboard')); ?>">
                <h4 class="">BALIKESİR BARO</h4>
                <h6 style="font-size: 12px;">RESTORANT VE KAFE</h6>
            </a>
            
            
            

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent"
                aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
                <i class="fa-solid fa-bars"></i>
            </button>

            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav ms-auto header-settings">
                    <li class="nav-item d-flex flex-row">
                        <a class="nav-link header-link-effects menu-borders" href="#home">ana sayfa</a>
                        <p class="header-slash select-disable">/</p>
                    </li>
                    <li class="nav-item d-flex flex-row">
                        <a class="nav-link header-link-effects" href="#features">öne çıkanlar</a>
                        <p class="header-slash select-disable">/</p>
                    </li>
                    <li class="nav-item d-flex flex-row">
                        <a class="nav-link header-link-effects" href="#about-us">
                            HAKKIMIZDA</a>
                        <p class="header-slash select-disable">/</p>
                    </li>
                    <li class="nav-item d-flex flex-row">
                        <a class="nav-link header-link-effects" href="#todays-special">günün özel menüsü</a>
                        <p class="header-slash select-disable">/</p>
                    </li>
                    <li class="nav-item d-flex flex-row">
                        <a class="nav-link header-link-effects" href="#menu">menü</a>
                        <p class="header-slash select-disable">/</p>
                    </li>
                    <li class="nav-item d-flex flex-row">
                        <a class="nav-link header-link-effects" href="#contact">İLETİŞİM</a>
                        <p class="header-slash select-disable">/</p>
                    </li>
                    <li class="nav-item d-flex flex-row">
                        <a class="nav-link header-link-effects" href="#events">ETKİNLİKLER</a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>

    <?php echo $__env->yieldContent('body'); ?>
    <footer>
        <div class="footer-settings">
            <div class="container">
                <div class="row align-items-center justify-content-between">
                    <!-- Sol Eleman -->
                    <div class="col-12 col-md-4 text-center order-3 order-md-1">
                        <div id="footer-copyright" class="text-white footer-copyright">Balıkesir Baro Restorant ve Kafe
                            <span style="font-family: 'Open Sans', Arial, Helvetica, sans-serif ;">©</span>
                            <?php echo e(date('Y')); ?> | Tüm Hakları Saklıdır
                        </div>
                    </div>

                    <!-- Orta Eleman -->
                    <div class="col-12 col-md-4 text-center order-1 order-md-2">
                        
                        
                        
                        
                        
                        <a class="navbar-brand logo-stngs" href="<?php echo e(route('admin.dashboard')); ?>">
                            <h4 class="mt-4">BALIKESİR BARO</h4>
                            <h6 style="font-size: 12px;">RESTORANT VE KAFE</h6>
                        </a>


                    </div>

                    <!-- Sağ Eleman -->
                    <?php if($socialMedias->isNotEmpty()): ?>
                        <div
                            class="col-12 col-md-4 text-end d-flex justify-content-center gap-2 order-2 order-md-3 mb-2">
                            <?php $__currentLoopData = $socialMedias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $socialMedia): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <a class="icons-effects" href="<?php echo e($socialMedia->url); ?>"
                                    target="_blank"><?php echo $socialMedia->icon; ?></a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </footer>
</body>

</html>


<!--  CONTENTS   -->


<!--  FOOTER   -->
<?php /**PATH C:\xampp\htdocs\balikesir-baro\resources\views/layouts/base.blade.php ENDPATH**/ ?>