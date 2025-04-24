<?php $__env->startSection('content'); ?>
    <!-- Ekleme butonu (sağ üst köşe) -->
    <div class="text-right mb-3">
        <a href="<?php echo e(route('admin.banners.create')); ?>" class="btn btn-success">Yeni Ekle</a>
    </div>

    <table class="table table-striped container">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Başlık</th>
                <th scope="col">Altyazı</th>
                <th scope="col">Düzenleme</th>
                <th scope="col">Silme</th>
            </tr>
        </thead>
        <tbody>

            <?php $__currentLoopData = $banners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $banner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td>#</td>
                    <td><?php echo e($banner->title); ?></td>
                    <td><?php echo e($banner->sub_title); ?></td>
                    <td><a href="<?php echo e(route('admin.banners.edit', $banner->id)); ?>" class="btn btn-primary btn-sm">Düzenle</a>
                    </td>
                    <td>
                        <!-- Silme işlemi için form -->
                        <form action="<?php echo e(route('admin.banners.destroy', $banner->id)); ?>" method="POST"
                            id="deleteFormBanner">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="button" class="btn btn-danger btn-sm"
                                onclick="confirmDeleteBanner()">Sil</button>
                        </form>

                        <script>
                            function confirmDeleteBanner() {
                                Swal.fire({
                                    title: "Bu bannerı silmek istediğinizden emin misiniz?",
                                    icon: "warning",
                                    text: "Bu işlem geri alınamaz.",
                                    showCancelButton: true,
                                    confirmButtonColor: "#d33",
                                    cancelButtonColor: "#3085d6",
                                    confirmButtonText: "Evet, Sil!",
                                    cancelButtonText: "İptal"
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        document.getElementById("deleteFormBanner").submit();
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

<?php echo $__env->make('admin.layouts.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/balikesir-baro/resources/views/admin/banners/index.blade.php ENDPATH**/ ?>