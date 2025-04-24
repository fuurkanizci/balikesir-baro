<?php $__env->startSection('content'); ?>
    <form id="socialMediasEditForm" class="container reservation-form d-flex flex-column justify-content-center"
        method="POST">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?> <!-- Laravel'de güncelleme işlemleri için gerekli -->

        <div class="">
            <div class="form-group mb-4">
                <label for="inputFullName">Adı</label>
                <input type="text" class="form-control" name="name" id="name" value="<?php echo e($socialMedia->name); ?>">
            </div>
            <div class="form-group mb-4">
                <label for="url">Link Uzantısı</label>
                <input type="url" class="form-control" name="url" id="url" value="<?php echo e($socialMedia->url); ?>">
            </div>
            <div class="form-group mb-4">
                <label for="icon">İkon Sınıfı (Font Awesome)</label>
                <input type="text" name="icon" id="icon" class="form-control"
                    value="<?php echo e(old('icon', $socialMedia->icon ?? '')); ?>">
                <small>Font Awesome ikonlarını kullanabilirsiniz. <a href="https://fontawesome.com/icons"
                        target="_blank">İkonları görüntüle</a></small>

            </div>
            <div class="text-center mt-4 ">
                <button name="submit" type="submit" class="btn btn-success">Kaydet</button>
            </div>
        </div>
    </form>


    <script>
        window.addEventListener('DOMContentLoaded', () => {
            let $socialMediasEditForm = $("form#socialMediasEditForm");

            $socialMediasEditForm.on("submit", function(e) {
                e.preventDefault();

                // Buton disable et
                $socialMediasEditForm.find("button[type=submit]").attr("disabled", "disabled");

                $.ajax({
                    url: '<?php echo e(route('admin.socialMedias.update', ['socialMedia' => $socialMedia->id])); ?>',
                    method: 'POST',
                    data: $socialMediasEditForm.serialize(),
                    success: function() {
                        Swal.fire({
                            title: "Başarılı!",
                            text: "Ürün başarıyla güncellendi.",
                            icon: "success",
                            timer: 2000,
                            confirmButtonText: 'Tamam'

                        }).then(() => {
                            window.location =
                                "<?php echo e(route('admin.socialMedias.index')); ?>"; // Başarı sonrası yönlendirme
                        });
                    },
                    error: function(e) {
                        $socialMediasEditForm.find("button[type=submit]").removeAttr(
                            "disabled");

                        Swal.fire({
                            title: "Hata!",
                            text: "Ürün güncellenirken bir hata oluştu: " + e
                                .responseJSON.message,
                            icon: "error",
                            confirmButtonText: "Tamam"
                        });
                    }
                });
            });
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\balikesir-baro\resources\views/admin/socialMedias/edit.blade.php ENDPATH**/ ?>