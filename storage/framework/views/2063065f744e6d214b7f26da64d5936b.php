<?php $__env->startSection('content'); ?>
    <table class="table table-striped container">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Adı Soyadı</th>
                <th scope="col">E-Mail</th>
                <th scope="col">Konu</th>
                <th scope="col">Mesaj</th>
                <th scope="col">Ulaşıldı/Sil</th>
            </tr>
        </thead>
        <tbody>

            <?php $__currentLoopData = $contacts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $contact): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td>#</td>
                    <td><?php echo e($contact->name_surname); ?></td>
                    <td><?php echo e($contact->mail); ?></td>
                    <td><?php echo e($contact->subject); ?></td>
                    <td><?php echo e($contact->message); ?></td>

                    <td>
                        <!-- Silme işlemi için form -->
                        <form id="deleteForm" action="<?php echo e(route('admin.contacts.destroy', $contact->id)); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="button" class="btn btn-danger btn-sm" onclick="confirmDelete()">Sil</button>
                        </form>


                        <script>
                            function confirmDelete() {
                                Swal.fire({
                                    title: "Silmek istediğinizden emin misiniz?",
                                    text: "Müşteriye geri dönüş yapıldı mı?",
                                    icon: "warning",
                                    showCancelButton: true,
                                    confirmButtonColor: "#d33",
                                    cancelButtonColor: "#3085d6",
                                    confirmButtonText: "Evet, Sil!",
                                    cancelButtonText: "İptal"
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        document.getElementById("deleteForm").submit();
                                    }
                                });
                            }

                            <?php if(session('success')): ?>
                                Swal.fire({
                                    title: "Başarılı!",
                                    text: "<?php echo e(session('success')); ?>",
                                    icon: "success",
                                    timer: 2000,
                                    confirmButtonText: 'Tamam'
                                });
                            <?php endif; ?>
                        </script>

                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/balikesir-baro/resources/views/admin/contacts/index.blade.php ENDPATH**/ ?>