<?php $__env->startSection('content'); ?>
    <!-- Ekleme butonu (sağ üst köşe) -->
    <div class="text-right mb-3">
        <a href="<?php echo e(route('admin.categories.create')); ?>" class="btn btn-success">Yeni Ekle</a>
    </div>

    <table class="table table-striped container">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Adı</th>
                <th scope="col">Düzenleme</th>
                <th scope="col">Silme</th>
            </tr>
        </thead>
        <tbody>

            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td>#</td>
                    <td><?php echo e($category->name); ?></td>
                    <td><a href="<?php echo e(route('admin.categories.edit', $category->id)); ?>"
                            class="btn btn-primary btn-sm">Düzenle</a></td>
                    <td>
                        <!-- Silme işlemi için form -->
                        <form class="deleteCategoryForm" action="<?php echo e(route('admin.categories.destroy', $category->id)); ?>"
                            method="POST">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn btn-danger btn-sm">Sil</button>
                        </form>


                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                const deleteForms = document.querySelectorAll('.deleteCategoryForm');
                                deleteForms.forEach(function(deleteForm) {
                                    deleteForm.addEventListener('submit', function(e) {
                                        e.preventDefault(); // Formu engelle

                                        Swal.fire({
                                            title: 'Silme işlemini onaylıyor musunuz?',
                                            text: 'Bu işlem geri alınamaz!',
                                            icon: 'warning',
                                            showCancelButton: true,
                                            confirmButtonColor: "#d33",
                                            cancelButtonColor: "#3085d6",
                                            confirmButtonText: 'Evet, sil!',
                                            cancelButtonText: 'İptal'
                                        }).then((result) => {
                                            if (result.isConfirmed) {
                                                deleteForm.submit(); // Onaylandıysa formu gönder
                                            }
                                        });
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

<?php echo $__env->make('admin.layouts.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/balikesir-baro/resources/views/admin/categories/index.blade.php ENDPATH**/ ?>