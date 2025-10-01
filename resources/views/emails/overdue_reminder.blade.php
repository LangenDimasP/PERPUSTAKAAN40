<!DOCTYPE html>
<html>
<head>
    <title>Pengingat Buku Telat</title>
</head>
<body>
    <h1>Pengingat Buku Telat</h1>
    <p>Halo {{ $user->name }},</p>
    <p>Buku "{{ $book->title }}" yang kamu pinjam sudah melewati batas pengembalian ({{ $due_date }}). Harap segera kembalikan untuk menghindari sanksi.</p>
    <p>Terima kasih!</p>
    <p>Tim Perpustakaan SMKN 40</p>
</body>
</html>