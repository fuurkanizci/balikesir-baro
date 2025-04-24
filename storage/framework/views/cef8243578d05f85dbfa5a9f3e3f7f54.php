    

    <?php $__env->startSection('content'); ?>
        <form id="todaysSpecialsCreateForm" class="container reservation-form d-flex flex-column justify-content-center " method="POST">
            <div class="">
                <div class="form-group mb-4">
                    <label for="inputFullName">Yemek Adı</label>
                    <input type="text" class="form-control" name="food_name">
                </div>
                <div class="form-group mb-4">
                    <label id="price">Fiyat</label>
                    <input type="number" class="form-control" name="price" id="price"
                    >
                </div>

                <div class="col-sm-12 col-md-12">
                    <div class="mb-3">
                        <?php echo $__env->make('admin.includes._dropzone-single', ['title' => '', 'count' => '-1', 'type' => 'logo', 'mimes' => ['image/jpeg', 'image/jpg', 'image/png', 'image/webp']], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    </div>
                </div>
                <div class="text-center mt-4 ">
                    <button name="submit" type="submit" class="btn btn-success">Kaydet</button>
                </div>
            </div>
        </form>

        <script>
            window.addEventListener('DOMContentLoaded', () => {
                let $todaysSpecialsCreateForm = $("form#todaysSpecialsCreateForm");

                // Form submit işlemine dinleyici ekle
                $todaysSpecialsCreateForm.on("submit", function (e) {
                    e.preventDefault();

                    // Submit butonunu disable yap
                    $todaysSpecialsCreateForm.find("button[type=submit]").attr("disabled", "disabled");

                    // Ajax isteğini başlat
                    $.ajax({
                        url: '<?php echo e(route('admin.todaysSpecials.store')); ?>',  // Yeni banner eklemek için doğru route
                        method: 'POST',  // POST isteği kullanılır
                        data: $todaysSpecialsCreateForm.serialize(),  // Form verisini gönder
                        success: function (response) {
                            // Başarılı işlem sonrası SweetAlert göster
                            Swal.fire({
                                icon: 'success',
                                title: 'Başarılı!',
                                text: 'Bugünün özel yemeği başarıyla eklendi.',
                                confirmButtonColor: '#3085d6',
                                confirmButtonText: 'Tamam'
                            }).then(() => {
                                window.location = "<?php echo e(route('admin.todaysSpecials.index')); ?>";  // Başarıyla yönlendir
                            });
                        },
                        error: function (e) {
                            // Hata durumunda butonu aktif yap
                            $todaysSpecialsCreateForm.find("button[type=submit]").removeAttr("disabled");

                            // Hata mesajı göster
                            Swal.fire({
                                icon: 'error',
                                title: 'Bir Hata Oluştu!',
                                text: 'Bugünün özel yemeği eklenirken bir sorun oluştu. Lütfen tekrar deneyin.',
                                confirmButtonColor: '#d33',
                                confirmButtonText: 'Tamam'
                            });

                            // Eğer hata detayları varsa, detayları göster
                            if (e.responseJSON && e.responseJSON.message) {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Hata Detayları',
                                    text: e.responseJSON.message,
                                    confirmButtonColor: '#d33',
                                    confirmButtonText: 'Tamam'
                                });
                            }

                            // Ajax hata callback fonksiyonunu çağır
                            ajaxDefaultErrorCallback(e);
                        }
                    });
                });
            });
        </script>

    <?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\balikesir-baro\resources\views/admin/todaysSpecials/create.blade.php ENDPATH**/ ?>