<?php $__env->startSection('content'); ?>
    <form id="featuresEditForm" class="container reservation-form d-flex flex-column justify-content-center " method="POST">
        <div class="">
            <div class="form-group mb-4">
                <label for="inputFullName">Başlık</label>
                <input type="text" class="form-control" name="title" id="inputFullName" value="<?php echo e($feature->title); ?>">
            </div>
            <div class="form-group mb-4">
                <label for="text">Alt Başlık</label>
                <input type="text" class="form-control" name="description" id="inputEmail"
                    value="<?php echo e($feature->description); ?>">
            </div>

            <div class="col-sm-12 col-md-12">
                <div class="mb-3">
                    <?php echo $__env->make('admin.includes._dropzone-single', [
                        'title' => '',
                        'count' => '-1',
                        'type' => 'logo',
                        'mimes' => ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'],
                    ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    <?php if(!empty($feature->getMedia('logo')) && count($feature->getMedia('logo')) > 0): ?>
                        <div class="form-group mb-3">
                            <div class="row">
                                <div class="col-sm-12 col-md-3 col-lg-2">
                                    <div class="gallery-image mb-3">
                                        <img src="<?php echo e($feature->getFirstMediaUrl('logo')); ?>" alt="Logo">
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="text-center mt-4 ">
                <button name="submit" type="submit" class="btn btn-success">Kaydet</button>
            </div>
        </div>
    </form>


    <script>
        window.addEventListener('DOMContentLoaded', () => {
            let $featuresEditForm = $("form#featuresEditForm");
            $featuresEditForm.on("submit", function(e) {
                e.preventDefault();
                $featuresEditForm.find("button[type=submit]").attr("disabled", "disabled");

                $.ajax({
                    url: '<?php echo e(route('admin.features.update', ['feature' => $feature->id])); ?>', // Update route
                    method: 'PUT', // PUT request for update
                    data: $featuresEditForm.serialize(),
                    success: function(response) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Başarılı!',
                            text: 'Öne çıkan paylaşım başarıyla güncellendi.',
                            confirmButtonColor: '#3085d6',
                            confirmButtonText: 'Tamam'
                        }).then(() => {
                            window.location =
                            "<?php echo e(route('admin.features.index')); ?>"; // Başarıyla yönlendir
                        });
                    },
                    error: function(xhr) {
                        $featuresEditForm.find("button[type=submit]").removeAttr("disabled");

                        let errorMessage = "Bir hata oluştu. Lütfen tekrar deneyin.";
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }

                        Swal.fire({
                            icon: 'error',
                            title: 'Hata!',
                            text: errorMessage,
                            confirmButtonColor: '#d33',
                            confirmButtonText: 'Tamam'
                        });
                    }
                });
            });
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\balikesir-baro\resources\views/admin/features/edit.blade.php ENDPATH**/ ?>