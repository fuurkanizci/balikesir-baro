@extends('admin.layouts.layout')
@section('content')
    <!-- Ekleme butonu (sağ üst köşe) -->
    <div class="text-right mb-3">
        <a href="{{ route('admin.banners.create') }}" class="btn btn-success">Yeni Ekle</a>
    </div>

    <table class="table table-striped container">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Başlık</th>
                <th scope="col">Altyazı</th>
                <th scope="col">Düzenleme</th>
                <th scope="col">Silme</th>
            </tr>
        </thead>
        <tbody>

            @foreach ($banners as $key => $banner)
                <tr>
                    <td>#</td>
                    <td>{{ $banner->title }}</td>
                    <td>{{ $banner->sub_title }}</td>
                    <td><a href="{{ route('admin.banners.edit', $banner->id) }}" class="btn btn-primary btn-sm">Düzenle</a>
                    </td>
                    <td>
                        <!-- Silme işlemi için form -->
                        <form action="{{ route('admin.banners.destroy', $banner->id) }}" method="POST"
                            id="deleteFormBanner">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn btn-danger btn-sm"
                                onclick="confirmDeleteBanner()">Sil</button>
                        </form>

                        <script>
                            function confirmDeleteBanner() {
                                Swal.fire({
                                    title: "Bu bannerı silmek istediğinizden emin misiniz?",
                                    icon: "warning",
                                    text: "Bu işlem geri alınamaz.",
                                    showCancelButton: true,
                                    confirmButtonColor: "#d33",
                                    cancelButtonColor: "#3085d6",
                                    confirmButtonText: "Evet, Sil!",
                                    cancelButtonText: "İptal"
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        document.getElementById("deleteFormBanner").submit();
                                    }
                                });
                            }
                        </script>

                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
