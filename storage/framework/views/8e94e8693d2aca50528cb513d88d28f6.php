<?php $__env->startSection('content'); ?>
    <?php if($banners->isNotEmpty()): ?>
        <section id="home">
            <div class="swiper mySwiper">
                <div class="swiper-wrapper">

                    <?php $__currentLoopData = $banners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $banner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="swiper-slide">
                            <div class="content">
                                <p class="banner-title select-disable fw-lighter"><?php echo e($banner->title); ?></p>
                                <p class="banner-subtitle select-disable"><?php echo e($banner->sub_title); ?></p>
                                <div class="fade-up-effect mobil-buttons">
                                    <a href="#contact" class="button-1 ">İLETİŞİM</a>
                                    <a href="#menu" class="button-2">MENÜ</a>
                                </div>
                            </div>
                            <img class="select-disable" src="<?php echo e($banner->getFirstMediaUrl('logo')); ?>" alt="Slide 1">
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <!-- Slide 2 -->
                </div>
                <!-- Navigation Buttons -->
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
            </div>
        </section>
    <?php endif; ?>
    <?php if($features->isNotEmpty()): ?>
        <section id="features">
            <!-- Content After Slider -->
            <div class="featured-contents container">

                <?php $__currentLoopData = $features; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="custom-flex ">
                        <div class="custom-group">
                            <div class="custom-image-container">
                                <div class="popup-gallery">
                                    <a href='<?php echo e($feature->getFirstMediaUrl('logo')); ?>' class="project-gallery">
                                        <img src="<?php echo e($feature->getFirstMediaUrl('logo')); ?>">
                                    </a>
                                    <div class="icon-overlay">
                                        <i class="fa-regular fa-image icon-borders image-link"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="featured-contents-descriptions">
                                <div class="custom-links">
                                    <div class="custom-tags">
                                        <p class="text-white fs-6">
                                            <?php echo e($feature->title); ?>

                                        </p>
                                    </div>
                                </div>
                                <div class="custom-title">
                                    <?php echo e($feature->description); ?>

                                </div>

                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>


        </section>
    <?php endif; ?>
    <?php if($aboutUs): ?>
        <section id="about-us">
            <div class="chef-area container-fluid">
                <div class="row">
                    <div class="col-sm-12 col-md-12 col-lg-6 p-0 m-0">
                        <div class="chef-picture image-link">
                            <img src="<?php echo e($aboutUs->getFirstMediaUrl('logo')); ?>" class="custom-image " alt="asda    Image">
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-12 col-lg-6 p-0 m-0">
                        <div class="chef-description">
                            <div class="chef-area-title"><?php echo e($aboutUs->title); ?></div>
                            <div class="chef-area-subtitle"><?php echo e($aboutUs->sub_title); ?></div>
                            <div class="orange-line"></div>
                            <p><?php echo e($aboutUs->description); ?>

                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </section>
    <?php endif; ?>
    <?php if($todaysSpecials->isNotEmpty()): ?>
        <!-- değiştirilen yer -->
        <section id="todays-special">
            <div class="parallax parallax-1">
                <div class="container">
                    <div class="text-center mt-4">
                        <h1 class="text-uppercase">Günün Özel Tatları</h1>
                        <h3 class="italic-font-style">Taze ve Lezzetli</h3>
                        <div class="d-flex justify-content-center align-items-center">
                            <div class="orange-line"></div>
                        </div>
                    </div>

                    <div class="row">
                        <?php $__currentLoopData = $todaysSpecials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $todaysSpecial): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="col-sm-12 col-md-6 col-lg-3  ">
                                <div class="d-flex flex-column justify-content-center align-items-center text-center">
                                    <div class="custom-image-container image-link">
                                        <div class="popup-gallery h-100">
                                            <a href='<?php echo e($todaysSpecial->getFirstMediaUrl('logo')); ?>'
                                                class="project-gallery">
                                                <img src="<?php echo e($todaysSpecial->getFirstMediaUrl('logo')); ?>"
                                                    class="custom-image " alt="Custom Image">
                                            </a>
                                            <div class="icon-overlay">
                                                <i class="fa-regular fa-image icon-borders image-link"></i>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="menu-1-settings">
                                        <p><?php echo e($todaysSpecial->food_name); ?></p>
                                        <hr>
                                        <h6 class=""><?php echo e($todaysSpecial->price); ?>₺</h6>
                                    </div>
                                </div>

                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>
    <?php if($categories->isNotEmpty()): ?>
        <?php if($products->isNotEmpty()): ?>
            <section id="menu">
                <div class="container container-padding-bottom ">
                    <div class="text-center mt-4">
                        <h1 class="text-uppercase">Menümüz</h1>
                        <h3 class="italic-font-style">Sağlıklı & Lezzetli</h3>
                        <div class="d-flex justify-content-center align-items-center">
                            <div class="orange-line"></div>
                        </div>
                    </div>


                    <ul class="nav nav-pills nav-tab-settings mb-5 gap-2" id="categories-tab" role="tablist">
                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link <?php echo e($key == 0 ? 'active' : ''); ?> nav-tab-buttons"
                                    id="tab-<?php echo e($category->id); ?>" data-bs-toggle="pill"
                                    data-bs-target="#content-<?php echo e($category->id); ?>" type="button" role="tab"
                                    aria-controls="content-<?php echo e($category->id); ?>"
                                    aria-selected="<?php echo e($key == 0 ? 'true' : 'false'); ?>">
                                    <?php echo e($category->name); ?>

                                </button>
                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                    <div class="deneme">
                        <div class="tab-content" id="pills-tabContent">
                            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="tab-pane fade <?php echo e($key == 0 ? 'show active' : ''); ?>"
                                    id="content-<?php echo e($category->id); ?>" role="tabpanel"
                                    aria-labelledby="tab-<?php echo e($category->id); ?>">
                                    <div class="row">
                                        <?php $__currentLoopData = $products->where('category_id', $category->id); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div class="d-flex flex-row menu-items col-sm-12 col-md-6 col-lg-6">
                                                <div class="popup-gallery h-100">
                                                    <a href="<?php echo e($product->getFirstMediaUrl('logo')); ?>"
                                                        class="project-gallery">
                                                        <img src="<?php echo e($product->getFirstMediaUrl('logo')); ?>  "
                                                            class="custom-image" alt="<?php echo e($product->name); ?>">
                                                    </a>
                                                </div>
                                                <div class="d-flex flex-column justify-content-between">
                                                    <div>
                                                        <h4 class="text-white"><?php echo e($product->title); ?></h4>
                                                        <div>
                                                            <p class="service-text"><?php echo e($product->description); ?></p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <h6><?php echo e($product->price); ?>₺</h6>
                                            </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>

                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </div>
            </section>
        <?php endif; ?>
    <?php endif; ?>
    <?php if($contactNumber): ?>
    <section id="contact">


        <div class="parallax parallax-2">
            <div class="container">
                <div class="justify-content-center row ">
                    <div id="contactForm" class="contact-form col-sm-12 col-md-9 col-lg-9 col-xl-5">
                        <?php echo csrf_field(); ?>
                        <div class="text-center">
                            <div class="contact-title-area">
                                <h2 class=""><?php echo e($contactNumber->title); ?></h2>
                                <h3 class="italic-font-style"><?php echo e($contactNumber->sub_title); ?></h3>
                                <div class="d-flex justify-content-center align-items-center">
                                    <div class="orange-line"></div>
                                </div>
                            </div>
                        </div>
                        <div class="gap-2 contact-number-area"><a
                                class="fs-4 text-white align-items-center d-flex justify-content-center"
                                href="tel:<?php echo e($contactNumber->number); ?>"><i class="fa-solid fa-phone me-2"></i><?php echo e($contactNumber->number); ?></a>
                        </div>
                        
                        
                        
                        
                        
                        
                        
                        
                        
                        
                        
                        
                        
                        
                        
                        
                        
                        
                        
                        

                        
                        
                        
                        
                        
                    </div>
                    
                    
                    

                    
                    
                    

                    
                    
                    
                    
                    
                    
                    
                    
                    
                    
                    
                    
                    
                    
                    
                    
                    
                    

                    
                    
                    
                    
                    
                    
                    
                    

                    
                    
                    
                    

                    
                    
                    

                    
                    
                    
                    
                    
                    
                    
                    
                    
                    
                    
                    
                    
                    
                    
                    
                    
                    
                    
                    

                    

                    
                    
                    
                    
                    

                    
                    
                    
                    
                    
                    
                    
                    
                    
                    
                    
                    
                    
                    
                    

                    
                    
                    
                    
                    
                    
                    
                    
                    


                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>
    <?php if($events->isNotEmpty()): ?>
        <section id="events">
            <div class="container events-slider">
                <div class="text-center mt-4">
                    <h1 class="">ETKİNLİKLERİMİZ</h1>
                    <h3 class="italic-font-style">Eğlence ve Afiyetle</h3>
                    <div class="d-flex justify-content-center align-items-center">
                        <div class="orange-line"></div>
                    </div>
                </div>
            </div>
            <div class="swiper mySwiper1 container events-slider">
                <div class="swiper-wrapper">
                    <?php $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="swiper-slide">
                            <div class="d-flex flex-column">
                                <div class="custom-image-container image-link">
                                    <div class="popup-gallery h-100">
                                        <a href='<?php echo e($event->getFirstMediaUrl('logo')); ?>' class="project-gallery">
                                            <img src="<?php echo e($event->getFirstMediaUrl('logo')); ?>" class="custom-image "
                                                alt="Custom Image">
                                        </a>
                                        <div class="icon-overlay">
                                            <i class="fa-regular fa-image icon-borders image-link"></i>
                                        </div>
                                    </div>
                                </div>
                                <a href="" class="text-start select-disable"><?php echo e($event->title); ?></a>
                                <div class="d-flex flex-row gap-4 select-disable">
                                    <div class="d-flex flex-row"><i
                                            class="fa-solid fa-calendar-days events-icons-settings"></i>
                                        <p class="icons-description">
                                            <?php echo e($event->date ? date('d-m-Y', strtotime($event->date)) : '-'); ?></p>
                                    </div>
                                    <div class="d-flex flex-row"><i class="fa-solid fa-clock events-icons-settings"></i>
                                        <p class="icons-description">
                                            <?php echo e($event->start_time ? date('H:i', strtotime($event->start_time)) : '-'); ?>-<?php echo e($event->end_time ? date('H:i', strtotime($event->end_time)) : '-'); ?>

                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                // Time inputlarındaki saniyeleri kaldırmak için
                                const timeInputs = document.querySelectorAll('input[type="time"]');

                                timeInputs.forEach(input => {
                                    input.addEventListener('input', function() {
                                        // Kullanıcı zaman seçtiğinde saniyeleri kaldır
                                        let value = input.value;
                                        let timeParts = value.split(':'); // Saat ve dakikayı ayır
                                        if (timeParts.length > 1) {
                                            // Eğer saniyeler varsa, saniyeyi kes
                                            input.value = `${timeParts[0]}:${timeParts[1]}`;
                                        }
                                    });
                                });
                            });
                        </script>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </section>
    <?php endif; ?>



    <?php if($companyDatas->isNotEmpty()): ?>
        <div class="counter-settings d-flex justify-content-center align-items-center">
            <div class="container">
                <div class="counter-contents">
                    <div class="row text-center">
                        <?php $__currentLoopData = $companyDatas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $companyData): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="col-md-3 ">
                                <div class="card">
                                    <div id="counter1" class="counter slow" data-count="<?php echo e($companyData->number); ?>">0
                                    </div>
                                    <p class="fs-6"><?php echo e($companyData->content); ?></p>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/balikesir-baro/resources/views/home.blade.php ENDPATH**/ ?>