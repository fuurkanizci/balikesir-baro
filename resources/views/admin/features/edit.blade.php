@extends('admin.layouts.layout')
@section('content')
    <form id="featuresEditForm" class="container reservation-form d-flex flex-column justify-content-center " method="POST">
        <div class="">
            <div class="form-group mb-4">
                <label for="inputFullName">Başlık</label>
                <input type="text" class="form-control" name="title" id="inputFullName" value="{{ $feature->title }}">
            </div>
            <div class="form-group mb-4">
                <label for="text">Alt Başlık</label>
                <input type="text" class="form-control" name="description" id="inputEmail"
                    value="{{ $feature->description }}">
            </div>

            <div class="col-sm-12 col-md-12">
                <div class="mb-3">
                    @include('admin.includes._dropzone-single', [
                        'title' => '',
                        'count' => '-1',
                        'type' => 'logo',
                        'mimes' => ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'],
                    ])
                    @if (!empty($feature->getMedia('logo')) && count($feature->getMedia('logo')) > 0)
                        <div class="form-group mb-3">
                            <div class="row">
                                <div class="col-sm-12 col-md-3 col-lg-2">
                                    <div class="gallery-image mb-3">
                                        <img src="{{ $feature->getFirstMediaUrl('logo') }}" alt="Logo">
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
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
                    url: '{{ route('admin.features.update', ['feature' => $feature->id]) }}', // Update route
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
                            "{{ route('admin.features.index') }}"; // Başarıyla yönlendir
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
@endsection
