<?php $__env->startSection('content'); ?>
    <!-- Ekleme butonu (sağ üst köşe) -->
    <div class="text-right mb-3">
        <a href="<?php echo e(route('admin.products.create')); ?>" class="btn btn-success">Yeni Ekle</a>
    </div>

    <table class="table table-striped container">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Adı</th>
                <th scope="col">Açıklaması</th>
                <th scope="col">Kategorisi</th>
                <th scope="col">Fiyatı</th>
                <th scope="col">Düzenleme</th>
                <th scope="col">Silme</th>
            </tr>
        </thead>
        <tbody>

            <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td>#</td>
                    <td><?php echo e($product->title); ?></td>
                    <td><?php echo e($product->description); ?></td>
                    <td><?php echo e($product->category->name); ?></td>
                    <td><?php echo e($product->price); ?></td>
                    <td><a href="<?php echo e(route('admin.products.edit', $product->id)); ?>"
                            class="btn btn-primary btn-sm">Düzenle</a></td>
                    <td>
                        <!-- Silme işlemi için form -->
                        <form action="<?php echo e(route('admin.products.destroy', $product->id)); ?>" method="POST"
                            onsubmit="return confirm('Bu paylaşımı silmek istediğinizden emin misiniz?');">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn btn-danger btn-sm">Sil</button>
                        </form>
                        <script>
                            window.addEventListener('DOMContentLoaded', () => {
                                let $deleteForm = $("form[action='<?php echo e(route('admin.products.destroy', $product->id)); ?>']");

                                $deleteForm.on("submit", function(e) {
                                    e.preventDefault();

                                    Swal.fire({
                                        title: "Bu paylaşımı silmek istediğinizden emin misiniz?",
                                        text: "Silme işlemi geri alınamaz!",
                                        icon: "warning",
                                        showCancelButton: true,
                                        confirmButtonColor: "#d33",
                                        cancelButtonColor: "#28a745",
                                        confirmButtonText: "Evet, sil!",
                                        cancelButtonText: "İptal"
                                    }).then((result) => {
                                        if (result.isConfirmed) {
                                            $deleteForm.off("submit").submit(); // Onaylanınca formu gönder
                                        }
                                    });
                                });
                            });
                        </script>

                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/balikesir-baro/resources/views/admin/products/index.blade.php ENDPATH**/ ?>