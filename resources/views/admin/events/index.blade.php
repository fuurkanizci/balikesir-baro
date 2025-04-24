@extends('admin.layouts.layout')

@section('content')
    <div class="text-right mb-3">
        <a href="{{ route('admin.events.create') }}" class="btn btn-success">Yeni Ekle</a>
    </div>

    <table class="table table-striped container">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Etkinlik</th>
                <th scope="col">Tarih</th>
                <th scope="col">Başlangıç Zamanı</th>
                <th scope="col">Bitiş Zamanı</th>
                <th scope="col">Düzenleme</th>
                <th scope="col">Silme</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($events as $key => $event)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $event->title }}</td>
                    <td>{{ $event->date ? date('d-m-Y', strtotime($event->date)) : '-' }}</td>
                    <td>{{ $event->start_time ? date('H:i', strtotime($event->start_time)) : '-' }}</td>
                    <td>{{ $event->end_time ? date('H:i', strtotime($event->end_time)) : '-' }}</td>
                    <td>
                        <a href="{{ route('admin.events.edit', $event->id) }}" class="btn btn-primary btn-sm">Düzenle</a>
                    </td>
                    <td>
                        <!-- Silme işlemi için form -->
                        <form action="{{ route('admin.events.destroy', $event->id) }}" method="POST"
                            id="deleteFormEvent{{ $event->id }}">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn btn-danger btn-sm"
                                onclick="confirmDeleteEvent({{ $event->id }})">Sil</button>
                        </form>

                        <script>
                            function confirmDeleteEvent(id) {
                                Swal.fire({
                                    title: "Bu Etkinliği silmek istediğinizden emin misiniz?",
                                    icon: "warning",
                                    text: "Etkinlik silinince geri alınamaz.",
                                    showCancelButton: true,
                                    confirmButtonColor: "#d33",
                                    cancelButtonColor: "#3085d6",
                                    confirmButtonText: "Evet, Sil!",
                                    cancelButtonText: "İptal"
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        document.getElementById("deleteFormEvent" + id).submit();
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
