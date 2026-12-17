<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

</head>
<body>

@include ('tampilan.sidebar')

    <section class="peserta">

    <h1>Tiket Event Saya</h1>

    @forelse ($peserta as $p)

        @if ($p->status_pembayaran == 'pending')

        <h2><b>{{ $p->nama_event }}</b></h2>
        <p>{{ $p->harga }}</p>
        <p>{{ $p->status_pembayaran}}</p>
        <a href="/pembayaran_tiket/{{ $p->id_peserta}}">Lakukan Pembayaran</a>

        @endif

    @empty

        <h2>Anda belum mendaftar event</h2>

    @endforelse

    </section>

    @include('tampilan.footer')
    
</body>
</html>