<?php $__env->startSection('content'); ?>
    <!-- Ekleme butonu (sağ üst köşe) -->
    <div class="text-right mb-3 d-flex flex-row justify-content-between">
        <a href="<?php echo e(route('admin.companyDatas.create')); ?>" class="btn btn-success">Yeni Ekle</a>
    </div>

    <table class="table table-striped container">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Metin</th>
                <th scope="col">Sayı</th>
                <th scope="col">Düzenleme</th>
                <th scope="col">Silme</th>
            </tr>
        </thead>
        <tbody>

            <?php $__currentLoopData = $companyDatas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $companyData): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td>#</td>
                    <td><?php echo e($companyData->content); ?></td>
                    <td><?php echo e($companyData->number); ?></td>
                    <td><a href="<?php echo e(route('admin.companyDatas.edit', $companyData->id)); ?>"
                            class="btn btn-primary btn-sm">Düzenle</a></td>
                    <td>
                        <!-- Silme işlemi için form -->
                        <form action="<?php echo e(route('admin.companyDatas.destroy', $companyData->id)); ?>" method="POST"
                            id="deleteFormCompanyData">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="button" class="btn btn-danger btn-sm"
                                onclick="confirmDeleteCompanyData()">Sil</button>
                        </form>

                        <script>
                            function confirmDeleteCompanyData() {
                                Swal.fire({
                                    title: "Bu içeriği silmek istediğinizden emin misiniz?",
                                    icon: "warning",
                                    text: "Müşteriye geri dönüş yapıldı mı?",
                                    showCancelButton: true,
                                    confirmButtonColor: "#d33",
                                    cancelButtonColor: "#3085d6",
                                    confirmButtonText: "Evet, Sil!",
                                    cancelButtonText: "İptal"
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        document.getElementById("deleteFormCompanyData").submit();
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

<?php echo $__env->make('admin.layouts.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/balikesir-baro/resources/views/admin/companyDatas/index.blade.php ENDPATH**/ ?>