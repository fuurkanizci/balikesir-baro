<?php $__env->startSection('content'); ?>
<form id="aboutUsForm" class="container reservation-form d-flex flex-column justify-content-center" enctype="multipart/form-data" method="POST">
    <?php echo csrf_field(); ?>
    <?php echo method_field('PUT'); ?> <!-- Laravel'de güncelleme işlemleri için gerekli -->

        <div class="">
                <div class="form-group mb-4">
                    <label for="inputFullName">Başlık</label>
                    <input type="text" class="form-control" name="title" id="inputFullName" value="<?php echo e($aboutUs->title); ?>">
                </div>
                <div class="form-group mb-4">
                    <label for="text">Alt Başlık</label>
                    <input type="text" class="form-control" name="sub_title" id="inputEmail" value="<?php echo e($aboutUs->sub_title); ?>">
                </div>
                <div class="form-group mb-4">
                    <label for="">Açıklama Metni</label>
                    <textarea class="form-control" cols="160" name="description"><?php echo e($aboutUs->description); ?></textarea>
                </div>
                <div class="col-sm-12 col-md-12">
                    <div class="mb-3">
                        <?php echo $__env->make('admin.includes._dropzone-single', ['title' => '', 'count' => '-1', 'type' => 'logo', 'mimes' => ['image/jpeg', 'image/jpg', 'image/png', 'image/webp']], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                        <?php if(!empty($aboutUs->getMedia('logo')) && count($aboutUs->getMedia('logo')) > 0): ?>
                            <div class="form-group mb-3">
                                <div class="row">
                                    <div class="col-sm-12 col-md-3 col-lg-2">
                                        <div class="gallery-image mb-3">
                                            <img src="<?php echo e($aboutUs->getFirstMediaUrl('logo')); ?>"
                                                 alt="Logo">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="text-center mt-4 ">
                    <button name="submit" type="submit" class="btn btn-success">Kaydet</button></div>
            </div>
    </form>
<script>
    window.addEventListener('DOMContentLoaded', () => {
        let $aboutUsUpdateForm = $("form#aboutUsForm");

        $aboutUsUpdateForm.on("submit", function (e) {
            e.preventDefault();
            $aboutUsUpdateForm.find("button[type=submit]").attr("disabled", "disabled");

            $.ajax({
                url: '<?php echo e(route('admin.aboutUs.update', ['aboutU' => $aboutUs->id])); ?>',
                method: 'POST',
                data: $aboutUsUpdateForm.serialize(),
                success: function (response) {
                    // Başarı durumunda SweetAlert göster
                    Swal.fire({
                        icon: 'success',
                        title: 'Başarılı!',
                        text: 'Veriler başarıyla güncellendi.',
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'Tamam'
                    }).then(() => {
                        window.location = "<?php echo e(route('admin.aboutUs.index')); ?>"; // Başarıyla yönlendir
                    });
                },
                error: function (e) {
                    $aboutUsUpdateForm.find("button[type=submit]").removeAttr("disabled");

                    // Hata durumunda SweetAlert göster
                    Swal.fire({
                        icon: 'error',
                        title: 'Bir Hata Oluştu!',
                        text: 'İşlem sırasında bir hata meydana geldi. Lütfen tekrar deneyin.',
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

<?php echo $__env->make("admin.layouts.layout", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/balikesir-baro/resources/views/admin/aboutUs/edit.blade.php ENDPATH**/ ?>