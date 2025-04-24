
import './bootstrap.js';
import '../scss/app.scss';
import Swal from 'sweetalert2'
import.meta.glob([
    '../images/**'
])
window.Swal = Swal;
window.Swal.mixin({
    focusCancel: false,
    focusConfirm: false,
    focusDeny: false
})
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
    },
    beforeSend: function () {
    },
    complete: function () {
    },
    error: window.ajaxDefaultErrorCallback
});
window.dropzoneAddedFilesEventHandler = function () {
    document.querySelector('form button[type="submit"]').setAttribute('disabled', 'disabled');
}
window.dropzoneQueueCompleteEventHandler = function () {
    document.querySelector('form button[type="submit"]').removeAttribute('disabled');
}
