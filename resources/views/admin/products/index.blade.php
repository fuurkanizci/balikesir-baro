@extends('admin.layouts.layout')
@section('content')
    <!-- Ekleme butonu (sağ üst köşe) -->
    <div class="text-right mb-3">
        <a href="{{ route('admin.products.create') }}" class="btn btn-success">Yeni Ekle</a>
    </div>

    <table class="table table-striped container">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Adı</th>
                <th scope="col">Açıklaması</th>
                <th scope="col">Kategorisi</th>
                <th scope="col">Fiyatı</th>
                <th scope="col">Düzenleme</th>
                <th scope="col">Silme</th>
            </tr>
        </thead>
        <tbody>

            @foreach ($products as $key => $product)
                <tr>
                    <td>#</td>
                    <td>{{ $product->title }}</td>
                    <td>{{ $product->description }}</td>
                    <td>{{ $product->category->name }}</td>
                    <td>{{ $product->price }}</td>
                    <td><a href="{{ route('admin.products.edit', $product->id) }}"
                            class="btn btn-primary btn-sm">Düzenle</a></td>
                    <td>
                        <!-- Silme işlemi için form -->
                        <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST"
                            onsubmit="return confirm('Bu paylaşımı silmek istediğinizden emin misiniz?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Sil</button>
                        </form>
                        <script>
                            window.addEventListener('DOMContentLoaded', () => {
                                let $deleteForm = $("form[action='{{ route('admin.products.destroy', $product->id) }}']");

                                $deleteForm.on("submit", function(e) {
                                    e.preventDefault();

                                    Swal.fire({
                                        title: "Bu paylaşımı silmek istediğinizden emin misiniz?",
                                        text: "Silme işlemi geri alınamaz!",
                                        icon: "warning",
                                        showCancelButton: true,
                                        confirmButtonColor: "#d33",
                                        cancelButtonColor: "#28a745",
                                        confirmButtonText: "Evet, sil!",
                                        cancelButtonText: "İptal"
                                    }).then((result) => {
                                        if (result.isConfirmed) {
                                            $deleteForm.off("submit").submit(); // Onaylanınca formu gönder
                                        }
                                    });
                                });
                            });
                        </script>

                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
