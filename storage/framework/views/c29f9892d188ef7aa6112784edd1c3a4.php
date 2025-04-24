<?php $__env->startSection('content'); ?>
    <form id="categoriesCreateForm" class="container reservation-form d-flex flex-column justify-content-center "
        method="POST">
        <?php echo csrf_field(); ?> <!-- CSRF Token -->
        <div class="">
            <div class="form-group mb-4">
                <label for="inputFullName">Ad</label>
                <input type="text" class="form-control" name="name" required>
            </div>

            <div class="text-center mt-4 ">
                <button name="submit" type="submit" class="btn btn-success">Kaydet</button>
            </div>
        </div>
    </form>

    <script>
        window.addEventListener('DOMContentLoaded', () => {
            let $categoriesCreateForm = $("form#categoriesCreateForm");

            $categoriesCreateForm.on("submit", function(e) {
                e.preventDefault(); // Formun normal submit olmasını engelle

                // Submit butonunu disable et
                $categoriesCreateForm.find("button[type=submit]").attr("disabled", "disabled");

                // AJAX isteği
                $.ajax({
                    url: '<?php echo e(route('admin.categories.store')); ?>',
                    method: 'POST',
                    data: $categoriesCreateForm.serialize(),
                    success: function() {
                        Swal.fire({
                            title: "Başarılı!",
                            text: "Kategori başarıyla eklendi.",
                            icon: "success",
                            timer: 2000,
                            confirmButtonText: 'Tamam'
                        }).then(() => {
                            window.location =
                                "<?php echo e(route('admin.categories.index')); ?>"; // Başarı sonrası yönlendirme
                        });
                    },
                    error: function(e) {
                        $categoriesCreateForm.find("button[type=submit]").removeAttr(
                            "disabled");

                        Swal.fire({
                            title: "Hata!",
                            text: "Kategori eklenirken bir hata oluştu.",
                            icon: "error",
                            confirmButtonText: "Tamam"
                        });
                    }
                });
            });
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/balikesir-baro/resources/views/admin/categories/create.blade.php ENDPATH**/ ?>