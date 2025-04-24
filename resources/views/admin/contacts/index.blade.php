@extends('admin.layouts.layout')
@section('content')
    <table class="table table-striped container">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Adı Soyadı</th>
                <th scope="col">E-Mail</th>
                <th scope="col">Konu</th>
                <th scope="col">Mesaj</th>
                <th scope="col">Ulaşıldı/Sil</th>
            </tr>
        </thead>
        <tbody>

            @foreach ($contacts as $key => $contact)
                <tr>
                    <td>#</td>
                    <td>{{ $contact->name_surname }}</td>
                    <td>{{ $contact->mail }}</td>
                    <td>{{ $contact->subject }}</td>
                    <td>{{ $contact->message }}</td>

                    <td>
                        <!-- Silme işlemi için form -->
                        <form id="deleteForm" action="{{ route('admin.contacts.destroy', $contact->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn btn-danger btn-sm" onclick="confirmDelete()">Sil</button>
                        </form>


                        <script>
                            function confirmDelete() {
                                Swal.fire({
                                    title: "Silmek istediğinizden emin misiniz?",
                                    text: "Müşteriye geri dönüş yapıldı mı?",
                                    icon: "warning",
                                    showCancelButton: true,
                                    confirmButtonColor: "#d33",
                                    cancelButtonColor: "#3085d6",
                                    confirmButtonText: "Evet, Sil!",
                                    cancelButtonText: "İptal"
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        document.getElementById("deleteForm").submit();
                                    }
                                });
                            }

                            @if (session('success'))
                                Swal.fire({
                                    title: "Başarılı!",
                                    text: "{{ session('success') }}",
                                    icon: "success",
                                    timer: 2000,
                                    confirmButtonText: 'Tamam'
                                });
                            @endif
                        </script>

                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
