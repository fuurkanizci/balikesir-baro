<?php $__env->startSection('content'); ?>
    <form id="categoriesEditForm" class="container reservation-form d-flex flex-column justify-content-center" method="POST">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?> <!-- Laravel'de güncelleme işlemleri için gerekli -->

        <div class="">
            <div class="form-group mb-4">
                <label for="inputFullName">Adı</label>
                <input type="text" class="form-control" name="name" id="inputFullName" value="<?php echo e($category->name); ?>">
            </div>
            <div class="text-center mt-4 ">
                <button name="submit" type="submit" class="btn btn-success">Kaydet</button>
            </div>
        </div>
    </form>

    <script>
        window.addEventListener('DOMContentLoaded', () => {
            let $categoriesEditForm = $("form#categoriesEditForm");

            $categoriesEditForm.on("submit", function(e) {
                e.preventDefault();

                $categoriesEditForm.find("button[type=submit]").attr("disabled", "disabled");

                // URL'de category ID'yi doğru şekilde gönderdiğinizden emin olun
                let updateUrl = '<?php echo e(route('admin.categories.update', ['category' => ':id'])); ?>'.replace(
                    ':id', '<?php echo e($category->id); ?>');

                $.ajax({
                    url: updateUrl, // Güncelleme URL'si
                    method: 'PUT',
                    data: $categoriesEditForm.serialize(),
                    success: function(response) {
                        if (response.success) {
                            // Eğer sunucudan başarılı bir yanıt alırsak
                            Swal.fire({
                                title: "Başarılı!",
                                text: "Kategori başarıyla güncellendi.",
                                icon: "success",
                                timer: 2000,
                                confirmButtonText: 'Tamam'

                            }).then(() => {
                                window.location =
                                    "<?php echo e(route('admin.categories.index')); ?>";
                            });
                        } else {
                            // Başarılı olmasına rağmen bir hata mesajı varsa
                            Swal.fire({
                                title: "Hata!",
                                text: "Kategori güncellenirken bir hata oluştu.",
                                icon: "error",
                                confirmButtonText: "Tamam"
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        // Sunucudan gelen hata yanıtını kontrol etme
                        $categoriesEditForm.find("button[type=submit]").removeAttr("disabled");

                        console.log("Hata Durumu:", status);
                        console.log("Hata Mesajı:", error);
                        console.log("Sunucu Yanıtı:", xhr.responseText);

                        // Hata mesajını özelleştir
                        Swal.fire({
                            title: "Hata!",
                            text: "Kategori güncellenirken bir sorun oluştu.",
                            icon: "error",
                            confirmButtonText: "Tamam"
                        });
                    }
                });
            });
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/balikesir-baro/resources/views/admin/categories/edit.blade.php ENDPATH**/ ?>