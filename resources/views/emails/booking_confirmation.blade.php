<!DOCTYPE html>
<html>
<head>
    <title>Konfirmasi Peminjaman Buku</title>
</head>
<body>
    <h1>Konfirmasi Peminjaman</h1>
    <p>Halo {{ $user->name }},</p>
    <p>Peminjaman buku "{{ $book->title }}" telah dikonfirmasi. Harap kembalikan sebelum tanggal {{ $due_date }}.</p>
    <p>Terima kasih!</p>
    <p>Tim Perpustakaan SMKN 40</p>
</body>
</html>