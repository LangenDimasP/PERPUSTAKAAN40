<!DOCTYPE html>
<html>
<head>
    <title>Buku Tersedia</title>
</head>
<body>
    <h1>Buku Tersedia untuk Peminjaman</h1>
    <p>Halo {{ $user->name }},</p>
    <p>Buku "{{ $book->title }}" yang kamu antre sekarang tersedia. Silakan lakukan peminjaman secepatnya.</p>
    <p>Terima kasih!</p>
    <p>Tim Perpustakaan SMKN 40</p>
</body>
</html>