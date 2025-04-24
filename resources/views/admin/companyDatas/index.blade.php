@extends('admin.layouts.layout')
@section('content')
    <!-- Ekleme butonu (sağ üst köşe) -->
    <div class="text-right mb-3 d-flex flex-row justify-content-between">
        <a href="{{ route('admin.companyDatas.create') }}" class="btn btn-success">Yeni Ekle</a>
    </div>

    <table class="table table-striped container">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Metin</th>
                <th scope="col">Sayı</th>
                <th scope="col">Düzenleme</th>
                <th scope="col">Silme</th>
            </tr>
        </thead>
        <tbody>

            @foreach ($companyDatas as $key => $companyData)
                <tr>
                    <td>#</td>
                    <td>{{ $companyData->content }}</td>
                    <td>{{ $companyData->number }}</td>
                    <td><a href="{{ route('admin.companyDatas.edit', $companyData->id) }}"
                            class="btn btn-primary btn-sm">Düzenle</a></td>
                    <td>
                        <!-- Silme işlemi için form -->
                        <form action="{{ route('admin.companyDatas.destroy', $companyData->id) }}" method="POST"
                            id="deleteFormCompanyData">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn btn-danger btn-sm"
                                onclick="confirmDeleteCompanyData()">Sil</button>
                        </form>

                        <script>
                            function confirmDeleteCompanyData() {
                                Swal.fire({
                                    title: "Bu içeriği silmek istediğinizden emin misiniz?",
                                    icon: "warning",
                                    text: "Müşteriye geri dönüş yapıldı mı?",
                                    showCancelButton: true,
                                    confirmButtonColor: "#d33",
                                    cancelButtonColor: "#3085d6",
                                    confirmButtonText: "Evet, Sil!",
                                    cancelButtonText: "İptal"
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        document.getElementById("deleteFormCompanyData").submit();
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
