<?php $__env->startSection('content'); ?>
    <form id="socialMediasCreateForm" class="container reservation-form d-flex flex-column justify-content-center"> <!-- action ekledik -->

        <div class="">
            <div class="form-group mb-4">
                <label for="name">Ad</label>
                <input type="text" class="form-control" name="name" id="name" required>
            </div>
            <div class="form-group mb-4">
                <label for="url">Link Uzantısı</label>
                <input type="url" class="form-control" name="url" id="url" required>
            </div>

            <div class="form-group mb-4">
                <label for="icon">İkon Sınıfı (Font <Aw></Aw>esome)</label>
                <input type="text" name="icon" id="icon" class="form-control">
                <small>Font Awesome ikonlarını kullanabilirsiniz. <a href="https://fontawesome.com/icons"
                                                                     target="_blank">İkonları görüntüle</a></small>
            </div>

            <div class="text-center mt-4">
                <button  type="submit" class="btn btn-success">Kaydet</button>
            </div>
        </div>
    </form>
<?php $__env->startPush('js-stack'); ?>
    <script>
        window.addEventListener('DOMContentLoaded', () => {

            $(document).ready(function() {
            let $form = $("#socialMediasCreateForm");

            $form.on("submit", function(e) {
                e.preventDefault();

                let $submitButton = $form.find("button[type=submit]");
                $submitButton.attr("disabled", "disabled");

                $.ajax({
                    url: '<?php echo e(route('admin.socialMedias.store')); ?>',
                    method: 'POST',
                    data: $form.serialize(),
                    success: function(response) {
                        Swal.fire({
                            title: "Başarılı!",
                            text: response.message,
                            icon: "success",
                            confirmButtonText: 'Tamam',
                            timer: 2000
                        }).then(() => {
                            window.location.href = "<?php echo e(route('admin.socialMedias.index')); ?>";
                        });
                    },
                    error: function(xhr) {
                        let errorMessage = xhr.responseJSON?.message || "Bir hata oluştu!";

                        Swal.fire({
                            title: "Hata!",
                            text: errorMessage,
                            icon: "error",
                            confirmButtonText: "Tamam"
                        });

                        $submitButton.removeAttr("disabled");
                    }
                });
            });
        });
        });
    </script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/balikesir-baro/resources/views/admin/socialMedias/create.blade.php ENDPATH**/ ?>