<?php $__env->startSection('content'); ?>
    <form id="eventEditForm" class="container reservation-form d-flex flex-column justify-content-center" method="POST"
        action="<?php echo e(route('admin.events.update', $event->id)); ?>">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>
        <div class="">
            <div class="form-group mb-4">
                <label for="title">Başlık</label>
                <input type="text" class="form-control" name="title" id="title"
                    value="<?php echo e(old('title', $event->title)); ?>" required>
            </div>

            <div class="form-group mb-4">
                <label for="date">Tarih</label>
                <input type="date" class="form-control" name="date" id="date"
                    value="<?php echo e(old('date', $event->date)); ?>" required>
            </div>

            <div class="form-group mb-4">
                <label for="start_time">Başlangıç Zamanı</label>
                <input type="time" class="form-control" name="start_time" id="start_time"
                    value="<?php echo e(date('H:i', strtotime($event->start_time))); ?>" required>
            </div>

            <div class="form-group mb-4">
                <label for="end_time">Bitiş Zamanı</label>
                <input type="time" class="form-control" name="end_time" id="end_time"
                    value="<?php echo e(old('end_time', $event->end_time)); ?>" required>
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
            // Time inputlarındaki saniyeleri kaldırmak için
            const timeInputs = document.querySelectorAll('input[type="time"]');

            timeInputs.forEach(input => {
                input.addEventListener('input', function() {
                    // Kullanıcı zaman seçtiğinde saniyeleri kaldır
                    let value = input.value;
                    let timeParts = value.split(':'); // Saat ve dakikayı ayır
                    if (timeParts.length > 1) {
                        // Eğer saniyeler varsa, saniyeyi kes
                        input.value = `${timeParts[0]}:${timeParts[1]}`;
                    }
                });
            });

            // Etkinlik düzenleme formu için AJAX işlemi
            let $eventEditForm = $("form#eventEditForm");
            $eventEditForm.on("submit", function(e) {
                e.preventDefault();

                // Butonu disabled yap
                $eventEditForm.find("button[type=submit]").attr("disabled", "disabled");

                // Ajax isteğini başlat
                $.ajax({
                    url: '<?php echo e(route('admin.events.update', $event->id)); ?>', // Etkinliği güncellemek için doğru route
                    method: 'POST',
                    data: $eventEditForm.serialize(), // Form verisini gönder
                    success: function(response) {
                        Swal.fire({
                            title: 'Başarılı!',
                            text: 'Etkinlik başarıyla güncellendi.',
                            icon: 'success',
                            confirmButtonText: 'Tamam'
                        }).then(() => {
                            window.location =
                            "<?php echo e(route('admin.events.index')); ?>"; // Başarıyla güncelledikten sonra yönlendir
                        });
                    },
                    error: function(e) {
                        // Hata durumunda butonu aktif yap
                        $eventEditForm.find("button[type=submit]").removeAttr("disabled");

                        // SweetAlert ile hata mesajını göster
                        Swal.fire({
                            title: 'Hata!',
                            text: 'Bir hata oluştu, lütfen tekrar deneyin.',
                            icon: 'error',
                            confirmButtonText: 'Tamam'
                        });
                    }
                });
            });
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/balikesir-baro/resources/views/admin/events/edit.blade.php ENDPATH**/ ?>