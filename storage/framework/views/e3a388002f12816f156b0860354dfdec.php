<?php $__env->startSection('content'); ?>
    <form id="companyDatasEditForm" class="container reservation-form d-flex flex-column justify-content-center "
        method="POST">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>
        <div class="">
            <div class="form-group mb-4">
                <label for="content">Metin</label>
                <input type="text" class="form-control" name="content" id="content" value="<?php echo e($companyData->content); ?>">
            </div>
            <div class="form-group mb-4">
                <label for="number">Sayı</label>
                <input type="number" class="form-control" name="number" id="number" value="<?php echo e($companyData->number); ?>">
            </div>

            <div class="col-sm-12 col-md-12">
                <p class="fs-3">BU ALAN HEADER/FOOTER/LOGİNDE Kİ SAYFA LOGOSUNU DEĞİŞTİRİR</p>
                <div class="mb-3">
                    <?php echo $__env->make('admin.includes._dropzone-single', [
                        'title' => '',
                        'count' => '-1',
                        'type' => 'logo',
                        'mimes' => ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'],
                    ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    <?php if(!empty($companyData->getMedia('logo')) && count($companyData->getMedia('logo')) > 0): ?>
                        <div class="form-group mb-3">
                            <div class="row">
                                <div class="col-sm-12 col-md-3 col-lg-2">
                                    <div class="gallery-image mb-3">
                                        <img src="<?php echo e($companyData->getFirstMediaUrl('logo')); ?>" alt="Logo">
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
            let $companyDatasEditForm = $("form#companyDatasEditForm");
            $companyDatasEditForm.on("submit", function(e) {
                e.preventDefault();
                $companyDatasEditForm.find("button[type=submit]").attr("disabled", "disabled");

                $.ajax({
                    url: '<?php echo e(route('admin.companyDatas.update', ['companyData' => $companyData->id])); ?>',
                    method: 'POST',
                    data: $companyDatasEditForm.serialize(),
                    success: function(response) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Başarılı!',
                            text: 'Öne çıkan paylaşım başarıyla güncellendi.',
                            confirmButtonColor: '#3085d6',
                            confirmButtonText: 'Tamam'
                        }).then(() => {
                            window.location =
                                "<?php echo e(route('admin.companyDatas.index')); ?>"; // Başarıyla yönlendir
                        });
                    },
                    error: function(xhr) {
                        $companyDatasEditForm.find("button[type=submit]").removeAttr(
                            "disabled");

                        let errorMessage = "Bir hata oluştu. Lütfen tekrar deneyin.";
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }

                        Swal.fire({
                            icon: 'error',
                            title: 'Hata!',
                            text: errorMessage,
                            confirmButtonColor: '#d33',
                            confirmButtonText: 'Tamam'
                        });
                    }
                });

            });
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/balikesir-baro/resources/views/admin/companyDatas/edit.blade.php ENDPATH**/ ?>