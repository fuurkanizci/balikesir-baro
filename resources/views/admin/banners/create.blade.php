@extends('admin.layouts.layout')

@section('content')
    <form id="bannersCreateForm" action="{{ route('admin.banners.store') }}" method="POST">
        <div class="form-group">
            <label for="title">Başlık</label>
            <input type="text" name="title" id="title" class="form-control" value="{{ old('title') }}" required>
        </div>

        <div class="form-group">
            <label for="sub_title">Alt Başlık</label>
            <input type="text" name="sub_title" id="sub_title" class="form-control" value="{{ old('sub_title') }}"
                required>
        </div>
        <div class="col-sm-12 col-md-12">
            <div class="mb-3">
                @include('admin.includes._dropzone-single', [
                    'title' => '',
                    'count' => '-1',
                    'type' => 'logo',
                    'mimes' => ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'],
                ])
            </div>
        </div>
        <div class="text-center mt-4 ">
            <button type="submit" class="btn btn-success">Ekle</button>
        </div>
    </form>

    <script>
        window.addEventListener('DOMContentLoaded', () => {
            let $bannersCreateForm = $("form#bannersCreateForm");
            $bannersCreateForm.on("submit", function(e) {
                e.preventDefault();

                // Butonu disabled yap
                $bannersCreateForm.find("button[type=submit]").attr("disabled", "disabled");

                // Ajax isteğini başlat
                $.ajax({
                    url: '{{ route('admin.banners.store') }}', // Yeni banner eklemek için doğru route
                    method: 'POST', // POST isteği kullanılır
                    data: $bannersCreateForm.serialize(), // Form verisini gönder
                    success: function(response) {
                        // Başarılı işlem sonrası SweetAlert göster
                        Swal.fire({
                            icon: 'success',
                            title: 'Başarılı!',
                            text: 'Banner başarıyla oluşturuldu.',
                            confirmButtonColor: '#3085d6',
                            confirmButtonText: 'Tamam'
                        }).then(() => {
                            window.location =
                            "{{ route('admin.banners.index') }}"; // Başarıyla yönlendir
                        });
                    },
                    error: function(e) {
                        // Hata durumunda butonu aktif yap
                        $bannersCreateForm.find("button[type=submit]").removeAttr("disabled");

                        // Genel hata mesajı
                        Swal.fire({
                            icon: 'error',
                            title: 'Bir Hata Oluştu!',
                            text: 'Banner eklerken bir sorun oluştu. Lütfen tekrar deneyin.',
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
@endsection
