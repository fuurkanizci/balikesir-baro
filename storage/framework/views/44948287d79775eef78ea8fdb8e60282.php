<?php $__env->startSection('content'); ?>
    <section class="login">
        <div class="login-wrapper">
            <div class="login-form">
                <form class="form" id="loginForm" enctype="multipart/form-data" method="POST">
                    <div class="mb-3 d-flex align-items-center justify-content-center">
                        <div class="col-12 col-md-4 text-center order-1 order-md-2">





                            <a class="navbar-brand logo-stngs" href="<?php echo e(route('admin.dashboard')); ?>">
                                <h4 class="mt-4">BALIKESİR BARO</h4>
                                <h6 style="font-size: 12px;">RESTORANT VE KAFE</h6>
                            </a>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Email Adresi</label>
                        <input type="email" class="form-control" id="exampleInputEmail1" name="email"
                            aria-describedby="emailHelp">
                    </div>
                    <div class="mb-4">
                        <label for="exampleInputPassword1" class="form-label">Şifre</label>
                        <input type="password" class="form-control" id="exampleInputPassword1" name="password">
                    </div>

                    <button type="submit" class="btn btn-primary">Giriş Yap</button>
                </form>
            </div>
        </div>
    </section>
    <?php $__env->startPush('js-stack'); ?>
        <script>
            window.addEventListener('DOMContentLoaded', () => {
                let $form = $("form#loginForm");

                $form.on("submit", function(e) {
                    e.preventDefault();

                    let formData = new FormData($form[0]);
                    $form.find("button[type=submit]").attr("disabled", "disabled");

                    $.ajax({
                        url: '<?php echo e(route('admin.auth')); ?>',
                        method: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Başarılı!',
                                text: response.message,
                                showConfirmButton: false,
                                timer: 2000
                            }).then(() => {
                                window.location = "<?php echo e(route('admin.dashboard')); ?>";
                            });
                        },
                        error: function(xhr) {
                            $form.find("button[type=submit]").removeAttr("disabled");

                            if (xhr.status === 422) { // Laravel validation error
                                let errors = xhr.responseJSON.errors;
                                let errorMessage = "";

                                for (let field in errors) {
                                    errorMessage += errors[field][0] + "<br>";
                                }

                                Swal.fire({
                                    icon: 'error',
                                    title: 'Hata!',
                                    html: errorMessage
                                });

                            } else if (xhr.status === 401) { // Email veya şifre hatalı
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Hatalı Giriş!',
                                    text: xhr.responseJSON.error // Spesifik hatayı göster
                                });

                            } else { // Other errors
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Bilinmeyen Bir Hata!',
                                    text: 'Lütfen tekrar deneyin.'
                                });
                            }
                        }
                    });
                });
            });
        </script>
    <?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.auth', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/balikesir-baro/resources/views/admin/auth/login.blade.php ENDPATH**/ ?>