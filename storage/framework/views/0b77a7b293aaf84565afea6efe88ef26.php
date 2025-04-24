<?php $__env->startSection('content'); ?>
    <form id="companyDataCreateForm" class="container reservation-form d-flex flex-column justify-content-center "
        method="POST">
        <div class="">
            <div class="form-group mb-4">
                <label for="content">Metin</label>
                <input type="text" class="form-control" name="content" id="content">
            </div>
            <div class="form-group mb-4">
                <label for="number">Sayı</label>
                <input type="number" class="form-control" name="number" id="number">
            </div>

            <div class="col-sm-12 col-md-12">
                <p class="fs-3">BU ALAN HEADER/FOOTER/LOGİNDE Kİ SAYFA LOGOSUNU EKLER</p>

                <div class="mb-3">
                    <?php echo $__env->make('admin.includes._dropzone-single', [
                        'title' => '',
                        'count' => '-1',
                        'type' => 'logo',
                        'mimes' => ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'],
                    ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </div>
            </div>
            <div class="text-center mt-4 ">
                <button name="submit" type="submit" class="btn btn-success">Kaydet</button>
            </div>
        </div>
    </form>

    <script>
        window.addEventListener('DOMContentLoaded', () => {
            let $companyDataCreateForm = $("form#companyDataCreateForm");
            $companyDataCreateForm.on("submit", function(e) {
                e.preventDefault();

                // Butonu disabled yap
                $companyDataCreateForm.find("button[type=submit]").attr("disabled", "disabled");

                // Ajax isteğini başlat
                $.ajax({
                    url: '<?php echo e(route('admin.companyDatas.store')); ?>', // Yeni banner eklemek için doğru route
                    method: 'POST', // POST isteği kullanılır
                    data: $companyDataCreateForm.serialize(), // Form verisini gönder
                    success: function(response) {
                        Swal.fire({
                            title: 'Başarılı!',
                            text: 'Öne çıkan başarıyla eklendi.',
                            icon: 'success',
                            confirmButtonText: 'Tamam'
                        }).then(() => {
                            window.location =
                                "<?php echo e(route('admin.companyDatas.index')); ?>"; // Başarıyla ekledikten sonra yönlendir
                        });
                    },
                    error: function(e) {
                        // Hata durumunda butonu aktif yap
                        $companyDataCreateForm.find("button[type=submit]").removeAttr(
                            "disabled");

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

<?php echo $__env->make('admin.layouts.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/balikesir-baro/resources/views/admin/companyDatas/create.blade.php ENDPATH**/ ?>