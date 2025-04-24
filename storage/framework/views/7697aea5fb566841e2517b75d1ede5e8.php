<?php $__env->startSection('content'); ?>
    <form id="todaysSpecialsEditForm" class="container reservation-form d-flex flex-column justify-content-center"
        method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="form-group mb-4">
            <label for="inputFullName">Yemek Adı</label>
            <input type="text" class="form-control" name="food_name" id="inputFullName"
                value="<?php echo e($todaysSpecial->food_name); ?>" required>
        </div>

        <div class="form-group mb-4">
            <label for="price">Fiyat</label>
            <input type="number" class="form-control" name="price" id="price" value="<?php echo e($todaysSpecial->price); ?>"
                required>
        </div>

        <div class="col-sm-12 col-md-12">
            <div class="mb-3">
                <?php echo $__env->make('admin.includes._dropzone-single', [
                    'title' => '',
                    'count' => '-1',
                    'type' => 'logo',
                    'mimes' => ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'],
                ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <?php if(!empty($todaysSpecial->getMedia('logo')) && count($todaysSpecial->getMedia('logo')) > 0): ?>
                    <div class="form-group mb-3">
                        <div class="row">
                            <div class="col-sm-12 col-md-3 col-lg-2">
                                <div class="gallery-image mb-3">
                                    <img src="<?php echo e($todaysSpecial->getFirstMediaUrl('logo')); ?>" alt="Logo">
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="text-center mt-4">
            <button name="submit" type="submit" class="btn btn-success">Kaydet</button>
        </div>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.getElementById("todaysSpecialsEditForm");

            form.addEventListener("submit", async function(e) {
                e.preventDefault();

                let formData = new FormData(this);
                let submitButton = form.querySelector("button[type=submit]");
                submitButton.disabled = true;

                try {
                    let response = await fetch(
                        "<?php echo e(route('admin.todaysSpecials.update', ['todaysSpecial' => $todaysSpecial->id])); ?>", {
                            method: "POST",
                            body: formData,
                            headers: {
                                "X-Requested-With": "XMLHttpRequest",
                                "X-CSRF-TOKEN": "<?php echo e(csrf_token()); ?>"
                            }
                        });

                    let result = await response.json();

                    if (response.ok) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Başarılı!',
                            text: 'Özel teklif başarıyla güncellendi.',
                            confirmButtonColor: '#3085d6',
                            confirmButtonText: 'Tamam'
                        }).then(() => {
                            window.location.href = "<?php echo e(route('admin.todaysSpecials.index')); ?>";
                        });
                    } else {
                        throw result;
                    }
                } catch (error) {
                    let errorMessage = error.message ||
                        'Özel teklif güncellenirken bir hata oluştu. Lütfen tekrar deneyin.';

                    Swal.fire({
                        icon: 'error',
                        title: 'Hata!',
                        text: errorMessage,
                        confirmButtonColor: '#d33',
                        confirmButtonText: 'Tamam'
                    });

                    console.error("Hata Detayı:", error);
                } finally {
                    submitButton.disabled = false;
                }
            });
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\balikesir-baro\resources\views/admin/todaysSpecials/edit.blade.php ENDPATH**/ ?>