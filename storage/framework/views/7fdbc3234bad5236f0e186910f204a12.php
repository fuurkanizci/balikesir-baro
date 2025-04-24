<?php $__env->startSection('content'); ?>
    <form id="socialMediasCreateForm" class="container reservation-form d-flex flex-column justify-content-center"
        method="POST"> <!-- enctype ekledik -->
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?> <!-- Eğer yeni kayıt ekliyorsanız POST kullanmalısınız -->
        <div class="">
            <div class="form-group mb-4">
                <label for="name">Ad</label>
                <input type="text" class="form-control" name="name" id="name">
            </div>
            <div class="form-group mb-4">
                <label for="url">Link Uzantısı</label>
                <input type="text" class="form-control" name="url" id="url">
            </div>

            <!-- Kategori Seçimi -->
            <div class="form-group mb-4">
                <label for="icon">İkon Sınıfı (Font Awesome)</label>
                <input type="text" name="icon" id="icon" class="form-control">
                <small>Font Awesome ikonlarını kullanabilirsiniz. <a href="https://fontawesome.com/icons"
                        target="_blank">İkonları görüntüle</a></small>
            </div>

            <div class="text-center mt-4">
                <button name="submit" type="submit" class="btn btn-success">Kaydet</button>
            </div>
        </div>
    </form>

    <script>
        $(document).ready(function() {
            let $form = $("#socialMediasCreateForm");

            $form.on("submit", function(e) {
                e.preventDefault();

                let $submitButton = $form.find("button[type=submit]");
                $submitButton.attr("disabled", "disabled");

                $.ajax({
                    url: '<?php echo e(route('admin.socialMedias.store')); ?>',
                    method: 'POST',
                    data: $form.serialize(),
                    success: function() {
                        Swal.fire({
                            title: "Başarılı!",
                            text: "Yeni ürün başarıyla eklendi.",
                            icon: "success",
                            confirmButtonText: 'Tamam',
                            timer: 2000
                        }).then(() => {
                            window.location.href =
                                "<?php echo e(route('admin.socialMedias.index')); ?>";
                        });
                    },
                    error: function(xhr) {
                        let errorMessage = xhr.responseJSON?.message || "Bir hata oluştu!";

                        Swal.fire({
                            title: "Hata!",
                            text: errorMessage,
                            icon: "error",
                            confirmButtonText: "Tamam"
                        });

                        $submitButton.removeAttr("disabled");
                    }
                });

                // Dropzone işlemi
                if ($form.find("input[type=file]").length > 0 && $form.find("input[type=file]")[0].files
                    .length > 0) {
                    dropzoneInstance.processQueue();
                } else {
                    $form.submit();
                }
            });
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\balikesir-baro\resources\views/admin/socialMedias/create.blade.php ENDPATH**/ ?>