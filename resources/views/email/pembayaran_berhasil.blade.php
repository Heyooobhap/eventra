<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bukti Pembayaran</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px;">

    <div style="max-width: 600px; margin: auto; background: white; padding: 25px; border-radius: 10px;">

        <h1 style="color: #16a34a; text-align: center;">
            Pembayaran Berhasil!
        </h1>

        <p>Halo, {{ $nama }}</p>

        <p>
            Pembayaran kamu telah berhasil dilakukan.
            Berikut detail transaksi kamu:
        </p>

        <hr>

        <p><strong>Nama Event:</strong> {{ $nama_event }}</p>
        <p><strong>ID Pembayaran:</strong> {{ $id_pembayaran }}</p>
        <p><strong>Total Pembayaran:</strong> Rp{{ number_format($total_pembayaran, 0, ',', '.') }}</p>
        <p><strong>Status:</strong> {{ $status_pembayaran }}</p>

        <hr>

        <p>
            Terima kasih telah menggunakan layanan kami.
            Semoga sukses mengikuti event!
        </p>

        <p style="text-align: center; color: #777;">
            Laravel Event
        </p>

    </div>

</body>
</html>