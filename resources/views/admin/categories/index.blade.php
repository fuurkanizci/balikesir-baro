@extends('admin.layouts.layout')
@section('content')
    <!-- Ekleme butonu (sağ üst köşe) -->
    <div class="text-right mb-3">
        <a href="{{ route('admin.categories.create') }}" class="btn btn-success">Yeni Ekle</a>
    </div>

    <table class="table table-striped container">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Adı</th>
                <th scope="col">Düzenleme</th>
                <th scope="col">Silme</th>
            </tr>
        </thead>
        <tbody>

            @foreach ($categories as $key => $category)
                <tr>
                    <td>#</td>
                    <td>{{ $category->name }}</td>
                    <td><a href="{{ route('admin.categories.edit', $category->id) }}"
                            class="btn btn-primary btn-sm">Düzenle</a></td>
                    <td>
                        <!-- Silme işlemi için form -->
                        <form class="deleteCategoryForm" action="{{ route('admin.categories.destroy', $category->id) }}"
                            method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Sil</button>
                        </form>


                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                const deleteForms = document.querySelectorAll('.deleteCategoryForm');
                                deleteForms.forEach(function(deleteForm) {
                                    deleteForm.addEventListener('submit', function(e) {
                                        e.preventDefault(); // Formu engelle

                                        Swal.fire({
                                            title: 'Silme işlemini onaylıyor musunuz?',
                                            text: 'Bu işlem geri alınamaz!',
                                            icon: 'warning',
                                            showCancelButton: true,
                                            confirmButtonColor: "#d33",
                                            cancelButtonColor: "#3085d6",
                                            confirmButtonText: 'Evet, sil!',
                                            cancelButtonText: 'İptal'
                                        }).then((result) => {
                                            if (result.isConfirmed) {
                                                deleteForm.submit(); // Onaylandıysa formu gönder
                                            }
                                        });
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
