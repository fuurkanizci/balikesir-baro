<div class="form-group mb-3">
    <label for="file" class="font-weight-bold"><?php echo e($title ?? 'Görsel'); ?></label>
    <div class="needsclick dropzone dropzone-single" id="file-dropzone<?php echo e($count ?? ''); ?>"></div>
</div>
<?php $__env->startPush('js-stack'); ?>
    <script>
        window.addEventListener('DOMContentLoaded', function () {
            setTimeout(function () {
                let uploadedDocumentMap = {};
                new Dropzone("#file-dropzone<?php echo e($count ?? ''); ?>", {
                    url: '<?php echo e(route('admin.media.store')); ?>',
                    maxFilesize: 500,
                    maxFiles: 1,
                    acceptedFiles: <?php echo isset($mimes) ? '"'.implode(",",$mimes).'"' : 'null'; ?>,
                    addRemoveLinks: true,
                    chunking: true,
                    parallelChunkUploads: true,
                    retryChunks: true,
                    chunkSize: 1000000,
                    headers: {
                        'X-CSRF-TOKEN': "<?php echo e(csrf_token()); ?>"
                    },
                    init: function () {
                        this.on("addedfile", function (file) {
                            if (this.files.length === 2) {
                                this.removeFile(this.files[0]);
                                if (this.files.length > 1) {
                                    this.files = this.files.slice(1, 2);
                                }
                            }
                        });
                    },
                    error: function (file, response) {
                        file.previewElement.remove();

                        $("#file-dropzone<?php echo e($count ?? ''); ?>").parents('form').find('[name="<?php echo e($type ?? 'file'); ?>[0][title]"]').remove();
                        $("#file-dropzone<?php echo e($count ?? ''); ?>").parents('form').find('[name="<?php echo e($type ?? 'file'); ?>[0][filename]"]').remove();
                        ajaxDefaultErrorCallback({responseJSON: response??'Error'})
                    },
                    success: function (file, response) {
                        let inputEl = document.createElement('input');
                        inputEl.setAttribute('type', 'hidden');
                        inputEl.setAttribute('name', '<?php echo e($type ?? 'file'); ?>[0][filename]');
                        inputEl.setAttribute('value', response.name);

                        let inputElTitle = document.createElement('input');
                        inputElTitle.setAttribute('type', 'hidden');
                        inputElTitle.setAttribute('name', '<?php echo e($type ?? 'file'); ?>[0][title]');
                        inputElTitle.setAttribute('value', file.name);

                        $("#file-dropzone<?php echo e($count ?? ''); ?>").parents('form')[0].append(inputEl);
                        $("#file-dropzone<?php echo e($count ?? ''); ?>").parents('form')[0].append(inputElTitle);
                        uploadedDocumentMap[file.upload.uuid] = response.name;
                    },
                    removedfile: function (file) {
                        file.previewElement.remove();

                        $("#file-dropzone<?php echo e($count ?? ''); ?>").parents('form').find('[name="<?php echo e($type ?? 'file'); ?>[0][title]"]').remove();
                        $("#file-dropzone<?php echo e($count ?? ''); ?>").parents('form').find('[name="<?php echo e($type ?? 'file'); ?>[0][filename]"]').remove();
                    },
                    addedfiles: function () {
                        dropzoneAddedFilesEventHandler()
                    },
                    queuecomplete: function () {
                        dropzoneQueueCompleteEventHandler()
                    }
                });
            });
        });
    </script>
<?php $__env->stopPush(); ?>
<?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/balikesir-baro/resources/views/admin/includes/_dropzone-single.blade.php ENDPATH**/ ?>