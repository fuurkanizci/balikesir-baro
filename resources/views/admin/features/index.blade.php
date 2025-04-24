@extends('admin.layouts.layout')
@section('content')
    <!-- Ekleme butonu (sağ üst köşe) -->
    <div class="text-right mb-3">
        <a href="{{ route('admin.features.create') }}" class="btn btn-success">Yeni Ekle</a>
    </div>

    <table class="table table-striped container">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Başlık</th>
                <th scope="col">Açıklama</th>
                <th scope="col">Düzenleme</th>
                <th scope="col">Silme</th>
            </tr>
        </thead>
        <tbody>

            @foreach ($features as $key => $feature)
                <tr>
                    <td>#</td>
                    <td>{{ $feature->title }}</td>
                    <td>{{ $feature->description }}</td>
                    <td><a href="{{ route('admin.features.edit', $feature->id) }}" class="btn btn-primary btn-sm">Düzenle</a>
                    </td>
                    <td>
                        <!-- Silme işlemi için form -->
                        <form action="{{ route('admin.features.destroy', $feature->id) }}" method="POST"
                            id="deleteFormFeature">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn btn-danger btn-sm"
                                onclick="confirmDeleteFeature()">Sil</button>
                        </form>

                        <script>
                            function confirmDeleteFeature() {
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
                                        document.getElementById("deleteFormFeature").submit();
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
