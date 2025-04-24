<?php $__env->startSection('content'); ?>
    <form id="bannersForm" class="container reservation-form d-flex flex-column justify-content-center " method="POST">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>
        <div class="">
            <div class="form-group mb-4">
                <label for="inputFullName">Başlık</label>
                <input type="text" class="form-control" name="title" id="inputFullName" value="<?php echo e($banner->title); ?>">
            </div>
            <div class="form-group mb-4">
                <label for="text">Alt Başlık</label>
                <input type="text" class="form-control" name="sub_title" id="inputEmail"
                    value="<?php echo e($banner->sub_title); ?>">
            </div>
            <div class="col-sm-12 col-md-12">
                <div class="mb-3">
                    <?php echo $__env->make('admin.includes._dropzone-single', [
                        'title' => '',
                        'count' => '-1',
                        'type' => 'logo',
                        'mimes' => ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'],
                    ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    <?php if(!empty($banner->getMedia('logo')) && count($banner->getMedia('logo')) > 0): ?>
                        <div class="form-group mb-3">
                            <div class="row">
                                <div class="col-sm-12 col-md-3 col-lg-2">
                                    <div class="gallery-image mb-3">
                                        <img src="<?php echo e($banner->getFirstMediaUrl('logo')); ?>" alt="Logo">
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            
            
            
            
            <div class="text-center mt-4 ">
                <button name="submit" type="submit" class="btn btn-success">Kaydet</button>
            </div>
        </div>
    </form>

    <script>
        window.addEventListener('DOMContentLoaded', () => {
            let $bannersEditForm = $("form#bannersForm");
            $bannersEditForm.on("submit", function(e) {
                e.preventDefault();
                $bannersEditForm.find("button[type=submit]").attr("disabled", "disabled");

                $.ajax({
                    url: '<?php echo e(route('admin.banners.update', ['banner' => $banner->id])); ?>', // Update route
                    method: 'POST', // PUT request for update
                    data: $bannersEditForm.serialize(),
                    success: function(response) {
                        // Başarılı işlem sonrası SweetAlert göster
                        Swal.fire({
                            icon: 'success',
                            title: 'Başarılı!',
                            text: 'Banner başarıyla güncellendi.',
                            confirmButtonColor: '#3085d6',
                            confirmButtonText: 'Tamam'
                        }).then(() => {
                            window.location =
                            "<?php echo e(route('admin.banners.index')); ?>"; // Başarıyla yönlendir
                        });
                    },
                    error: function(e) {
                        // Hata durumunda butonu aktif yap
                        $bannersEditForm.find("button[type=submit]").removeAttr("disabled");

                        // Genel hata mesajı
                        Swal.fire({
                            icon: 'error',
                            title: 'Bir Hata Oluştu!',
                            text: 'Banner güncellenirken bir sorun oluştu. Lütfen tekrar deneyin.',
                            confirmButtonColor: '#d33',
                            confirmButtonText: 'Tamam'
                        });

                        // Eğer hata detayları varsa, detayları göster
                        if (e.responseJSON && e.responseJSON.message) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Hata Detayları',
                                text: e.responseJSON.message,
                                confirmButtonColor: '#d33',
                                confirmButtonText: 'Tamam'
                            });
                        }

                        // Ajax hata callback fonksiyonunu çağır
                        ajaxDefaultErrorCallback(e);
                    }
                });
            });
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/balikesir-baro/resources/views/admin/banners/edit.blade.php ENDPATH**/ ?>