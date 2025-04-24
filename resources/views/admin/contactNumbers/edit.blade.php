@extends("admin.layouts.layout")
@section('content')
    <form id="contactNumbersEditForm" class="container reservation-form d-flex flex-column justify-content-center" method="POST">
        @csrf
        @method('PUT')
        <div class="">
            <div class="form-group mb-4">
                <label for="inputFullName">Başlık</label>
                <input type="text" class="form-control" name="title" id="inputFullName" value="{{$contactNumber->title}}">
            </div>
            <div class="form-group mb-4">
                <label for="text">Alt Başlık</label>
                <input type="text" class="form-control" name="sub_title" id="inputEmail" value="{{$contactNumber->sub_title}}">
            </div>
            <div class="form-group mb-4">
                <label for="number">İletişim Numarası</label>
                <input type="text"  id="number" class="form-control"  name="number" value="{{ $contactNumber->number }}">
            </div>

            <div class="text-center mt-4 ">
                <button name="submit" type="submit" class="btn btn-success">Kaydet</button></div>
        </div>
    </form>
    <script>
        window.addEventListener('DOMContentLoaded', () => {
            let $contactNumbersEditForm = $("form#contactNumbersEditForm");

            $contactNumbersEditForm.on("submit", function (e) {
                e.preventDefault();
                $contactNumbersEditForm.find("button[type=submit]").attr("disabled", "disabled");

                $.ajax({
                    url: '{{ route('admin.contactNumbers.update', ['contactNumber' => $contactNumber->id]) }}',
                    method: 'POST',
                    data: $contactNumbersEditForm.serialize(),
                    success: function (response) {
                        // Başarı durumunda SweetAlert göster
                        Swal.fire({
                            icon: 'success',
                            title: 'Başarılı!',
                            text: 'Veriler başarıyla güncellendi.',
                            confirmButtonColor: '#3085d6',
                            confirmButtonText: 'Tamam'
                        }).then(() => {
                            window.location = "{{ route('admin.contactNumbers.index') }}"; // Başarıyla yönlendir
                        });
                    },
                    error: function (e) {
                        $contactNumbersEditForm.find("button[type=submit]").removeAttr("disabled");

                        // Hata durumunda SweetAlert göster
                        Swal.fire({
                            icon: 'error',
                            title: 'Bir Hata Oluştu!',
                            text: 'İşlem sırasında bir hata meydana geldi. Lütfen tekrar deneyin.',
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
