@extends('admin.layouts.layout')
@section('content')
    <form id="socialMediasEditForm" class="container reservation-form d-flex flex-column justify-content-center"
        method="POST">
        @csrf
        @method('PUT') <!-- Laravel'de güncelleme işlemleri için gerekli -->

        <div class="">
            <div class="form-group mb-4">
                <label for="inputFullName">Adı</label>
                <input type="text" class="form-control" name="name" id="name" value="{{ $socialMedia->name }}">
            </div>
            <div class="form-group mb-4">
                <label for="url">Link Uzantısı</label>
                <input type="url" class="form-control" name="url" id="url" value="{{ $socialMedia->url }}">
            </div>
            <div class="form-group mb-4">
                <label for="icon">İkon Sınıfı (Font Awesome)</label>
                <input type="text" name="icon" id="icon" class="form-control"
                    value="{{ old('icon', $socialMedia->icon ?? '') }}">
                <small>Font Awesome ikonlarını kullanabilirsiniz. <a href="https://fontawesome.com/icons"
                        target="_blank">İkonları görüntüle</a></small>

            </div>
            <div class="text-center mt-4 ">
                <button name="submit" type="submit" class="btn btn-success">Kaydet</button>
            </div>
        </div>
    </form>


    <script>
        window.addEventListener('DOMContentLoaded', () => {
            let $socialMediasEditForm = $("form#socialMediasEditForm");

            $socialMediasEditForm.on("submit", function(e) {
                e.preventDefault();

                // Buton disable et
                $socialMediasEditForm.find("button[type=submit]").attr("disabled", "disabled");

                $.ajax({
                    url: '{{ route('admin.socialMedias.update', ['socialMedia' => $socialMedia->id]) }}',
                    method: 'POST',
                    data: $socialMediasEditForm.serialize(),
                    success: function() {
                        Swal.fire({
                            title: "Başarılı!",
                            text: "Ürün başarıyla güncellendi.",
                            icon: "success",
                            timer: 2000,
                            confirmButtonText: 'Tamam'

                        }).then(() => {
                            window.location =
                                "{{ route('admin.socialMedias.index') }}"; // Başarı sonrası yönlendirme
                        });
                    },
                    error: function(e) {
                        $socialMediasEditForm.find("button[type=submit]").removeAttr(
                            "disabled");

                        Swal.fire({
                            title: "Hata!",
                            text: "Ürün güncellenirken bir hata oluştu: " + e
                                .responseJSON.message,
                            icon: "error",
                            confirmButtonText: "Tamam"
                        });
                    }
                });
            });
        });
    </script>
@endsection
