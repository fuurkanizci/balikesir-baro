<?php $__env->startSection('content'); ?>
    <div class="text-right mb-3">
        <a href="<?php echo e(route('admin.events.create')); ?>" class="btn btn-success">Yeni Ekle</a>
    </div>

    <table class="table table-striped container">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Etkinlik</th>
                <th scope="col">Tarih</th>
                <th scope="col">Başlangıç Zamanı</th>
                <th scope="col">Bitiş Zamanı</th>
                <th scope="col">Düzenleme</th>
                <th scope="col">Silme</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($loop->iteration); ?></td>
                    <td><?php echo e($event->title); ?></td>
                    <td><?php echo e($event->date ? date('d-m-Y', strtotime($event->date)) : '-'); ?></td>
                    <td><?php echo e($event->start_time ? date('H:i', strtotime($event->start_time)) : '-'); ?></td>
                    <td><?php echo e($event->end_time ? date('H:i', strtotime($event->end_time)) : '-'); ?></td>
                    <td>
                        <a href="<?php echo e(route('admin.events.edit', $event->id)); ?>" class="btn btn-primary btn-sm">Düzenle</a>
                    </td>
                    <td>
                        <!-- Silme işlemi için form -->
                        <form action="<?php echo e(route('admin.events.destroy', $event->id)); ?>" method="POST"
                            id="deleteFormEvent<?php echo e($event->id); ?>">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="button" class="btn btn-danger btn-sm"
                                onclick="confirmDeleteEvent(<?php echo e($event->id); ?>)">Sil</button>
                        </form>

                        <script>
                            function confirmDeleteEvent(id) {
                                Swal.fire({
                                    title: "Bu Etkinliği silmek istediğinizden emin misiniz?",
                                    icon: "warning",
                                    text: "Etkinlik silinince geri alınamaz.",
                                    showCancelButton: true,
                                    confirmButtonColor: "#d33",
                                    cancelButtonColor: "#3085d6",
                                    confirmButtonText: "Evet, Sil!",
                                    cancelButtonText: "İptal"
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        document.getElementById("deleteFormEvent" + id).submit();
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

<?php echo $__env->make('admin.layouts.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\balikesir-baro\resources\views/admin/events/index.blade.php ENDPATH**/ ?>