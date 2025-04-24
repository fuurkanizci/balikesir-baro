@extends('admin.layouts.layout')
@section('content')
    <form id="productsEditForm" class="container reservation-form d-flex flex-column justify-content-center" method="POST">
        @csrf
        @method('PUT') <!-- Laravel'de güncelleme işlemleri için gerekli -->

        <div class="">
            <div class="form-group mb-4">
                <label for="inputFullName">Adı</label>
                <input type="text" class="form-control" name="title" id="inputFullName" value="{{ $product->title }}">
            </div>
            <div class="form-group mb-4">
                <label for="inputFullName">Açıklaması</label>
                <input type="text" class="form-control" name="description" id="inputFullName"
                    value="{{ $product->description }}">
            </div>
            <div class="form-group mb-4">
                <label for="text">Fiyatı</label>
                <input type="number" class="form-control" name="price" id="inputEmail" value="{{ $product->price }}">
            </div>
            <div class="form-group mb-4">
                <label for="category_id">Kategori</label>
                <select class="form-control" name="category_id" id="category_id">
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>


            <div class="col-sm-12 col-md-12">
                <div class="mb-3">
                    @include('admin.includes._dropzone-single', [
                        'title' => '',
                        'count' => '-1',
                        'type' => 'logo',
                        'mimes' => ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'],
                    ])
                    @if (!empty($product->getMedia('logo')) && count($product->getMedia('logo')) > 0)
                        <div class="form-group mb-3">
                            <div class="row">
                                <div class="col-sm-12 col-md-3 col-lg-2">
                                    <div class="gallery-image mb-3">
                                        <img src="{{ $product->getFirstMediaUrl('logo') }}" alt="Logo">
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
            let $productsEditForm = $("form#productsEditForm");

            $productsEditForm.on("submit", function(e) {
                e.preventDefault();

                // Buton disable et
                $productsEditForm.find("button[type=submit]").attr("disabled", "disabled");

                $.ajax({
                    url: '{{ route('admin.products.update', ['product' => $product->id]) }}',
                    method: 'POST',
                    data: $productsEditForm.serialize(),
                    success: function() {
                        Swal.fire({
                            title: "Başarılı!",
                            text: "Ürün başarıyla güncellendi.",
                            icon: "success",
                            timer: 2000,
                            confirmButtonText: 'Tamam'

                        }).then(() => {
                            window.location =
                                "{{ route('admin.products.index') }}"; // Başarı sonrası yönlendirme
                        });
                    },
                    error: function(e) {
                        $productsEditForm.find("button[type=submit]").removeAttr("disabled");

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
