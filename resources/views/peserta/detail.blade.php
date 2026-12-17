<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <h2>{{ $event->nama_event }}</h2>
        <img src="{{ asset('storage/' . $event->gambar) }}" width="200">
        <p>{{$event->jenis_event}}</p>
        <p>{{ $event->harga }}</p>
        <pre>{{ $event->deskripsi }}</pre>
 
    <form action="/detail_peserta/{{ $event->id_event }}" method="POST">
        @csrf

        <button type="submit">Daftar Event</button>
    </form>

    
</body>
</html>