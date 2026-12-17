<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <h1>Berhasil</h1>

    <a href="/pembayaran_tiket_peserta/{{$peserta->id_peserta}}">Lanjut ke Pembayaran</a>
    <a href="/tiket_saya/{{session('user_id')}}">Event Saya</a>

</body>
</html>