<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hapus Event</title>
    <link rel="stylesheet" href="{{ asset('css/14-delete-event.css') }}">
</head>
<body>
    <main class="delete-event-page">
        @if ($deleteBlockMessage || session('delete_event_error'))
            <div class="delete-event-backdrop">
                <section class="delete-event-notice" role="alertdialog" aria-modal="true" aria-labelledby="delete-event-title">
                    <span class="delete-event-notice-icon" aria-hidden="true">!</span>
                    <h1 id="delete-event-title">Event tidak dapat dihapus</h1>
                    <p>{{ session('delete_event_error', 'Event ini tidak bisa dihapus karena sudah ada pendaftarnya.') }}</p>
                    <a class="delete-event-button" href="/detail_event/{{ $event->id_event }}">Kembali ke Event</a>
                </section>
            </div>
        @else
            <section class="delete-event-card">
                <h1>Hapus Event</h1>
                <p>Apakah Anda yakin ingin menghapus event <strong>{{ $event->nama_event }}</strong>?</p>
                <div class="delete-event-actions">
                    <a class="delete-event-button delete-event-button-secondary" href="/detail_event/{{ $event->id_event }}">Batal</a>
                    <form action="/delete_event/{{ $event->id_event }}" method="POST">
                        @csrf
                        <button class="delete-event-button" type="submit">Hapus Event</button>
                    </form>
                </div>
            </section>
        @endif
    </main>
</body>
</html>