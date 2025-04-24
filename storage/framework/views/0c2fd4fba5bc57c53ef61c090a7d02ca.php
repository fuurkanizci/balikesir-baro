<?php $__env->startSection('content'); ?>
    <form id="productsCreateForm" class="container reservation-form d-flex flex-column justify-content-center" method="POST">
        <?php echo csrf_field(); ?>
        <div class="">
            <div class="form-group mb-4">
                <label for="inputFullName">Ad</label>
                <input type="text" class="form-control" name="title">
            </div>
            <div class="form-group mb-4">
                <label for="inputFullName">Açıklaması</label>
                <input type="text" class="form-control" name="description">
            </div>
            <div class="form-group mb-4">
                <label for="text">Fiyat</label>
                <input type="number" class="form-control" name="price">
            </div>

            <!-- Kategori Seçimi -->
            <div class="form-group mb-4">
                <label for="category_id">Kategori Seç</label>
                <select class="form-control" name="category_id" id="category_id">
                    <option value="">Kategori Seçiniz</option>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($category->id); ?>"><?php echo e($category->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="col-sm-12 col-md-12">
                <div class="mb-3">
                    <?php echo $__env->make('admin.includes._dropzone-single', [
                        'title' => '',
                        'count' => '-1',
                        'type' => 'logo',
                        'mimes' => ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'],
                    ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </div>
            </div>
            <div class="text-center mt-4">
                <button name="submit" type="submit" class="btn btn-success">Kaydet</button>
            </div>
        </div>
    </form>

    <script>
        window.addEventListener('DOMContentLoaded', () => {
            let $productsCreateForm = $("form#productsCreateForm");
            $productsCreateForm.on("submit", function(e) {
                e.preventDefault();

                $productsCreateForm.find("button[type=submit]").attr("disabled", "disabled");

                $.ajax({
                    url: '<?php echo e(route('admin.products.store')); ?>',
                    method: 'POST',
                    data: $productsCreateForm.serialize(),
                    success: function(response) {
                        Swal.fire({
                            title: "Başarılı!",
                            text: "Yeni ürün başarıyla eklendi.",
                            icon: "success",
                            confirmButtonText: 'Tamam',
                            timer: 2000
                        }).then(() => {
                            window.location = "<?php echo e(route('admin.products.index')); ?>";
                        });
                    },
                    error: function(e) {
                        $productsCreateForm.find("button[type=submit]").removeAttr("disabled");

                        Swal.fire({
                            title: "Hata!",
                            text: "Ürün eklenirken bir hata oluştu: " + e.responseJSON
                                .message,
                            icon: "error",
                            confirmButtonText: "Tamam"
                        });
                    }
                });

                // Dropzone queue işlemi
                if ($productsCreateForm.find("input[type=file]").get(0).files.length > 0) {
                    dropzoneInstance.processQueue();
                } else {
                    $productsCreateForm.submit();
                }

            });
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\balikesir-baro\resources\views/admin/products/create.blade.php ENDPATH**/ ?>