<aside class="sidebar">
    <a href="<?php echo e(route('admin.dashboard')); ?>">
        <div class="col-12 col-md-4 text-center order-1 order-md-2 text-white">
            
            
            

            <a class="navbar-brand logo-stngs" href="<?php echo e(route('admin.dashboard')); ?>">
                <h4 class="mt-4">BALIKESİR BARO</h4>
                <h6 style="font-size: 12px;">RESTORANT VE KAFE</h6>
            </a>
        </div>
    </a>
    <div class="sidebar-nav">
        <ul class="nav flex-column accordion accordion-flush">
            <li class="nav-item">
                <a class="nav-link" href="<?php echo e(route('admin.banners.index')); ?>">
                    <i class="fa-solid fa-person-chalkboard"></i>
                    <span><?php echo e(__('Banner')); ?></span>
                </a>
            </li>


            <li class="nav-item">
                <a class="nav-link" href="<?php echo e(route('admin.features.index')); ?>">
                    <i class="fa-sharp-duotone fa-solid fa-star"></i>
                    <span><?php echo e(__('Öne Çıkan Paylaşımlar')); ?></span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link mt-2" href="<?php echo e(route('admin.aboutUs.index')); ?>">
                    <i class="fa-regular fa-address-card"></i>
                    <span><?php echo e(__('Hakkımızda')); ?></span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link mt-2" href="<?php echo e(route('admin.todaysSpecials.index')); ?>">
                    <i class="fa-solid fa-bowl-food"></i>
                    <span><?php echo e(__('Günün Özel Tatları')); ?></span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link mt-2" href="<?php echo e(route('admin.categories.index')); ?>">
                    <i class="fa-solid fa-list"></i>
                    <span><?php echo e(__('Ürün Kategorileri')); ?></span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link mt-2" href="<?php echo e(route('admin.products.index')); ?>">
                    <i class="fa-solid fa-utensils"></i>
                    <span><?php echo e(__('Ürünler')); ?></span>
                </a>
            </li>
            
            
            
            
            
            
            <li class="nav-item">
                <a class="nav-link mt-2" href="<?php echo e(route('admin.events.index')); ?>">
                    <i class="fa-solid fa-calendar-days"></i>
                    <span><?php echo e(__('Etkinlikler')); ?></span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link mt-2" href="<?php echo e(route('admin.companyDatas.index')); ?>">
                    <i class="fa-solid fa-calculator"></i>
                    <span><?php echo e(__('Site Kontrol')); ?></span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link mt-2" href="<?php echo e(route('admin.socialMedias.index')); ?>">
                    <i class="fa-solid fa-square-share-nodes"></i>
                    <span><?php echo e(__('Sosyal Medyalar')); ?></span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link mt-2" href="<?php echo e(route('admin.contactNumbers.index')); ?>">
                    <i class="fa-solid fa-phone"></i>
                    <span><?php echo e(__('İletişim Numarası')); ?></span>
                </a>
            </li>
        </ul>
    </div>
</aside>
<?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/balikesir-baro/resources/views/admin/layouts/sidebar.blade.php ENDPATH**/ ?>