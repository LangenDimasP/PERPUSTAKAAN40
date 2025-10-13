<!DOCTYPE html>
<html>
<head>
    <title>Bukti Peminjaman Tamu - Perpustakaan SMKN 40</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f9f9f9;
            color: #333;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #fff;
            border: 2px solid #f97316; /* Orange accent */
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #f97316, #fb923c); /* Orange gradient */
            color: #fff;
            text-align: center;
            padding: 20px;
            position: relative;
        }
        .header img {
            width: 80px;
            height: auto;
            margin-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: bold;
        }
        .header p {
            margin: 5px 0 0 0;
            font-size: 14px;
            opacity: 0.9;
        }
        .content {
            padding: 30px;
        }
        .barcode {
            text-align: center;
            margin: 20px 0;
            padding: 15px;
            background-color: #fef3c7; /* Light orange background */
            border-radius: 8px;
            border: 1px solid #f97316;
        }
        .barcode svg {
            max-width: 100%;
            height: auto;
        }
        .barcode div {
            font-size: 12px;
            color: #92400e; /* Dark orange */
            margin-top: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table td {
            padding: 8px 0;
            border-bottom: 1px solid #e5e7eb;
        }
        table td:first-child {
            font-weight: bold;
            color: #f97316; /* Orange for labels */
            width: 40%;
        }
        .books {
            margin-bottom: 20px;
        }
        .books strong {
            color: #f97316;
        }
        .books ul {
            list-style: none;
            padding: 0;
            margin: 10px 0 0 0;
        }
        .books li {
            padding: 5px 0;
            border-bottom: 1px solid #e5e7eb;
        }
        .status {
            text-align: center;
            font-style: italic;
            color: #6b7280;
            margin-top: 20px;
            padding: 10px;
            background-color: #f3f4f6;
            border-radius: 6px;
        }
        .footer {
            text-align: center;
            padding: 15px;
            background-color: #f97316;
            color: #fff;
            font-size: 12px;
        }
        .print-btn {
            display: none;
        }
        @media print {
            @page {
                margin: 0;
                size: auto;
            }
            body {
                background-color: #fff;
                margin: 0;
                padding: 0;
                display: flex;
                justify-content: center;
                align-items: center;
                min-height: 100vh;
                width: 100vw;
            }
            .container {
                box-shadow: none;
                border: 1px solid #ccc;
                margin: 0;
                max-width: 600px;
                width: 100%;
                page-break-inside: avoid;
            }
            .print-btn {
                display: none;
            }
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
</head>
<body>
    <div class="container">
        <div class="header">
            <img src="{{ asset('storage/images/logo.png') }}" alt="Logo Perpustakaan SMKN 40">
            <h1>Perpustakaan SMKN 40</h1>
            <p>Bukti Peminjaman Buku Tamu</p>
        </div>
        <div class="content">
            <div class="barcode">
                <svg id="barcode"></svg>
                <div>{{ $borrowing->phone }}</div>
            </div>
            <table>
                <tr>
                    <td>Nama Tamu</td>
                    <td>: {{ $borrowing->name }}</td>
                </tr>
                <tr>
                    <td>No. Telepon</td>
                    <td>: {{ $borrowing->phone }}</td>
                </tr>
                <tr>
                    <td>Tanggal Pinjam</td>
                    <td>: {{ $borrowing->borrowed_at->format('d/m/Y') }}</td>
                </tr>
                <tr>
                    <td>Jatuh Tempo</td>
                    <td>: {{ $borrowing->due_date->format('d/m/Y') }}</td>
                </tr>
            </table>
            <div class="books">
                <strong>Buku yang Dipinjam:</strong>
                <ul>
                    @foreach($books as $book)
                        <li>{{ $book->title }}</li>
                    @endforeach
                </ul>
            </div>
            <div class="status">
                Status: {{ $borrowing->status === 'borrowed' ? 'Sedang Dipinjam' : 'Sudah Dikembalikan' }}
            </div>
        </div>
        <div class="footer">
            Terima kasih telah menggunakan layanan perpustakaan kami.
        </div>
    </div>
    <button class="print-btn" onclick="window.print()">Cetak</button>
    <script>
        JsBarcode("#barcode", "{{ $borrowing->phone }}", {
            format: "CODE128",
            width: 2,
            height: 50,
            displayValue: false,
            margin: 0
        });
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>