<?php $__env->startSection('content'); ?>
    <form id="productsEditForm" class="container reservation-form d-flex flex-column justify-content-center" method="POST">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?> <!-- Laravel'de güncelleme işlemleri için gerekli -->

        <div class="">
            <div class="form-group mb-4">
                <label for="inputFullName">Adı</label>
                <input type="text" class="form-control" name="title" id="inputFullName" value="<?php echo e($product->title); ?>">
            </div>
            <div class="form-group mb-4">
                <label for="inputFullName">Açıklaması</label>
                <input type="text" class="form-control" name="description" id="inputFullName"
                    value="<?php echo e($product->description); ?>">
            </div>
            <div class="form-group mb-4">
                <label for="text">Fiyatı</label>
                <input type="number" class="form-control" name="price" id="inputEmail" value="<?php echo e($product->price); ?>">
            </div>
            <div class="form-group mb-4">
                <label for="category_id">Kategori</label>
                <select class="form-control" name="category_id" id="category_id">
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($category->id); ?>" <?php echo e($product->category_id == $category->id ? 'selected' : ''); ?>>
                            <?php echo e($category->name); ?>

                        </option>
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
                    <?php if(!empty($product->getMedia('logo')) && count($product->getMedia('logo')) > 0): ?>
                        <div class="form-group mb-3">
                            <div class="row">
                                <div class="col-sm-12 col-md-3 col-lg-2">
                                    <div class="gallery-image mb-3">
                                        <img src="<?php echo e($product->getFirstMediaUrl('logo')); ?>" alt="Logo">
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
            let $productsEditForm = $("form#productsEditForm");

            $productsEditForm.on("submit", function(e) {
                e.preventDefault();

                // Buton disable et
                $productsEditForm.find("button[type=submit]").attr("disabled", "disabled");

                $.ajax({
                    url: '<?php echo e(route('admin.products.update', ['product' => $product->id])); ?>',
                    method: 'POST',
                    data: $productsEditForm.serialize(),
                    success: function() {
                        Swal.fire({
                            title: "Başarılı!",
                            text: "Ürün başarıyla güncellendi.",
                            icon: "success",
                            timer: 2000,
                            confirmButtonText: 'Tamam'

                        }).then(() => {
                            window.location =
                                "<?php echo e(route('admin.products.index')); ?>"; // Başarı sonrası yönlendirme
                        });
                    },
                    error: function(e) {
                        $productsEditForm.find("button[type=submit]").removeAttr("disabled");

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

<?php echo $__env->make('admin.layouts.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\balikesir-baro\resources\views/admin/products/edit.blade.php ENDPATH**/ ?>