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
        <p>{{ $event->htm }}</p>
        <pre>{{ $event->deskripsi }}</pre>

 
    <form action="/detail_tiket/{{ $event->id_event }}" method="POST">
        @csrf
        <input type="text" name="jumlah" placeholder="jumlah tiket">
        <br><br>

        @error('jumlah')
        <p>{{ $message }}</p>
        @enderror

        <button type="submit">Beli Tiket Penonton</button>
    </form>

    
</body>
</html>