<?php $__env->startSection('content'); ?>
    <!-- Ekleme butonu (sağ üst köşe) -->
    <div class="text-right mb-3">
        <a href="<?php echo e(route('admin.todaysSpecials.create')); ?>" class="btn btn-success">Yeni Ekle</a>
    </div>

    <table class="table table-striped container">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Yemek Adı</th>
                <th scope="col">Fiyatı</th>
                <th scope="col">Düzenleme</th>
                <th scope="col">Silme</th>
            </tr>
        </thead>
        <tbody>

            <?php $__currentLoopData = $todaysSpecials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $todaysSpecial): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td>#</td>
                    <td><?php echo e($todaysSpecial->food_name); ?></td>
                    <td><?php echo e($todaysSpecial->price); ?></td>
                    <td><a href="<?php echo e(route('admin.todaysSpecials.edit', $todaysSpecial->id)); ?>"
                            class="btn btn-primary btn-sm">Düzenle</a></td>
                    <td>
                        <!-- Silme işlemi için form -->
                        <form action="<?php echo e(route('admin.todaysSpecials.destroy', $todaysSpecial->id)); ?>" method="POST"
                            id="deleteFormTodaysSpecial">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="button" class="btn btn-danger btn-sm"
                                onclick="confirmDeleteTodaysSpecial()">Sil</button>
                        </form>

                        <script>
                            function confirmDeleteTodaysSpecial() {
                                Swal.fire({
                                    title: "Bu paylaşımı silmek istediğinizden emin misiniz?",
                                    icon: "warning",
                                    text: "Bu işlem geri alınamaz.",
                                    showCancelButton: true,
                                    confirmButtonColor: "#d33",
                                    cancelButtonColor: "#3085d6",
                                    confirmButtonText: "Evet, Sil!",
                                    cancelButtonText: "İptal"
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        document.getElementById("deleteFormTodaysSpecial").submit();
                                    }
                                });
                            }
                        </script>

                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/balikesir-baro/resources/views/admin/todaysSpecials/index.blade.php ENDPATH**/ ?>