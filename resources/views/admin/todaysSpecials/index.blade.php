@extends('admin.layouts.layout')
@section('content')
    <!-- Ekleme butonu (sağ üst köşe) -->
    <div class="text-right mb-3">
        <a href="{{ route('admin.todaysSpecials.create') }}" class="btn btn-success">Yeni Ekle</a>
    </div>

    <table class="table table-striped container">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Yemek Adı</th>
                <th scope="col">Fiyatı</th>
                <th scope="col">Düzenleme</th>
                <th scope="col">Silme</th>
            </tr>
        </thead>
        <tbody>

            @foreach ($todaysSpecials as $key => $todaysSpecial)
                <tr>
                    <td>#</td>
                    <td>{{ $todaysSpecial->food_name }}</td>
                    <td>{{ $todaysSpecial->price }}</td>
                    <td><a href="{{ route('admin.todaysSpecials.edit', $todaysSpecial->id) }}"
                            class="btn btn-primary btn-sm">Düzenle</a></td>
                    <td>
                        <!-- Silme işlemi için form -->
                        <form action="{{ route('admin.todaysSpecials.destroy', $todaysSpecial->id) }}" method="POST"
                            id="deleteFormTodaysSpecial">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn btn-danger btn-sm"
                                onclick="confirmDeleteTodaysSpecial()">Sil</button>
                        </form>

                        <script>
                            function confirmDeleteTodaysSpecial() {
                                Swal.fire({
                                    title: "Bu paylaşımı silmek istediğinizden emin misiniz?",
                                    icon: "warning",
                                    text: "Bu işlem geri alınamaz.",
                                    showCancelButton: true,
                                    confirmButtonColor: "#d33",
                                    cancelButtonColor: "#3085d6",
                                    confirmButtonText: "Evet, Sil!",
                                    cancelButtonText: "İptal"
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        document.getElementById("deleteFormTodaysSpecial").submit();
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
